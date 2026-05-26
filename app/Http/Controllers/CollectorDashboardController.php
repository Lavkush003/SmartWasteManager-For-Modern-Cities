<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WasteRequest;
use App\Models\Assignment;
use App\Models\CollectionRoute;
use App\Models\NotificationLog;
use Illuminate\Support\Facades\Auth;

/**
 * CollectorDashboardController
 * 
 * Handles collector dashboard: viewing assignments, updating status,
 * uploading proof of collection, and route summaries.
 */
class CollectorDashboardController extends Controller
{
    /** Collector dashboard overview */
    public function index()
    {
        $collector = Auth::user();

        $activeAssignments = Assignment::where('collector_id', $collector->id)
            ->whereIn('status', ['assigned', 'accepted', 'in_progress'])
            ->with('wasteRequest.category', 'wasteRequest.user', 'route')
            ->latest()
            ->get();

        $completedToday = Assignment::where('collector_id', $collector->id)
            ->where('status', 'completed')
            ->whereDate('completed_at', today())
            ->count();

        $totalCompleted = Assignment::where('collector_id', $collector->id)
            ->where('status', 'completed')
            ->count();

        $totalAssigned = Assignment::where('collector_id', $collector->id)->count();

        $notifications = NotificationLog::where('user_id', $collector->id)
            ->latest()->take(5)->get();
        $unreadCount = NotificationLog::where('user_id', $collector->id)
            ->unread()->count();

        return view('collector.dashboard', compact(
            'activeAssignments', 'completedToday', 'totalCompleted',
            'totalAssigned', 'notifications', 'unreadCount'
        ));
    }

    /** Update assignment status */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:accepted,in_progress,completed',
        ]);

        $assignment = Assignment::where('id', $id)
            ->where('collector_id', Auth::id())
            ->firstOrFail();

        $newStatus = $request->status;
        $assignment->status = $newStatus;

        // Update timestamps based on status
        if ($newStatus === 'accepted') {
            $assignment->accepted_at = now();
        } elseif ($newStatus === 'in_progress') {
            $assignment->started_at = now();
        } elseif ($newStatus === 'completed') {
            $assignment->completed_at = now();
        }

        $assignment->save();

        // Update the waste request status to match
        $wasteRequest = $assignment->wasteRequest;
        $wasteRequest->update(['status' => $newStatus]);

        // Notify the citizen
        $statusLabel = ucfirst(str_replace('_', ' ', $newStatus));
        NotificationLog::create([
            'user_id' => $wasteRequest->user_id,
            'title' => 'Status Update',
            'message' => "Your pickup request #{$wasteRequest->id} is now: {$statusLabel}",
            'type' => $newStatus === 'completed' ? 'success' : 'info',
            'data' => ['request_id' => $wasteRequest->id],
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => "Status updated to {$statusLabel}"]);
        }

        return back()->with('success', "Status updated to {$statusLabel}!");
    }

    /** Upload proof of collection */
    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'proof_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:1048576',
            'collector_notes' => 'nullable|string|max:500',
        ]);

        $assignment = Assignment::where('id', $id)
            ->where('collector_id', Auth::id())
            ->firstOrFail();

        if ($request->hasFile('proof_image')) {
            $path = $request->file('proof_image')->store('proof-images', 'public');
            $assignment->update([
                'proof_image' => $path,
                'collector_notes' => $request->collector_notes,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Proof uploaded successfully.']);
        }

        return back()->with('success', 'Proof uploaded successfully!');
    }

    /** Route summary for today */
    public function routeSummary()
    {
        $collector = Auth::user();

        $todayRoutes = CollectionRoute::where('assigned_collector_id', $collector->id)
            ->whereDate('date', today())
            ->with('assignments.wasteRequest.category', 'assignments.wasteRequest.user')
            ->get();

        $allRoutes = CollectionRoute::where('assigned_collector_id', $collector->id)
            ->with('assignments')
            ->latest('date')
            ->paginate(10);

        return view('collector.route-summary', compact('todayRoutes', 'allRoutes'));
    }
}
