@extends('layouts.app')
@section('title', 'Login - SmartWaste')

@section('content')
<div class="auth-page">
    <div class="auth-card">
        <div style="text-align:center;font-size:2.5rem;margin-bottom:0.5rem">♻️</div>
        <h2>Welcome Back</h2>
        <p class="subtitle">Sign in to your SmartWaste account</p>

        <form method="POST" action="/login">
            @csrf
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <div class="form-group" style="display:flex;align-items:center;gap:0.5rem">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember" style="font-size:0.85rem;color:var(--text-muted)">Remember me</label>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">Sign In</button>
        </form>

        <p class="auth-divider">Don't have an account?</p>
        <a href="/register" class="btn btn-secondary btn-block">Create Account</a>

        <div style="margin-top:1.5rem;padding:1rem;background:var(--glass);border-radius:var(--radius-sm);font-size:0.8rem;color:var(--text-muted)">
            <strong>Demo Accounts:</strong><br>
            Admin: admin@smartwaste.com<br>
            Collector: collector1@smartwaste.com<br>
            User: user@smartwaste.com<br>
            Password: <code>password</code>
        </div>
    </div>
</div>
@endsection
