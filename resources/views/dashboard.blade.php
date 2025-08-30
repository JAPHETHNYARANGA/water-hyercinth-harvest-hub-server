@extends('app')

@section('content')
    <!-- Stats Container -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-value">{{ $totalReportsCount + count($hyacinthData) }}</div>
            <div class="stat-label">Total Infestations</div>
            <div class="stat-trend trend-up">
                <i class="fas fa-arrow-up"></i> {{ $monthlyReportsCount }} user reports
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-value">{{ count($hyacinthData) }}</div>
            <div class="stat-label">Satellite Detections</div>
            <div class="stat-trend trend-up">
                <i class="fas fa-satellite"></i> Active monitoring
            </div>
        </div>
        
        <div class="stat-card">
            @php
                $totalArea = array_sum(array_column($hyacinthData, 'coverage'));
                $avgCoverage = count($hyacinthData) > 0 ? $totalArea / count($hyacinthData) : 0;
            @endphp
            <div class="stat-value">{{ number_format($avgCoverage, 1) }}%</div>
            <div class="stat-label">Avg. Coverage</div>
            <div class="stat-trend trend-up">
                <i class="fas fa-chart-line"></i> Monitoring
            </div>
        </div>
    </div>
    
    <!-- Map Container with Real Data -->
    <div class="map-container">
        <div id="map"></div>
        <div class="map-legend">
            <h4>Infestation Level</h4>
            <div class="legend-item">
                <div class="legend-color low-density"></div>
                <span>Low (< 10%)</span>
            </div>
            <div class="legend-item">
                <div class="legend-color medium-density"></div>
                <span>Medium (10-30%)</span>
            </div>
            <div class="legend-item">
                <div class="legend-color high-density"></div>
                <span>High (> 30%)</span>
            </div>
        </div>
    </div>
    
    <!-- Satellite Data Section -->
    <div class="recent-activity">
        <h3>Satellite Monitoring Data</h3>
        
        @if(empty($hyacinthData))
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No satellite data available currently.
            </div>
        @else
            @foreach($hyacinthData as $data)
                <div class="activity-item">
                    <div class="activity-icon">
                        @switch($data['density'])
                            @case('high')
                                <i class="fas fa-exclamation-triangle text-red-500"></i>
                                @break
                            @case('medium')
                                <i class="fas fa-exclamation-circle text-yellow-500"></i>
                                @break
                            @default
                                <i class="fas fa-info-circle text-blue-500"></i>
                        @endswitch
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">
                            {{ $data['location'] }} - {{ $data['coverage'] }}% coverage
                            <span class="status-badge density-{{ $data['density'] }}">
                                {{ ucfirst($data['density']) }} density
                            </span>
                        </div>
                        <div class="activity-time">
                            Detected: {{ $data['date'] }} • Source: {{ $data['source'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
    
    <!-- Recent User Reports -->
    <div class="recent-activity">
        <h3>Recent User Reports</h3>
        
        @if($recentReports->isEmpty())
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No user reports have been submitted yet.
            </div>
        @else
            @foreach($recentReports as $report)
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-user-check text-green-500"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">
                            {{ ucfirst($report->density) }} density at {{ $report->location }} 
                            <span class="status-badge {{ $report->status_badge_class }}">
                                {{ $report->status_label }}
                            </span>
                        </div>
                        <div class="activity-time">
                            {{ $report->created_at->diffForHumans() }} by 
                            @if($report->user_id === Auth::id())
                                <strong>You</strong>
                            @else
                                {{ $report->user->name }}
                            @endif
                            • {{ number_format($report->area) }} m²
                        </div>
                        @if($report->notes)
                            <div class="activity-notes">
                                <strong>Notes:</strong> {{ Str::limit($report->notes, 100) }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
        
        <div class="text-center mt-4">
            <a href="{{ route('reports') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Submit New Report
            </a>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize map with both user reports and satellite data
        initMap(
            @json($mapReports),
            @json($hyacinthData)
        );
    });
    
    function initMap(userReports, satelliteData) {
        // Default coordinates for Lake Victoria
        const map = L.map('map').setView([-1.5, 33.4], 8);
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        
        // Add user reports
        userReports.forEach(report => {
            const coords = getCoordinatesForLocation(report.location);
            
            let markerColor;
            switch(report.density) {
                case 'high': markerColor = '#f44336'; break;
                case 'medium': markerColor = '#ff9800'; break;
                case 'low': markerColor = '#ffeb3b'; break;
                default: markerColor = '#9e9e9e';
            }
            
            const icon = L.divIcon({
                className: 'custom-marker',
                html: `<div style="background-color: ${markerColor}; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 10px rgba(0,0,0,0.5);"></div>`,
                iconSize: [20, 20],
                iconAnchor: [10, 10]
            });
            
            const marker = L.marker(coords, { icon: icon }).addTo(map);
            marker.bindPopup(`
                <strong>User Report: ${report.location}</strong><br>
                Density: ${report.density}<br>
                Area: ${report.area} m²<br>
                Total Reports: ${report.report_count}
            `);
        });
        
        // Add satellite data
        satelliteData.forEach(data => {
            const coords = [data.latitude, data.longitude];
            
            let markerColor;
            switch(data.density) {
                case 'high': markerColor = '#d32f2f'; break;
                case 'medium': markerColor = '#f57c00'; break;
                case 'low': markerColor = '#fbc02d'; break;
                default: markerColor = '#9e9e9e';
            }
            
            // Larger marker for satellite data
            const icon = L.divIcon({
                className: 'satellite-marker',
                html: `<div style="background-color: ${markerColor}; width: 24px; height: 24px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 12px rgba(0,0,0,0.7);"></div>`,
                iconSize: [24, 24],
                iconAnchor: [12, 12]
            });
            
            const marker = L.marker(coords, { icon: icon }).addTo(map);
            marker.bindPopup(`
                <strong>Satellite Detection: ${data.location}</strong><br>
                Coverage: ${data.coverage}%<br>
                Density: ${data.density}<br>
                Date: ${data.date}<br>
                Source: ${data.source}
            `);
        });
    }
    
    function getCoordinatesForLocation(locationName) {
        const locationMap = {
            'Lake Victoria - Winam Gulf': [-0.8559, 34.5605],
            'Lake Victoria - Mwanza Gulf': [-1.3, 33.8],
            'Nairobi Dam': [-1.286389, 36.817222],
            'Lake Naivasha': [-0.716667, 36.433333],
            'Lake Nakuru': [-0.3667, 36.0833],
            'Tana River': [-1.5, 39.5],
            'Masinga Reservoir': [-0.9833, 37.4167],
            'Winam Gulf': [-0.4559, 34.5605],
            'Mwanza Gulf': [-2.5167, 32.9167]
        };
        
        return locationMap[locationName] || [-1.5 + (Math.random() - 0.5), 33.4 + (Math.random() - 0.5)];
    }
</script>
@endpush