<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| RESTful API endpoints for AJAX/Fetch communication.
| All API routes require authentication via session.
|
*/

Route::middleware('auth:sanctum')->group(function () {

    // ── Waste Requests ──
    Route::get('/requests', [ApiController::class, 'getRequests']);
    Route::get('/requests/{id}', [ApiController::class, 'getRequest']);

    // ── Assignments ──
    Route::get('/assignments', [ApiController::class, 'getAssignments']);
    Route::put('/assignments/{id}/status', [ApiController::class, 'updateAssignmentStatus']);

    // ── Notifications ──
    Route::get('/notifications', [ApiController::class, 'getNotifications']);
    Route::put('/notifications/read', [ApiController::class, 'markNotificationsRead']);
    Route::put('/notifications/{id}/read', [ApiController::class, 'markNotificationRead']);

    // ── Analytics (Admin) ──
    Route::get('/analytics/overview', [ApiController::class, 'analyticsOverview']);
    Route::get('/analytics/requests-per-day', [ApiController::class, 'requestsPerDay']);
    Route::get('/analytics/waste-by-category', [ApiController::class, 'wasteByCategory']);
});
