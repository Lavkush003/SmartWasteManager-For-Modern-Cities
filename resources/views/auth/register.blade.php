@extends('layouts.app')
@section('title', 'Register - SmartWaste')

@section('content')
<div class="auth-page">
    <div class="auth-card" style="max-width:520px">
        <div style="text-align:center;font-size:2.5rem;margin-bottom:0.5rem">♻️</div>
        <h2>Create Account</h2>
        <p class="subtitle">Join SmartWaste for a cleaner city</p>

        <form method="POST" action="/register">
            @csrf
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="John Doe" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Register As</label>
                <select name="role" class="form-control">
                    <option value="user">Citizen / User</option>
                    <option value="collector">Waste Collector / Driver</option>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Phone (Optional)</label>
                    <input type="text" name="phone" class="form-control" placeholder="+91 9876543210" value="{{ old('phone') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Address (Optional)</label>
                    <input type="text" name="address" class="form-control" placeholder="Your address" value="{{ old('address') }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">Create Account</button>
        </form>

        <p class="auth-divider">Already have an account?</p>
        <a href="/login" class="btn btn-secondary btn-block">Sign In</a>
    </div>
</div>
@endsection
