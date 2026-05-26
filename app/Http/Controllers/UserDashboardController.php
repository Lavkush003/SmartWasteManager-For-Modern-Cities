<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WasteRequest;
use App\Models\WasteCategory;
use App\Models\NotificationLog;
use Illuminate\Support\Facades\Auth;

/**
 * UserDashboardController
 * 
 * Handles all citizen/user dashboard functionality including
 * creating pickup requests, tracking status, and viewing history.
 */
class UserDashboardController extends Controller
{
    /** User dashboard overview */
    public function index()
    {
        $user = Auth::user();
        $activeRequests = WasteRequest::where('user_id', $user->id)
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->with('category', 'assignment.collector')
            ->latest()
            ->get();

        $completedCount = WasteRequest::where('user_id', $user->id)
            ->where('status', 'completed')->count();
        $pendingCount = WasteRequest::where('user_id', $user->id)
            ->where('status', 'pending')->count();
        $totalRequests = WasteRequest::where('user_id', $user->id)->count();

        $notifications = NotificationLog::where('user_id', $user->id)
            ->latest()->take(5)->get();
        $unreadCount = NotificationLog::where('user_id', $user->id)
            ->unread()->count();

        return view('user.dashboard', compact(
            'activeRequests', 'completedCount', 'pendingCount',
            'totalRequests', 'notifications', 'unreadCount'
        ));
    }

    /** Show create pickup request form */
    public function createRequest()
    {
        $categories = WasteCategory::where('is_active', true)->get();
        return view('user.create-request', compact('categories'));
    }

    /** Store a new pickup request */
    public function storeRequest(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:waste_categories,id',
            'description' => 'nullable|string|max:1000',
            'location_address' => 'required|string|max:500',
            'preferred_date' => 'required|date|after_or_equal:today',
            'preferred_time' => 'required|in:morning,afternoon,evening',
            'estimated_weight' => 'nullable|numeric|min:0.1|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1048576',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('waste-images', 'public');
        }

        $wasteRequest = WasteRequest::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'description' => $request->description,
            'location_address' => $request->location_address,
            'preferred_date' => $request->preferred_date,
            'preferred_time' => $request->preferred_time,
            'estimated_weight' => $request->estimated_weight,
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);

        // Create notification
        NotificationLog::create([
            'user_id' => Auth::id(),
            'title' => 'Request Created',
            'message' => 'Your waste pickup request #' . $wasteRequest->id . ' has been submitted successfully.',
            'type' => 'success',
        ]);

        return redirect('/dashboard')->with('success', 'Pickup request submitted successfully!');
    }

    /** Track a specific request */
    public function trackRequest($id)
    {
        $wasteRequest = WasteRequest::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('category', 'assignment.collector')
            ->firstOrFail();

        return view('user.track', compact('wasteRequest'));
    }

    /** View request history */
    public function history()
    {
        $requests = WasteRequest::where('user_id', Auth::id())
            ->with('category', 'assignment.collector')
            ->latest()
            ->paginate(10);

        return view('user.history', compact('requests'));
    }
}
