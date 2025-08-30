@extends('app')

@section('content')
    <div class="reports-section">
        <h3>Your Profile</h3>
        
        <form class="report-form">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" class="form-control" value="{{ Auth::user()->name }}">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
            </div>
            
            <div class="form-group">
                <label for="phone-profile">Phone Number</label>
                <input type="tel" id="phone-profile" class="form-control" value="+254 712 345 678">
            </div>
            
            <div class="form-group">
                <label for="organization">Organization (Optional)</label>
                <input type="text" id="organization" class="form-control" value="Lake Conservation Society">
            </div>
            
            <div class="form-group">
                <label for="region">Primary Region of Interest</label>
                <select id="region" class="form-control">
                    <option value="lake-victoria" selected>Lake Victoria</option>
                    <option value="nairobi">Nairobi Dam</option>
                    <option value="naivasha">Lake Naivasha</option>
                    <option value="masinga">Masinga Reservoir</option>
                    <option value="tana">Tana River Basin</option>
                </select>
            </div>
            
            <div class="form-group">
                <button type="button" class="btn btn-primary">Update Profile</button>
            </div>
        </form>
        
        <!-- Logout Section -->
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e5e7eb;">
            <h4>Account Actions</h4>
            <form action="{{ route('logout') }}" method="POST" style="margin-top: 1rem;">
                @csrf
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>
    
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-value">14</div>
            <div class="stat-label">Reports Submitted</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-value">8</div>
            <div class="stat-label">Alerts Received</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-value">3</div>
            <div class="stat-label">Verified Infestations</div>
        </div>
    </div>
@endsection