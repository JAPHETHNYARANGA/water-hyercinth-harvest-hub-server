<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Hyacinth Tracker</title>

    <!-- Styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <style>
        :root {
            --primary: #4caf50;
            --primary-dark: #388e3c;
            --secondary: #f3f4f6;
            --accent: #10b981;
            --text: #1f2937;
            --text-light: #6b7280;
            --white: #ffffff;
            --danger: #ef4444;
            --success: #10b981;
            --warning: #f59e0b;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f9fafb;
            color: var(--text);
            min-height: 100vh;
            padding-bottom: 80px; /* Space for bottom nav */
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        /* Dashboard Header */
        .dashboard-header {
            background: linear-gradient(to right, var(--primary), var(--primary-dark));
            color: var(--white);
            padding: 2rem 1rem;
            border-radius: 0 0 20px 20px;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
        }
        
        .dashboard-header h1 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }
        
        .dashboard-header p {
            opacity: 0.9;
        }
        
        /* Stats Container */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: var(--text-light);
            font-size: 0.875rem;
        }
        
        .stat-trend {
            margin-top: 0.5rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
        }
        
        .trend-up {
            color: var(--success);
        }
        
        .trend-down {
            color: var(--danger);
        }
        
        /* Map Container */
        .map-container {
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
            height: 400px;
            position: relative;
        }
        
        #map {
            height: 100%;
            width: 100%;
            border-radius: 8px;
        }
        
        /* Recent Activity */
        .recent-activity {
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }
        
        .recent-activity h3 {
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .activity-item {
            display: flex;
            align-items: flex-start;
            padding: 1rem 0;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            background: var(--secondary);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            color: var(--primary);
            flex-shrink: 0;
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-title {
            font-weight: 500;
            margin-bottom: 0.25rem;
        }
        
        .activity-time {
            color: var(--text-light);
            font-size: 0.875rem;
        }
        
        /* Reports Section */
        .reports-section {
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }
        
        .reports-section h3 {
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .report-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--gray-300);
            border-radius: 8px;
            font-size: 1rem;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
        }
        
        /* Alerts Section */
        .alerts-section {
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }
        
        .alerts-section h3 {
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .alert-item {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: flex;
            align-items: flex-start;
        }
        
        .alert-danger {
            background-color: rgba(239, 68, 68, 0.1);
            border-left: 4px solid var(--danger);
        }
        
        .alert-warning {
            background-color: rgba(245, 158, 11, 0.1);
            border-left: 4px solid var(--warning);
        }
        
        .alert-info {
            background-color: rgba(59, 130, 246, 0.1);
            border-left: 4px solid #3b82f6;
        }
        
        .alert-icon {
            margin-right: 1rem;
            font-size: 1.25rem;
        }
        
        .alert-content {
            flex: 1;
        }
        
        .alert-title {
            font-weight: 500;
            margin-bottom: 0.25rem;
        }
        
        .alert-desc {
            color: var(--text-light);
            font-size: 0.875rem;
        }
        
        /* Bottom Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--white);
            box-shadow: 0 -4px 6px -1px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-around;
            padding: 0.75rem 0;
            z-index: 50;
        }
        
        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: var(--text-light);
            font-size: 0.75rem;
            transition: color 0.2s;
            padding: 0.5rem;
        }
        
        .nav-item.active {
            color: var(--primary);
        }
        
        .nav-icon {
            font-size: 1.25rem;
            margin-bottom: 0.25rem;
        }
        
        /* View containers */
        .view-container {
            display: none;
        }
        
        .view-container.active {
            display: block;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .report-form {
                grid-template-columns: 1fr;
            }
            
            .dashboard-header h1 {
                font-size: 1.5rem;
            }
        }
        
        /* Animation for stats */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .stat-card {
            animation: fadeIn 0.5s ease-out;
        }
        
        .stat-card:nth-child(2) {
            animation-delay: 0.1s;
        }
        
        .stat-card:nth-child(3) {
            animation-delay: 0.2s;
        }
        
        /* Map legend */
        .map-legend {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background: white;
            padding: 10px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            z-index: 1000;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }
        
        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 8px;
        }
        
        .low-density {
            background-color: #ffeb3b;
        }
        
        .medium-density {
            background-color: #ff9800;
        }
        
        .high-density {
            background-color: #f44336;
        }
    </style>
</head>
<body>
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="container">
            <h1>Hyacinth Tracker</h1>
            <p>Monitor, report, and receive alerts about water hyacinth infestations</p>
        </div>
    </div>
    
    <div class="container">
        @yield('content')
    </div>
    
    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="{{ route('dashboard') }}" class="nav-item {{ Request::is('dashboard') ? 'active' : '' }}">
            <div class="nav-icon">
                <i class="fas fa-home"></i>
            </div>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('reports') }}" class="nav-item {{ Request::is('reports') ? 'active' : '' }}">
            <div class="nav-icon">
                <i class="fas fa-edit"></i>
            </div>
            <span>Reports</span>
        </a>
        <a href="{{ route('alerts') }}" class="nav-item {{ Request::is('alerts') ? 'active' : '' }}">
            <div class="nav-icon">
                <i class="fas fa-bell"></i>
            </div>
            <span>Alerts</span>
        </a>
        <a href="{{ route('profile') }}" class="nav-item {{ Request::is('profile') ? 'active' : '' }}">
            <div class="nav-icon">
                <i class="fas fa-user"></i>
            </div>
            <span>Profile</span>
        </a>
    </nav>

    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        // Initialize map
        function initMap() {
            // Default coordinates for Lake Victoria (approximate center)
            const map = L.map('map').setView([-1.5, 33.4], 8);
            
            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Add sample hyacinth data (in a real app, this would come from an API)
            const infestations = [
                { lat: -1.0, lng: 33.0, density: 'high', area: 2500, description: 'Lake Victoria - Winam Gulf' },
                { lat: -1.3, lng: 33.8, density: 'medium', area: 1500, description: 'Lake Victoria - Mwanza Gulf' },
                { lat: -1.5, lng: 33.5, density: 'low', area: 800, description: 'Lake Victoria - Central Area' },
                { lat: -0.7, lng: 33.5, density: 'high', area: 3200, description: 'Lake Victoria - Eastern Shore' },
                { lat: -1.4, lng: 34.0, density: 'medium', area: 1200, description: 'Lake Victoria - Western Islands' },
                { lat: -1.286389, lng: 36.817222, density: 'medium', area: 1800, description: 'Nairobi Dam' },
                { lat: -0.716667, lng: 36.433333, density: 'low', area: 600, description: 'Lake Naivasha' }
            ];
            
            // Create markers for each infestation
            infestations.forEach(infestation => {
                let markerColor;
                switch(infestation.density) {
                    case 'high':
                        markerColor = '#f44336'; // Red
                        break;
                    case 'medium':
                        markerColor = '#ff9800'; // Orange
                        break;
                    case 'low':
                        markerColor = '#ffeb3b'; // Yellow
                        break;
                }
                
                // Create a custom icon
                const icon = L.divIcon({
                    className: 'custom-marker',
                    html: `<div style="background-color: ${markerColor}; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 10px rgba(0,0,0,0.5);"></div>`,
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                });
                
                // Add marker to map
                const marker = L.marker([infestation.lat, infestation.lng], { icon: icon }).addTo(map);
                
                // Add popup with information
                marker.bindPopup(`
                    <strong>${infestation.description}</strong><br>
                    Density: ${infestation.density}<br>
                    Area: ${infestation.area} m²
                `);
            });
        }
        
        // Initialize the map when the page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Only initialize map if we're on the dashboard
            if (document.getElementById('map')) {
                initMap();
            }
            
            // Simple animation for stats counter
            const statValues = document.querySelectorAll('.stat-value');
            
            statValues.forEach(stat => {
                const target = parseInt(stat.textContent);
                let current = 0;
                const increment = target / 50;
                
                const updateStat = () => {
                    if (current < target) {
                        current += increment;
                        stat.textContent = Math.round(current);
                        requestAnimationFrame(updateStat);
                    } else {
                        stat.textContent = target;
                    }
                };
                
                updateStat();
            });
            
            // Form submission handlers
            const reportButton = document.querySelector('.reports-section .btn-primary');
            if (reportButton) {
                reportButton.addEventListener('click', function() {
                    alert('Report submitted successfully! Our team will verify this infestation.');
                    // In a real app, this would send data to a backend API
                });
            }
            
            const alertButton = document.querySelector('#alerts-view .btn-primary');
            if (alertButton) {
                alertButton.addEventListener('click', function() {
                    alert('Alert preferences saved successfully!');
                    // In a real app, this would send data to a backend API
                });
            }
            
            const profileButton = document.querySelector('#profile-view .btn-primary');
            if (profileButton) {
                profileButton.addEventListener('click', function() {
                    alert('Profile updated successfully!');
                    // In a real app, this would send data to a backend API
                });
            }
        });
    </script>
</body>
</html>