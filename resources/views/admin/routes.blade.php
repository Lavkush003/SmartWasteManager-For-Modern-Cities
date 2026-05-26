@extends('layouts.app')
@section('title', 'Manage Routes - SmartWaste Admin')

@section('sidebar')
<div class="sidebar-section">Admin Panel</div>
<ul class="sidebar-menu">
    <li><a href="/admin"><span class="icon">📊</span> Dashboard</a></li>
    <li><a href="/admin/requests"><span class="icon">📦</span> Requests</a></li>
    <li><a href="/admin/users"><span class="icon">👥</span> Users</a></li>
    <li><a href="/admin/categories"><span class="icon">🏷️</span> Categories</a></li>
    <li><a href="/admin/routes" class="active"><span class="icon">🗺️</span> Routes</a></li>
</ul>
@endsection

@section('content')
<button class="mobile-toggle" onclick="toggleSidebar()" style="margin-bottom:1rem">☰ Menu</button>
<div class="page-header">
    <h1>Collection Routes 🗺️</h1>
    <p>Manage waste collection routes and assign collectors</p>
</div>

<div class="grid grid-2">
    <div class="card">
        <h3 class="card-title" style="margin-bottom:1rem">All Routes</h3>
        <div class="table-container">
            <table>
                <thead><tr><th>Name</th><th>Area</th><th>Date</th><th>Collector</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($routes as $route)
                    <tr>
                        <td><strong>{{ $route->name }}</strong></td>
                        <td>{{ $route->area }}</td>
                        <td>{{ $route->date->format('M d, Y') }}</td>
                        <td>{{ $route->collector?->name ?? '—' }}</td>
                        <td><span class="badge badge-{{ $route->status === 'active' ? 'success' : ($route->status === 'completed' ? 'info' : 'warning') }}">{{ ucfirst($route->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:1.5rem">No routes created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $routes->links('pagination::simple-bootstrap-5') }}</div>
    </div>

    <div class="card">
        <h3 class="card-title" style="margin-bottom:1rem">Add New Route</h3>
        <form method="POST" action="/admin/routes">
            @csrf
            <div class="form-group">
                <label class="form-label">Route Name *</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Zone A Morning Route" required>
            </div>
            <div class="form-group">
                <label class="form-label">Area *</label>
                <input type="text" name="area" class="form-control" placeholder="e.g. Zone A - Sector 10-15" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Date *</label>
                    <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Assign Collector</label>
                    <select name="assigned_collector_id" class="form-control">
                        <option value="">Select collector...</option>
                        @foreach($collectors as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Start Time</label>
                    <input type="time" name="start_time" class="form-control" value="08:00">
                </div>
                <div class="form-group">
                    <label class="form-label">End Time</label>
                    <input type="time" name="end_time" class="form-control" value="12:00">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" placeholder="Route details"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Create Route</button>
        </form>
    </div>
</div>
@endsection
