@extends('app')

@section('content')
    <div class="alerts-section">
        <h3>Current Alerts</h3>
        
        <div class="alert-item alert-danger">
            <div class="alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="alert-content">
                <div class="alert-title">High Alert - Lake Victoria</div>
                <div class="alert-desc">Extreme hyacinth density detected in Winam Gulf. Navigation may be impaired.</div>
            </div>
        </div>
        
        <div class="alert-item alert-warning">
            <div class="alert-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="alert-content">
                <div class="alert-title">Medium Alert - Nairobi Dam</div>
                <div class="alert-desc">Growing infestation covering approximately 40% of water surface.</div>
            </div>
        </div>
        
        <div class="alert-item alert-info">
            <div class="alert-icon">
                <i class="fas fa-info-circle"></i>
            </div>
            <div class="alert-content">
                <div class="alert-title">Monitoring Notice - Masinga Reservoir</div>
                <div class="alert-desc">New sensors deployed. Expect increased data accuracy in this region.</div>
            </div>
        </div>
    </div>
    
    <div class="reports-section">
        <h3>Alert Settings</h3>
        
        <form class="report-form">
            <div class="form-group">
                <label for="alert-type">Alert Type</label>
                <select id="alert-type" class="form-control">
                    <option value="all">All Alerts</option>
                    <option value="high">High Priority Only</option>
                    <option value="medium">Medium and High Priority</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="regions">Regions to Monitor</label>
                <select id="regions" class="form-control" multiple>
                    <option value="lake-victoria" selected>Lake Victoria</option>
                    <option value="nairobi">Nairobi Dam</option>
                    <option value="naivasha">Lake Naivasha</option>
                    <option value="masinga">Masinga Reservoir</option>
                    <option value="tana">Tana River Basin</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="notification-method">Notification Method</label>
                <select id="notification-method" class="form-control">
                    <option value="sms">SMS Only</option>
                    <option value="email">Email Only</option>
                    <option value="both">SMS and Email</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number for Alerts</label>
                <input type="tel" id="phone" class="form-control" placeholder="+254 XXX XXX XXX">
            </div>
            
            <div class="form-group">
                <button type="button" class="btn btn-primary">Save Alert Preferences</button>
            </div>
        </form>
    </div>
@endsection