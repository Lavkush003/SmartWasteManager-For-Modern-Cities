@extends('layouts.app')
@section('title', 'SmartWaste - Smart City Waste Management')

@section('content')
{{-- Hero Section --}}
<section class="hero">
    <div class="hero-content">
        <h1>Smart <span class="highlight">Waste Management</span> for Modern Cities</h1>
        <p>Efficient waste collection, transportation, segregation and disposal — all in one intelligent platform. Join us in building a cleaner, greener future.</p>
        <div class="hero-actions">
            <a href="/register" class="btn btn-primary btn-lg">Get Started →</a>
            <a href="/login" class="btn btn-secondary btn-lg">Sign In</a>
        </div>
    </div>
</section>

{{-- Features Section --}}
<section class="features-section">
    <h2 class="section-title">How It Works</h2>
    <p class="section-subtitle">A streamlined process for efficient waste management</p>
    <div class="grid grid-4">
        <div class="feature-card">
            <div class="feature-icon">📱</div>
            <h3>Request Pickup</h3>
            <p>Schedule waste pickup from your location with just a few clicks.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🚛</div>
            <h3>Smart Collection</h3>
            <p>Collectors are assigned optimized routes for efficient pickup.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">♻️</div>
            <h3>Segregation</h3>
            <p>Waste is categorized into dry, wet, hazardous, and e-waste.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🌱</div>
            <h3>Safe Disposal</h3>
            <p>Proper disposal and recycling following environmental standards.</p>
        </div>
    </div>
</section>

{{-- Segregation Guidelines --}}
<section class="features-section" style="background: var(--dark-2); padding: 5rem 2rem; max-width: 100%; margin: 0;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <h2 class="section-title">Waste Segregation Guide</h2>
        <p class="section-subtitle">Know how to properly segregate your waste</p>
        <div class="grid grid-2">
            @foreach($categories as $cat)
            @php $imgName = str_replace([' ', '-'], '_', strtolower($cat->name)) . '.png'; @endphp
            <div class="category-card">
                <div class="category-header" style="margin-bottom: 1.5rem;">
                    <div class="category-icon" style="background: {{ $cat->color }}22">{{ $cat->icon }}</div>
                    <div>
                        <h3 style="color: {{ $cat->color }}">{{ $cat->name }}</h3>
                        <p style="color: var(--text-muted); font-size: 0.85rem">{{ $cat->description }}</p>
                    </div>
                </div>
                <div style="width: 100%; height: 200px; border-radius: var(--radius-md); overflow: hidden; margin-bottom: 1.5rem;">
                    <img src="{{ asset('images/waste/' . $imgName) }}" alt="{{ $cat->name }}" style="width: 100%; height: 100%; object-fit: cover; border: 1px solid rgba(255,255,255,0.05);">
                </div>
                <div style="font-size: 0.9rem; white-space: pre-line; color: var(--text-muted);">{{ $cat->guidelines }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Stats Section --}}
<section class="features-section">
    <h2 class="section-title">Making an Impact</h2>
    <p class="section-subtitle">Together we're building a sustainable future</p>
    <div class="grid grid-3">
        <div class="stat-card success" style="text-align:center">
            <div class="stat-icon">🏙️</div>
            <div class="stat-value">Smart City</div>
            <div class="stat-label">IoT-Enabled Collection</div>
        </div>
        <div class="stat-card info" style="text-align:center">
            <div class="stat-icon">📊</div>
            <div class="stat-value">Real-Time</div>
            <div class="stat-label">Live Tracking & Analytics</div>
        </div>
        <div class="stat-card warning" style="text-align:center">
            <div class="stat-icon">🌍</div>
            <div class="stat-value">Eco-Friendly</div>
            <div class="stat-label">Sustainable Disposal</div>
        </div>
    </div>
</section>
@endsection
