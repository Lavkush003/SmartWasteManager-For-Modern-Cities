<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CollectorDashboardController;
use App\Http\Controllers\Api\ApiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Smart Waste Management System — Route Definitions
| All routes are organized by role with middleware protection.
|
*/

// ── Public Routes ──
Route::get('/', [HomeController::class, 'index'])->name('home');

// ── Authentication Routes ──
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── User (Citizen) Dashboard ──
Route::middleware(['auth', 'role:user'])->prefix('dashboard')->group(function () {
    Route::get('/', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/request/create', [UserDashboardController::class, 'createRequest'])->name('user.request.create');
    Route::post('/request', [UserDashboardController::class, 'storeRequest'])->name('user.request.store');
    Route::get('/track/{id}', [UserDashboardController::class, 'trackRequest'])->name('user.track');
    Route::get('/history', [UserDashboardController::class, 'history'])->name('user.history');
});

// ── Admin Dashboard ──
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('admin.users');
    Route::get('/requests', [AdminDashboardController::class, 'requests'])->name('admin.requests');
    Route::post('/assign', [AdminDashboardController::class, 'assignCollector'])->name('admin.assign');
    Route::get('/categories', [AdminDashboardController::class, 'categories'])->name('admin.categories');
    Route::post('/categories', [AdminDashboardController::class, 'storeCategory'])->name('admin.categories.store');
    Route::get('/routes', [AdminDashboardController::class, 'routes'])->name('admin.routes');
    Route::post('/routes', [AdminDashboardController::class, 'storeRoute'])->name('admin.routes.store');
});

// ── Collector Dashboard ──
Route::middleware(['auth', 'role:collector'])->prefix('collector')->group(function () {
    Route::get('/', [CollectorDashboardController::class, 'index'])->name('collector.dashboard');
    Route::put('/assignment/{id}/status', [CollectorDashboardController::class, 'updateStatus'])->name('collector.status');
    Route::post('/assignment/{id}/proof', [CollectorDashboardController::class, 'uploadProof'])->name('collector.proof');
    Route::get('/route-summary', [CollectorDashboardController::class, 'routeSummary'])->name('collector.routes');
});

// ── API Routes (Using Web Middleware for Session Auth) ──
Route::middleware(['auth'])->prefix('api')->group(function () {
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
