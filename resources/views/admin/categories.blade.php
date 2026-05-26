@extends('layouts.app')
@section('title', 'Waste Categories - SmartWaste Admin')

@section('sidebar')
<div class="sidebar-section">Admin Panel</div>
<ul class="sidebar-menu">
    <li><a href="/admin"><span class="icon">📊</span> Dashboard</a></li>
    <li><a href="/admin/requests"><span class="icon">📦</span> Requests</a></li>
    <li><a href="/admin/users"><span class="icon">👥</span> Users</a></li>
    <li><a href="/admin/categories" class="active"><span class="icon">🏷️</span> Categories</a></li>
    <li><a href="/admin/routes"><span class="icon">🗺️</span> Routes</a></li>
</ul>
@endsection

@section('content')
<button class="mobile-toggle" onclick="toggleSidebar()" style="margin-bottom:1rem">☰ Menu</button>
<div class="page-header">
    <h1>Waste Categories 🏷️</h1>
    <p>Manage waste classification categories</p>
</div>

<div class="grid grid-2">
    {{-- Category List --}}
    <div class="card">
        <h3 class="card-title" style="margin-bottom:1rem">All Categories</h3>
        @foreach($categories as $cat)
        <div style="padding:1rem;border:1px solid var(--glass-border);border-radius:var(--radius-sm);margin-bottom:0.75rem;display:flex;justify-content:space-between;align-items:center">
            <div>
                <span style="font-size:1.5rem">{{ $cat->icon }}</span>
                <strong style="margin-left:0.5rem;color:{{ $cat->color }}">{{ $cat->name }}</strong>
                <span class="badge badge-info" style="margin-left:0.5rem">{{ $cat->waste_requests_count }} requests</span>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Add/Edit Category --}}
    <div class="card">
        <h3 class="card-title" style="margin-bottom:1rem">Add Category</h3>
        <form method="POST" action="/admin/categories">
            @csrf
            <input type="hidden" name="category_id" value="">
            <div class="form-group">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Biomedical" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Icon (emoji)</label>
                    <input type="text" name="icon" class="form-control" placeholder="🗑️">
                </div>
                <div class="form-group">
                    <label class="form-label">Color</label>
                    <input type="color" name="color" class="form-control" value="#059669" style="height:42px">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" placeholder="Brief description"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Guidelines</label>
                <textarea name="guidelines" class="form-control" placeholder="Segregation guidelines for users"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Save Category</button>
        </form>
    </div>
</div>
@endsection
