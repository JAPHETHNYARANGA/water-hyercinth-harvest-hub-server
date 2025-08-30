@extends('app')

@section('content')
    <div class="reports-section">
        <h3>Report Hyacinth Sighting</h3>
        
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="report-form">
            @csrf
            
            <div class="form-group">
                <label for="location">Location *</label>
                <input type="text" id="location" name="location" class="form-control" 
                       placeholder="Enter location (e.g., Lake Victoria - East Shore)" 
                       value="{{ old('location') }}" required>
            </div>
            
            <div class="form-group">
                <label for="density">Infestation Density *</label>
                <select id="density" name="density" class="form-control" required>
                    <option value="">Select density level</option>
                    <option value="low" {{ old('density') == 'low' ? 'selected' : '' }}>Low (Covering less than 20%)</option>
                    <option value="medium" {{ old('density') == 'medium' ? 'selected' : '' }}>Medium (Covering 20-60%)</option>
                    <option value="high" {{ old('density') == 'high' ? 'selected' : '' }}>High (Covering more than 60%)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="area">Approximate Area (m²) *</label>
                <input type="number" id="area" name="area" class="form-control" 
                       placeholder="Enter area in square meters" 
                       value="{{ old('area') }}" min="1" step="0.01" required>
            </div>
            
            <div class="form-group">
                <label for="photo">Upload Photo (Optional)</label>
                <input type="file" id="photo" name="photo" class="form-control" accept="image/*">
                <small class="text-muted">Max file size: 2MB. Supported formats: JPG, PNG, GIF</small>
            </div>
            
            <div class="form-group">
                <label for="notes">Additional Notes</label>
                <textarea id="notes" name="notes" class="form-control" rows="3" 
                          placeholder="Add any additional observations">{{ old('notes') }}</textarea>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Submit Report
                </button>
            </div>
        </form>
    </div>
    
    <div class="recent-activity">
        <h3>Your Previous Reports</h3>
        
        @if($reports->isEmpty())
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> You haven't submitted any reports yet.
            </div>
        @else
            @foreach($reports as $report)
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">
                            {{ $report->density_label }} at {{ $report->location }} - {{ number_format($report->area) }} m²
                            <span class="status-badge {{ $report->status_badge_class }}">
                                {{ $report->status_label }}
                            </span>
                        </div>
                        <div class="activity-time">
                            {{ $report->created_at->format('F j, Y') }} - 
                            @if($report->photo_path)
                                <a href="{{ asset('storage/' . $report->photo_path) }}" target="_blank" class="text-link">
                                    <i class="fas fa-image"></i> View Photo
                                </a>
                            @endif
                        </div>
                        @if($report->notes)
                            <div class="activity-notes">
                                <strong>Notes:</strong> {{ $report->notes }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
            
            <!-- Pagination Links -->
            @if($reports->hasPages())
                <div class="pagination">
                    {{ $reports->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection