@extends('layouts.app')
@section('title', 'Dashboard - SmartWaste')

@section('sidebar')
<div class="sidebar-section">Navigation</div>
<ul class="sidebar-menu">
    <li><a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}"><span class="icon">📊</span> Dashboard</a></li>
    <li><a href="/dashboard/request/create" class="{{ request()->is('dashboard/request/create') ? 'active' : '' }}"><span class="icon">➕</span> Request Pickup</a></li>
    <li><a href="/dashboard/history" class="{{ request()->is('dashboard/history') ? 'active' : '' }}"><span class="icon">📋</span> History</a></li>
</ul>
<div class="sidebar-section">Account</div>
<ul class="sidebar-menu">
    <li><a href="#"><span class="icon">👤</span> {{ auth()->user()->name }}</a></li>
    <li><a href="#"><span class="icon">📧</span> {{ auth()->user()->email }}</a></li>
</ul>
@endsection

@section('content')
<button class="mobile-toggle" onclick="toggleSidebar()" style="margin-bottom:1rem">☰ Menu</button>
<div class="page-header">
    <h1>Welcome, {{ auth()->user()->name }}! 👋</h1>
    <p>Manage your waste pickup requests and track their status.</p>
</div>

{{-- Stats --}}
<div class="grid grid-3" style="margin-bottom:2rem">
    <div class="stat-card info">
        <div class="stat-icon">📦</div>
        <div class="stat-value">{{ $totalRequests }}</div>
        <div class="stat-label">Total Requests</div>
    </div>
    <div class="stat-card warning">
        <div class="stat-icon">⏳</div>
        <div class="stat-value">{{ $pendingCount }}</div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card success">
        <div class="stat-icon">✅</div>
        <div class="stat-value">{{ $completedCount }}</div>
        <div class="stat-label">Completed</div>
    </div>
</div>

{{-- Quick Action --}}
<div style="margin-bottom:2rem">
    <a href="/dashboard/request/create" class="btn btn-primary btn-lg">➕ Request New Pickup</a>
</div>

{{-- Active Requests --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Active Requests</h3>
        <a href="/dashboard/history" class="btn btn-sm btn-secondary">View All</a>
    </div>
    @if($activeRequests->count() > 0)
    <div class="table-container">
        <table>
            <thead><tr><th>ID</th><th>Category</th><th>Location</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @foreach($activeRequests as $req)
                <tr>
                    <td>#{{ $req->id }}</td>
                    <td>{{ $req->category->icon }} {{ $req->category->name }}</td>
                    <td>{{ Str::limit($req->location_address, 30) }}</td>
                    <td>{{ $req->preferred_date->format('M d, Y') }}</td>
                    <td><span class="badge badge-{{ $req->status }}">{{ $req->status_label }}</span></td>
                    <td><a href="/dashboard/track/{{ $req->id }}" class="btn btn-sm btn-info">Track</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p style="color:var(--text-muted);text-align:center;padding:2rem">No active requests. Create one to get started!</p>
    @endif
</div>
@endsection
