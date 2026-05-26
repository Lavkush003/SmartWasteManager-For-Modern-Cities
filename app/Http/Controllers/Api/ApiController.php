<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WasteRequest;
use App\Models\Assignment;
use App\Models\NotificationLog;
use App\Models\WasteCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * ApiController
 * 
 * RESTful API endpoints for AJAX communication.
 * Handles requests, assignments, notifications, and analytics data.
 */
class ApiController extends Controller
{
    // ──────────────────────────────────────────
    // WASTE REQUESTS
    // ──────────────────────────────────────────

    /** GET /api/requests - List requests (filtered by role) */
    public function getRequests(Request $request)
    {
        $user = Auth::user();
        $query = WasteRequest::with('user', 'category', 'assignment.collector');

        if ($user->isUser()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isCollector()) {
            $query->whereHas('assignment', function ($q) use ($user) {
                $q->where('collector_id', $user->id);
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        return response()->json($query->latest()->get());
    }

    /** GET /api/requests/{id} - Get single request */
    public function getRequest($id)
    {
        $request = WasteRequest::with('user', 'category', 'assignment.collector')
            ->findOrFail($id);
        return response()->json($request);
    }

    // ──────────────────────────────────────────
    // ASSIGNMENTS
    // ──────────────────────────────────────────

    /** GET /api/assignments - List assignments */
    public function getAssignments(Request $request)
    {
        $user = Auth::user();
        $query = Assignment::with('wasteRequest.category', 'wasteRequest.user', 'collector', 'route');

        if ($user->isCollector()) {
            $query->where('collector_id', $user->id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        return response()->json($query->latest()->get());
    }

    /** PUT /api/assignments/{id}/status - Update assignment status */
    public function updateAssignmentStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:accepted,in_progress,completed',
        ]);

        $assignment = Assignment::findOrFail($id);

        // Verify collector owns this assignment
        if (Auth::user()->isCollector() && $assignment->collector_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $assignment->status = $request->status;

        if ($request->status === 'accepted') $assignment->accepted_at = now();
        elseif ($request->status === 'in_progress') $assignment->started_at = now();
        elseif ($request->status === 'completed') $assignment->completed_at = now();

        $assignment->save();

        // Sync waste request status
        $assignment->wasteRequest->update(['status' => $request->status]);

        // Notify citizen
        $statusLabel = ucfirst(str_replace('_', ' ', $request->status));
        NotificationLog::create([
            'user_id' => $assignment->wasteRequest->user_id,
            'title' => 'Status Update',
            'message' => "Your pickup request #{$assignment->waste_request_id} is now: {$statusLabel}",
            'type' => $request->status === 'completed' ? 'success' : 'info',
        ]);

        return response()->json([
            'success' => true,
            'message' => "Status updated to {$statusLabel}",
            'assignment' => $assignment->fresh()->load('wasteRequest'),
        ]);
    }

    // ──────────────────────────────────────────
    // NOTIFICATIONS
    // ──────────────────────────────────────────

    /** GET /api/notifications - Get user notifications */
    public function getNotifications()
    {
        $notifications = NotificationLog::where('user_id', Auth::id())
            ->latest()
            ->take(20)
            ->get();

        $unreadCount = NotificationLog::where('user_id', Auth::id())
            ->unread()
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    /** PUT /api/notifications/read - Mark all as read */
    public function markNotificationsRead()
    {
        NotificationLog::where('user_id', Auth::id())
            ->unread()
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    /** PUT /api/notifications/{id}/read - Mark single as read */
    public function markNotificationRead($id)
    {
        NotificationLog::where('id', $id)
            ->where('user_id', Auth::id())
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    // ──────────────────────────────────────────
    // ANALYTICS (Admin only)
    // ──────────────────────────────────────────

    /** GET /api/analytics/overview */
    public function analyticsOverview()
    {
        return response()->json([
            'total_requests' => WasteRequest::count(),
            'pending' => WasteRequest::where('status', 'pending')->count(),
            'in_progress' => WasteRequest::whereIn('status', ['assigned', 'accepted', 'in_progress'])->count(),
            'completed' => WasteRequest::where('status', 'completed')->count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_collectors' => User::where('role', 'collector')->count(),
        ]);
    }

    /** GET /api/analytics/requests-per-day */
    public function requestsPerDay()
    {
        $data = WasteRequest::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json($data);
    }

    /** GET /api/analytics/waste-by-category */
    public function wasteByCategory()
    {
        $data = WasteCategory::withCount('wasteRequests')
            ->get()
            ->map(function ($cat) {
                return [
                    'name' => $cat->name,
                    'count' => $cat->waste_requests_count,
                    'color' => $cat->color,
                    'icon' => $cat->icon,
                ];
            });

        return response()->json($data);
    }
}
