@extends('layouts.app')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        <div class="auth-icon">
            <i class="fas fa-user-plus"></i>
        </div>
        <h1 class="auth-title">Create Account</h1>
        <p class="auth-subtitle">Join our hyacinth tracking community</p>
    </div>
    
    <div class="auth-body">
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle alert-icon"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="form-group">
                <label for="name" class="form-label">
                    <i class="fas fa-user form-label-icon"></i> Full Name
                </label>
                <i class="fas fa-user form-control-icon"></i>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Enter your full name" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope form-label-icon"></i> Email Address
                </label>
                <i class="fas fa-envelope form-control-icon"></i>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Enter your email" required>
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">
                    <i class="fas fa-lock form-label-icon"></i> Password
                </label>
                <i class="fas fa-lock form-control-icon"></i>
                <input type="password" id="password" name="password" class="form-control" placeholder="Create a password" required>
                <div class="text-sm" style="color: var(--gray-500); margin-top: 0.5rem;">
                    Must be at least 8 characters
                </div>
            </div>
            
            <div class="form-group">
                <label for="password_confirmation" class="form-label">
                    <i class="fas fa-lock form-label-icon"></i> Confirm Password
                </label>
                <i class="fas fa-lock form-control-icon"></i>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm your password" required>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </div>
        </form>
        
        <div class="text-center text-sm mt-4">
            Already have an account? 
            <a href="{{ route('login') }}" class="text-link">Sign in here</a>
        </div>
    </div>
</div>
@endsection