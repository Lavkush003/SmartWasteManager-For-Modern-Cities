@extends('layouts.app')
@section('title', 'Track Request #' . $wasteRequest->id . ' - SmartWaste')

@section('sidebar')
<div class="sidebar-section">Navigation</div>
<ul class="sidebar-menu">
    <li><a href="/dashboard"><span class="icon">📊</span> Dashboard</a></li>
    <li><a href="/dashboard/request/create"><span class="icon">➕</span> Request Pickup</a></li>
    <li><a href="/dashboard/history"><span class="icon">📋</span> History</a></li>
</ul>
@endsection

@section('content')
<button class="mobile-toggle" onclick="toggleSidebar()" style="margin-bottom:1rem">☰ Menu</button>
<div class="page-header">
    <h1>Track Request #{{ $wasteRequest->id }} 📍</h1>
    <p>Real-time status updates for your pickup request</p>
</div>

<div class="grid grid-2">
    {{-- Request Details --}}
    <div class="card">
        <h3 class="card-title" style="margin-bottom:1rem">Request Details</h3>
        <table style="width:100%">
            <tr><td style="padding:0.5rem 0;color:var(--text-muted)">Category</td><td style="padding:0.5rem 0">{{ $wasteRequest->category->icon }} {{ $wasteRequest->category->name }}</td></tr>
            <tr><td style="padding:0.5rem 0;color:var(--text-muted)">Location</td><td style="padding:0.5rem 0">{{ $wasteRequest->location_address }}</td></tr>
            <tr><td style="padding:0.5rem 0;color:var(--text-muted)">Date</td><td style="padding:0.5rem 0">{{ $wasteRequest->preferred_date->format('M d, Y') }}</td></tr>
            <tr><td style="padding:0.5rem 0;color:var(--text-muted)">Time</td><td style="padding:0.5rem 0">{{ ucfirst($wasteRequest->preferred_time) }}</td></tr>
            <tr><td style="padding:0.5rem 0;color:var(--text-muted)">Status</td><td style="padding:0.5rem 0"><span class="badge badge-{{ $wasteRequest->status }}" id="current-status">{{ $wasteRequest->status_label }}</span></td></tr>
            @if($wasteRequest->estimated_weight)
            <tr><td style="padding:0.5rem 0;color:var(--text-muted)">Weight</td><td style="padding:0.5rem 0">{{ $wasteRequest->estimated_weight }} kg</td></tr>
            @endif
            @if($wasteRequest->assignment && $wasteRequest->assignment->collector)
            <tr><td style="padding:0.5rem 0;color:var(--text-muted)">Collector</td><td style="padding:0.5rem 0">{{ $wasteRequest->assignment->collector->name }}</td></tr>
            <tr><td style="padding:0.5rem 0;color:var(--text-muted)">Phone</td><td style="padding:0.5rem 0">{{ $wasteRequest->assignment->collector->phone ?? 'N/A' }}</td></tr>
            @endif
        </table>
        @if($wasteRequest->image_path)
        <div style="margin-top:1rem">
            <p style="color:var(--text-muted);margin-bottom:0.5rem">Uploaded Image:</p>
            <img src="{{ asset('storage/' . $wasteRequest->image_path) }}" style="max-width:100%;border-radius:var(--radius-sm)">
        </div>
        @endif
    </div>

    {{-- Status Timeline --}}
    <div class="card">
        <h3 class="card-title" style="margin-bottom:1.5rem">Status Timeline</h3>
        <div class="timeline">
            @php
                $statuses = ['pending' => 'Request Submitted', 'assigned' => 'Collector Assigned', 'accepted' => 'Collector Accepted', 'in_progress' => 'Collection In Progress', 'collected' => 'Waste Collected', 'completed' => 'Completed'];
                $currentIdx = array_search($wasteRequest->status, array_keys($statuses));
            @endphp
            @foreach($statuses as $key => $label)
                @php $idx = array_search($key, array_keys($statuses)); @endphp
                <div class="timeline-item {{ $idx < $currentIdx ? 'completed' : ($idx == $currentIdx ? 'active' : '') }}" id="timeline-{{ $key }}">
                    <div class="timeline-dot"></div>
                    <div class="timeline-title">{{ $label }}</div>
                    <div class="timeline-time">
                        @if($idx <= $currentIdx)
                            @if($key == 'pending') {{ $wasteRequest->created_at->format('M d, g:i A') }}
                            @elseif($key == 'accepted' && $wasteRequest->assignment) {{ $wasteRequest->assignment->accepted_at?->format('M d, g:i A') ?? 'Processing' }}
                            @elseif($key == 'in_progress' && $wasteRequest->assignment) {{ $wasteRequest->assignment->started_at?->format('M d, g:i A') ?? 'Processing' }}
                            @elseif($key == 'completed' && $wasteRequest->assignment) {{ $wasteRequest->assignment->completed_at?->format('M d, g:i A') ?? 'Processing' }}
                            @else Done @endif
                        @else Waiting @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div style="margin-top:1.5rem"><a href="/dashboard" class="btn btn-secondary">← Back to Dashboard</a></div>

@push('scripts')
<script>
    // Poll for status updates every 10 seconds
    startStatusPolling({{ $wasteRequest->id }}, 10000);
</script>
@endpush
@endsection
