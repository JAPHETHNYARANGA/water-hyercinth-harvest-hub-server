@extends('layouts.app')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        <div class="auth-icon">
            <i class="fas fa-water"></i>
        </div>
        <h1 class="auth-title">Welcome Back</h1>
        <p class="auth-subtitle">Sign in to manage hyacinth infestations</p>
    </div>
    
    <div class="auth-body">
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle alert-icon"></i>
                {{ $errors->first() }}
            </div>
        @endif
        
        @if(session('status'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle alert-icon"></i>
                {{ session('status') }}
            </div>
        @endif
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope form-label-icon"></i> Email Address
                </label>
                <i class="fas fa-envelope form-control-icon"></i>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Enter your email" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">
                    <i class="fas fa-lock form-label-icon"></i> Password
                </label>
                <i class="fas fa-lock form-control-icon"></i>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </div>
        </form>
        
        <div class="text-center text-sm mt-4">
            Don't have an account? 
            <a href="{{ route('register') }}" class="text-link">Create one here</a>
        </div>
    </div>
</div>
@endsection