@extends('layouts.app')
@section('title', 'Manage Requests - SmartWaste Admin')

@section('sidebar')
<div class="sidebar-section">Admin Panel</div>
<ul class="sidebar-menu">
    <li><a href="/admin"><span class="icon">📊</span> Dashboard</a></li>
    <li><a href="/admin/requests" class="active"><span class="icon">📦</span> Requests</a></li>
    <li><a href="/admin/users"><span class="icon">👥</span> Users</a></li>
    <li><a href="/admin/categories"><span class="icon">🏷️</span> Categories</a></li>
    <li><a href="/admin/routes"><span class="icon">🗺️</span> Routes</a></li>
</ul>
@endsection

@section('content')
<button class="mobile-toggle" onclick="toggleSidebar()" style="margin-bottom:1rem">☰ Menu</button>
<div class="page-header">
    <h1>All Waste Requests 📦</h1>
    <p>Manage and assign collectors to pickup requests</p>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead><tr><th>ID</th><th>User</th><th>Category</th><th>Location</th><th>Date</th><th>Time</th><th>Status</th><th>Collector</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td>#{{ $req->id }}</td>
                    <td>{{ $req->user->name }}<br><small style="color:var(--text-muted)">{{ $req->user->phone ?? '' }}</small></td>
                    <td>{{ $req->category->icon }} {{ $req->category->name }}</td>
                    <td>{{ Str::limit($req->location_address, 25) }}</td>
                    <td>{{ $req->preferred_date->format('M d, Y') }}</td>
                    <td>{{ ucfirst($req->preferred_time) }}</td>
                    <td><span class="badge badge-{{ $req->status }}">{{ $req->status_label }}</span></td>
                    <td>{{ $req->assignment?->collector?->name ?? '—' }}</td>
                    <td>
                        @if(in_array($req->status, ['pending', 'assigned']))
                        <button class="btn btn-sm btn-primary" onclick="openAssignModal({{ $req->id }})">Assign</button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;padding:2rem;color:var(--text-muted)">No requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $requests->links('pagination::simple-bootstrap-5') }}</div>
</div>

{{-- Assign Modal --}}
<div class="modal-overlay" id="assign-modal">
    <div class="modal">
        <div class="modal-header">
            <h3>Assign Collector</h3>
            <button class="modal-close" onclick="closeModal('assign-modal')">×</button>
        </div>
        <form action="/admin/assign" method="POST" onsubmit="submitAssignment(event)">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="waste_request_id" id="assign-request-id">
                <div class="form-group">
                    <label class="form-label">Select Collector *</label>
                    <select name="collector_id" class="form-control" required>
                        <option value="">Choose a collector...</option>
                        @foreach($collectors as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone ?? 'No phone' }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('assign-modal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Assign Collector</button>
            </div>
        </form>
    </div>
</div>
@endsection
