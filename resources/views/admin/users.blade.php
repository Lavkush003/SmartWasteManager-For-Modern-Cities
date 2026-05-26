@extends('layouts.app')
@section('title', 'Manage Users - SmartWaste Admin')

@section('sidebar')
<div class="sidebar-section">Admin Panel</div>
<ul class="sidebar-menu">
    <li><a href="/admin"><span class="icon">📊</span> Dashboard</a></li>
    <li><a href="/admin/requests"><span class="icon">📦</span> Requests</a></li>
    <li><a href="/admin/users" class="active"><span class="icon">👥</span> Users</a></li>
    <li><a href="/admin/categories"><span class="icon">🏷️</span> Categories</a></li>
    <li><a href="/admin/routes"><span class="icon">🗺️</span> Routes</a></li>
</ul>
@endsection

@section('content')
<button class="mobile-toggle" onclick="toggleSidebar()" style="margin-bottom:1rem">☰ Menu</button>
<div class="page-header">
    <h1>Users & Collectors 👥</h1>
    <p>Manage all registered users and waste collectors</p>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Phone</th><th>Address</th><th>Joined</th></tr></thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>#{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge badge-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'collector' ? 'info' : 'success') }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>{{ $user->phone ?? '—' }}</td>
                    <td>{{ $user->address ? Str::limit($user->address, 25) : '—' }}</td>
                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $users->links('pagination::simple-bootstrap-5') }}</div>
</div>
@endsection
