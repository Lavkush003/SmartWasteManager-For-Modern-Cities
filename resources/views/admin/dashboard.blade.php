@extends('layouts.app')
@section('title', 'Admin Dashboard - SmartWaste')

@section('sidebar')
<div class="sidebar-section">Admin Panel</div>
<ul class="sidebar-menu">
    <li><a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}"><span class="icon">📊</span> Dashboard</a></li>
    <li><a href="/admin/requests" class="{{ request()->is('admin/requests') ? 'active' : '' }}"><span class="icon">📦</span> Requests</a></li>
    <li><a href="/admin/users" class="{{ request()->is('admin/users') ? 'active' : '' }}"><span class="icon">👥</span> Users</a></li>
    <li><a href="/admin/categories" class="{{ request()->is('admin/categories') ? 'active' : '' }}"><span class="icon">🏷️</span> Categories</a></li>
    <li><a href="/admin/routes" class="{{ request()->is('admin/routes') ? 'active' : '' }}"><span class="icon">🗺️</span> Routes</a></li>
</ul>
@endsection

@section('content')
<button class="mobile-toggle" onclick="toggleSidebar()" style="margin-bottom:1rem">☰ Menu</button>
<div class="page-header">
    <h1>Admin Dashboard 📊</h1>
    <p>Overview of the waste management system</p>
</div>

{{-- Stats Grid --}}
<div class="grid grid-4" style="margin-bottom:2rem">
    <div class="stat-card info">
        <div class="stat-icon">📦</div>
        <div class="stat-value">{{ $totalRequests }}</div>
        <div class="stat-label">Total Requests</div>
    </div>
    <div class="stat-card warning">
        <div class="stat-icon">⏳</div>
        <div class="stat-value">{{ $pendingRequests }}</div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card success">
        <div class="stat-icon">✅</div>
        <div class="stat-value">{{ $completedRequests }}</div>
        <div class="stat-label">Completed</div>
    </div>
    <div class="stat-card danger">
        <div class="stat-icon">🔄</div>
        <div class="stat-value">{{ $inProgressRequests }}</div>
        <div class="stat-label">In Progress</div>
    </div>
</div>

<div class="grid grid-2" style="margin-bottom:2rem">
    <div class="stat-card">
        <div class="stat-icon">👤</div>
        <div class="stat-value">{{ $totalUsers }}</div>
        <div class="stat-label">Registered Citizens</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🚛</div>
        <div class="stat-value">{{ $totalCollectors }}</div>
        <div class="stat-label">Active Collectors</div>
    </div>
</div>

{{-- Charts --}}
<div class="grid grid-2" style="margin-bottom:2rem">
    <div class="chart-container">
        <h3 class="card-title" style="margin-bottom:1rem">Requests Per Day (Last 7 Days)</h3>
        <div style="height:280px"><canvas id="requestsChart"></canvas></div>
    </div>
    <div class="chart-container">
        <h3 class="card-title" style="margin-bottom:1rem">Waste by Category</h3>
        <div style="height:280px"><canvas id="categoryChart"></canvas></div>
    </div>
</div>

{{-- Recent Requests --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Recent Requests</h3>
        <a href="/admin/requests" class="btn btn-sm btn-secondary">View All</a>
    </div>
    <div class="table-container">
        <table>
            <thead><tr><th>ID</th><th>User</th><th>Category</th><th>Location</th><th>Date</th><th>Status</th><th>Collector</th></tr></thead>
            <tbody>
                @foreach($recentRequests as $req)
                <tr>
                    <td>#{{ $req->id }}</td>
                    <td>{{ $req->user->name }}</td>
                    <td>{{ $req->category->icon }} {{ $req->category->name }}</td>
                    <td>{{ Str::limit($req->location_address, 25) }}</td>
                    <td>{{ $req->preferred_date->format('M d') }}</td>
                    <td><span class="badge badge-{{ $req->status }}">{{ $req->status_label }}</span></td>
                    <td>{{ $req->assignment?->collector?->name ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
    // Requests per day chart
    initRequestsChart(
        {!! json_encode($requestsPerDay->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('M d'))) !!},
        {!! json_encode($requestsPerDay->pluck('count')) !!}
    );
    // Category chart
    initCategoryChart(
        {!! json_encode($wasteByCategory->pluck('name')) !!},
        {!! json_encode($wasteByCategory->pluck('waste_requests_count')) !!},
        {!! json_encode($wasteByCategory->pluck('color')) !!}
    );
</script>
@endpush
@endsection
