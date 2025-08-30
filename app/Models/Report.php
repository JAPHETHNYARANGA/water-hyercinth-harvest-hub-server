<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
     use HasFactory;

    protected $fillable = [
        'user_id',
        'location',
        'density',
        'area',
        'notes',
        'photo_path',
        'status'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function getDensityLabelAttribute(): string
    {
        return match($this->density) {
            'low' => 'Low (Covering less than 20%)',
            'medium' => 'Medium (Covering 20-60%)',
            'high' => 'High (Covering more than 60%)',
            default => 'Unknown'
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'pending' => 'status-new',
            'verified' => 'status-confirmed',
            'cleared' => 'status-cleared',
            default => ''
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return ucfirst($this->status);
    }
}
