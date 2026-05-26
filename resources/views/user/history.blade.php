@extends('layouts.app')
@section('title', 'Request History - SmartWaste')

@section('sidebar')
<div class="sidebar-section">Navigation</div>
<ul class="sidebar-menu">
    <li><a href="/dashboard"><span class="icon">📊</span> Dashboard</a></li>
    <li><a href="/dashboard/request/create"><span class="icon">➕</span> Request Pickup</a></li>
    <li><a href="/dashboard/history" class="active"><span class="icon">📋</span> History</a></li>
</ul>
@endsection

@section('content')
<button class="mobile-toggle" onclick="toggleSidebar()" style="margin-bottom:1rem">☰ Menu</button>
<div class="page-header">
    <h1>Request History 📋</h1>
    <p>View all your past and current waste pickup requests</p>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead><tr><th>ID</th><th>Category</th><th>Location</th><th>Date</th><th>Weight</th><th>Status</th><th>Collector</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td>#{{ $req->id }}</td>
                    <td>{{ $req->category->icon }} {{ $req->category->name }}</td>
                    <td>{{ Str::limit($req->location_address, 25) }}</td>
                    <td>{{ $req->preferred_date->format('M d, Y') }}</td>
                    <td>{{ $req->estimated_weight ? $req->estimated_weight . ' kg' : '—' }}</td>
                    <td><span class="badge badge-{{ $req->status }}">{{ $req->status_label }}</span></td>
                    <td>{{ $req->assignment?->collector?->name ?? '—' }}</td>
                    <td><a href="/dashboard/track/{{ $req->id }}" class="btn btn-sm btn-info">Track</a></td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--text-muted)">No requests yet. <a href="/dashboard/request/create">Create your first pickup request</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $requests->links('pagination::simple-bootstrap-5') }}</div>
</div>
@endsection
