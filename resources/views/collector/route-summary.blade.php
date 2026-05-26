@extends('layouts.app')
@section('title', 'Route Summary - SmartWaste Collector')

@section('sidebar')
<div class="sidebar-section">Collector Panel</div>
<ul class="sidebar-menu">
    <li><a href="/collector"><span class="icon">📊</span> Dashboard</a></li>
    <li><a href="/collector/route-summary" class="active"><span class="icon">🗺️</span> Route Summary</a></li>
</ul>
@endsection

@section('content')
<button class="mobile-toggle" onclick="toggleSidebar()" style="margin-bottom:1rem">☰ Menu</button>
<div class="page-header">
    <h1>Route Summary 🗺️</h1>
    <p>Your collection routes and assigned pickups</p>
</div>

{{-- Today's Routes --}}
@if($todayRoutes->count() > 0)
<h3 style="margin-bottom:1rem">📅 Today's Routes</h3>
<div class="grid grid-2" style="margin-bottom:2rem">
    @foreach($todayRoutes as $route)
    <div class="card">
        <h4>{{ $route->name }}</h4>
        <p style="color:var(--text-muted);font-size:0.9rem">📍 {{ $route->area }}</p>
        <p style="color:var(--text-muted);font-size:0.85rem">
            ⏰ {{ $route->start_time ? \Carbon\Carbon::parse($route->start_time)->format('g:i A') : 'TBD' }}
            → {{ $route->end_time ? \Carbon\Carbon::parse($route->end_time)->format('g:i A') : 'TBD' }}
        </p>
        <p style="margin-top:0.5rem"><span class="badge badge-{{ $route->status === 'active' ? 'success' : 'warning' }}">{{ ucfirst($route->status) }}</span></p>

        @if($route->assignments->count())
        <div style="margin-top:1rem;border-top:1px solid var(--glass-border);padding-top:0.75rem">
            <strong style="font-size:0.85rem">Pickups on this route:</strong>
            @foreach($route->assignments as $a)
            <div style="padding:0.5rem 0;border-bottom:1px solid var(--glass-border);font-size:0.85rem">
                #{{ $a->wasteRequest->id }} · {{ $a->wasteRequest->category->icon }} {{ $a->wasteRequest->category->name }}
                · 📍 {{ Str::limit($a->wasteRequest->location_address, 30) }}
                · <span class="badge badge-{{ $a->status }}">{{ ucfirst($a->status) }}</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
    @endforeach
</div>
@else
<div class="card" style="margin-bottom:2rem">
    <p style="text-align:center;color:var(--text-muted);padding:1rem">No routes assigned for today.</p>
</div>
@endif

{{-- All Routes --}}
<div class="card">
    <h3 class="card-title" style="margin-bottom:1rem">All Assigned Routes</h3>
    <div class="table-container">
        <table>
            <thead><tr><th>Route</th><th>Area</th><th>Date</th><th>Time</th><th>Pickups</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($allRoutes as $route)
                <tr>
                    <td><strong>{{ $route->name }}</strong></td>
                    <td>{{ $route->area }}</td>
                    <td>{{ $route->date->format('M d, Y') }}</td>
                    <td>{{ $route->start_time ? \Carbon\Carbon::parse($route->start_time)->format('g:i A') : '—' }}</td>
                    <td>{{ $route->assignments->count() }}</td>
                    <td><span class="badge badge-{{ $route->status === 'active' ? 'success' : ($route->status === 'completed' ? 'info' : 'warning') }}">{{ ucfirst($route->status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:1.5rem">No routes assigned yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $allRoutes->links('pagination::simple-bootstrap-5') }}</div>
</div>
@endsection
