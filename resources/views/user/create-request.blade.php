@extends('layouts.app')
@section('title', 'Request Pickup - SmartWaste')

@section('sidebar')
<div class="sidebar-section">Navigation</div>
<ul class="sidebar-menu">
    <li><a href="/dashboard"><span class="icon">📊</span> Dashboard</a></li>
    <li><a href="/dashboard/request/create" class="active"><span class="icon">➕</span> Request Pickup</a></li>
    <li><a href="/dashboard/history"><span class="icon">📋</span> History</a></li>
</ul>
@endsection

@section('content')
<button class="mobile-toggle" onclick="toggleSidebar()" style="margin-bottom:1rem">☰ Menu</button>
<div class="page-header">
    <h1>Request Waste Pickup 🚛</h1>
    <p>Fill in the details to schedule a waste collection from your location.</p>
</div>

<div class="card" style="max-width:700px">
    <form method="POST" action="/dashboard/request" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label class="form-label">Waste Category *</label>
            <select name="category_id" class="form-control" required>
                <option value="">Select waste type...</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->icon }} {{ $cat->name }} — {{ Str::limit($cat->description, 50) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Pickup Location *</label>
            <input type="text" name="location_address" class="form-control" placeholder="Enter your full address" value="{{ old('location_address', auth()->user()->address) }}" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Preferred Date *</label>
                <input type="date" name="preferred_date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('preferred_date', date('Y-m-d')) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Preferred Time *</label>
                <select name="preferred_time" class="form-control" required>
                    <option value="morning" {{ old('preferred_time') == 'morning' ? 'selected' : '' }}>🌅 Morning (8AM - 12PM)</option>
                    <option value="afternoon" {{ old('preferred_time') == 'afternoon' ? 'selected' : '' }}>☀️ Afternoon (12PM - 4PM)</option>
                    <option value="evening" {{ old('preferred_time') == 'evening' ? 'selected' : '' }}>🌆 Evening (4PM - 8PM)</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Estimated Weight (kg)</label>
            <input type="number" name="estimated_weight" class="form-control" placeholder="e.g. 5" step="0.1" min="0.1" value="{{ old('estimated_weight') }}">
        </div>

        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" placeholder="Describe the waste (optional)">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Upload Photo (Optional)</label>
            <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this, 'img-preview')">
            <img id="img-preview" style="display:none;margin-top:1rem;max-height:200px;border-radius:var(--radius-sm)">
        </div>

        <div style="display:flex;gap:1rem;margin-top:1.5rem">
            <button type="submit" class="btn btn-primary btn-lg">Submit Request</button>
            <a href="/dashboard" class="btn btn-secondary btn-lg">Cancel</a>
        </div>
    </form>
</div>
@endsection
