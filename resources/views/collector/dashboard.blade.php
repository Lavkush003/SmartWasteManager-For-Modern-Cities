@extends('layouts.app')
@section('title', 'Collector Dashboard - SmartWaste')

@section('sidebar')
<div class="sidebar-section">Collector Panel</div>
<ul class="sidebar-menu">
    <li><a href="/collector" class="{{ request()->is('collector') ? 'active' : '' }}"><span class="icon">📊</span> Dashboard</a></li>
    <li><a href="/collector/route-summary" class="{{ request()->is('collector/route-summary') ? 'active' : '' }}"><span class="icon">🗺️</span> Route Summary</a></li>
</ul>
<div class="sidebar-section">Info</div>
<ul class="sidebar-menu">
    <li><a href="#"><span class="icon">👤</span> {{ auth()->user()->name }}</a></li>
    <li><a href="#"><span class="icon">📞</span> {{ auth()->user()->phone ?? 'N/A' }}</a></li>
</ul>
@endsection

@section('content')
<button class="mobile-toggle" onclick="toggleSidebar()" style="margin-bottom:1rem">☰ Menu</button>
<div class="page-header">
    <h1>Collector Dashboard 🚛</h1>
    <p>Manage your assigned waste pickup tasks</p>
</div>

{{-- Stats --}}
<div class="grid grid-3" style="margin-bottom:2rem">
    <div class="stat-card info">
        <div class="stat-icon">📋</div>
        <div class="stat-value">{{ $totalAssigned }}</div>
        <div class="stat-label">Total Assigned</div>
    </div>
    <div class="stat-card success">
        <div class="stat-icon">✅</div>
        <div class="stat-value">{{ $totalCompleted }}</div>
        <div class="stat-label">Total Completed</div>
    </div>
    <div class="stat-card warning">
        <div class="stat-icon">📅</div>
        <div class="stat-value">{{ $completedToday }}</div>
        <div class="stat-label">Completed Today</div>
    </div>
</div>

{{-- Active Assignments --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Active Assignments</h3>
        <a href="/collector/route-summary" class="btn btn-sm btn-secondary">Route Summary</a>
    </div>

    @forelse($activeAssignments as $assign)
    <div style="border:1px solid var(--glass-border);border-radius:var(--radius);padding:1.25rem;margin-bottom:1rem">
        <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:1rem">
            <div>
                <h4 style="margin-bottom:0.5rem">Request #{{ $assign->wasteRequest->id }} — {{ $assign->wasteRequest->category->icon }} {{ $assign->wasteRequest->category->name }}</h4>
                <p style="color:var(--text-muted);font-size:0.9rem">📍 {{ $assign->wasteRequest->location_address }}</p>
                <p style="color:var(--text-muted);font-size:0.85rem">
                    👤 {{ $assign->wasteRequest->user->name }}
                    @if($assign->wasteRequest->user->phone) · 📞 {{ $assign->wasteRequest->user->phone }} @endif
                </p>
                <p style="color:var(--text-muted);font-size:0.85rem">
                    📅 {{ $assign->wasteRequest->preferred_date->format('M d, Y') }} · ⏰ {{ ucfirst($assign->wasteRequest->preferred_time) }}
                    @if($assign->wasteRequest->estimated_weight) · ⚖️ {{ $assign->wasteRequest->estimated_weight }} kg @endif
                </p>
                @if($assign->wasteRequest->description)
                <p style="color:var(--text-muted);font-size:0.85rem;margin-top:0.25rem">📝 {{ $assign->wasteRequest->description }}</p>
                @endif
            </div>
            <div>
                <span class="badge badge-{{ $assign->status }}">{{ ucfirst(str_replace('_', ' ', $assign->status)) }}</span>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div style="display:flex;gap:0.75rem;margin-top:1rem;flex-wrap:wrap;align-items:center">
            @if($assign->status === 'assigned')
                <button class="btn btn-success btn-sm" onclick="updateAssignmentStatus({{ $assign->id }}, 'accepted')">✅ Accept</button>
            @endif
            @if($assign->status === 'accepted')
                <button class="btn btn-info btn-sm" onclick="updateAssignmentStatus({{ $assign->id }}, 'in_progress')">🚛 Start Collection</button>
            @endif
            @if($assign->status === 'in_progress')
                <button class="btn btn-success btn-sm" onclick="updateAssignmentStatus({{ $assign->id }}, 'completed')">✅ Mark Completed</button>
            @endif

            {{-- Proof Upload --}}
            @if(in_array($assign->status, ['in_progress', 'completed']))
            <form action="/collector/assignment/{{ $assign->id }}/proof" method="POST" enctype="multipart/form-data" style="display:flex;gap:0.5rem;align-items:center">
                @csrf
                <input type="file" name="proof_image" accept="image/*" class="form-control" style="width:auto;padding:0.3rem;font-size:0.8rem" required>
                <button type="submit" class="btn btn-warning btn-sm">📷 Upload Proof</button>
            </form>
            @endif
        </div>

        @if($assign->proof_image)
        <div style="margin-top:0.75rem">
            <small style="color:var(--success)">✅ Proof uploaded</small>
        </div>
        @endif
    </div>
    @empty
    <p style="color:var(--text-muted);text-align:center;padding:2rem">No active assignments. Check back later!</p>
    @endforelse
</div>
@endsection
