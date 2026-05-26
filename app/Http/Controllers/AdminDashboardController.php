<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\WasteRequest;
use App\Models\WasteCategory;
use App\Models\Assignment;
use App\Models\CollectionRoute;
use App\Models\NotificationLog;
use Illuminate\Support\Facades\Auth;

/**
 * AdminDashboardController
 * 
 * Handles admin dashboard: user management, request oversight,
 * collector assignment, route management, and analytics.
 */
class AdminDashboardController extends Controller
{
    /** Admin dashboard overview with analytics */
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalCollectors = User::where('role', 'collector')->count();
        $totalRequests = WasteRequest::count();
        $pendingRequests = WasteRequest::where('status', 'pending')->count();
        $completedRequests = WasteRequest::where('status', 'completed')->count();
        $inProgressRequests = WasteRequest::whereIn('status', ['assigned', 'accepted', 'in_progress'])->count();

        // Requests per day (last 7 days)
        $requestsPerDay = WasteRequest::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Waste by category
        $wasteByCategory = WasteCategory::withCount('wasteRequests')->get();

        // Recent requests
        $recentRequests = WasteRequest::with('user', 'category', 'assignment.collector')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalCollectors', 'totalRequests',
            'pendingRequests', 'completedRequests', 'inProgressRequests',
            'requestsPerDay', 'wasteByCategory', 'recentRequests'
        ));
    }

    /** List all users and collectors */
    public function users()
    {
        $users = User::orderBy('role')->orderBy('name')->paginate(20);
        return view('admin.users', compact('users'));
    }

    /** View all waste requests */
    public function requests()
    {
        $requests = WasteRequest::with('user', 'category', 'assignment.collector')
            ->latest()
            ->paginate(15);
        $collectors = User::where('role', 'collector')->get();
        $categories = WasteCategory::all();

        return view('admin.requests', compact('requests', 'collectors', 'categories'));
    }

    /** Assign a collector to a request */
    public function assignCollector(Request $request)
    {
        $request->validate([
            'waste_request_id' => 'required|exists:waste_requests,id',
            'collector_id' => 'required|exists:users,id',
            'route_id' => 'nullable|exists:collection_routes,id',
        ]);

        $wasteRequest = WasteRequest::findOrFail($request->waste_request_id);
        $collector = User::findOrFail($request->collector_id);

        // Create or update assignment
        $assignment = Assignment::updateOrCreate(
            ['waste_request_id' => $wasteRequest->id],
            [
                'collector_id' => $collector->id,
                'route_id' => $request->route_id,
                'status' => 'assigned',
            ]
        );

        // Update request status
        $wasteRequest->update(['status' => 'assigned']);

        // Notify collector
        NotificationLog::create([
            'user_id' => $collector->id,
            'title' => 'New Assignment',
            'message' => 'You have been assigned pickup request #' . $wasteRequest->id . ' at ' . $wasteRequest->location_address,
            'type' => 'info',
            'data' => ['request_id' => $wasteRequest->id],
        ]);

        // Notify citizen
        NotificationLog::create([
            'user_id' => $wasteRequest->user_id,
            'title' => 'Collector Assigned',
            'message' => 'Collector ' . $collector->name . ' has been assigned to your pickup request #' . $wasteRequest->id,
            'type' => 'info',
            'data' => ['request_id' => $wasteRequest->id],
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Collector assigned successfully.']);
        }

        return back()->with('success', 'Collector assigned successfully!');
    }

    /** Manage waste categories */
    public function categories()
    {
        $categories = WasteCategory::withCount('wasteRequests')->get();
        return view('admin.categories', compact('categories'));
    }

    /** Store/update category */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:10',
            'color' => 'nullable|string|max:20',
            'guidelines' => 'nullable|string',
        ]);

        $data = $request->only('name', 'description', 'icon', 'color', 'guidelines');
        if (empty($data['icon'])) {
            $data['icon'] = '🗑️';
        }
        if (empty($data['color'])) {
            $data['color'] = '#059669';
        }

        if ($request->category_id) {
            $category = WasteCategory::findOrFail($request->category_id);
            $category->update($data);
        } else {
            WasteCategory::create($data);
        }

        return back()->with('success', 'Category saved successfully!');
    }


    /** Manage routes */
    public function routes()
    {
        $routes = CollectionRoute::with('collector', 'assignments.wasteRequest')
            ->latest('date')
            ->paginate(15);
        $collectors = User::where('role', 'collector')->get();

        return view('admin.routes', compact('routes', 'collectors'));
    }

    /** Store/update route */
    public function storeRoute(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'area' => 'required|string|max:255',
            'date' => 'required|date',
            'assigned_collector_id' => 'nullable|exists:users,id',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'description' => 'nullable|string',
        ]);

        if ($request->route_id) {
            $route = CollectionRoute::findOrFail($request->route_id);
            $route->update($request->only('name', 'area', 'date', 'assigned_collector_id', 'start_time', 'end_time', 'description'));
        } else {
            CollectionRoute::create($request->only('name', 'area', 'date', 'assigned_collector_id', 'start_time', 'end_time', 'description'));
        }

        return back()->with('success', 'Route saved successfully!');
    }
}
