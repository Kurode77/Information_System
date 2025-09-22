<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'career_opportunity_id',
        'application_data',
        'applicant_name',
        'applicant_email',
        'applicant_phone',
        'cv_path',
        'cover_letter_path',
        'additional_files',
        'status',
        'email_sent',
        'email_sent_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'application_data' => 'array',
            'additional_files' => 'array',
            'email_sent' => 'boolean',
            'email_sent_at' => 'datetime',
        ];
    }

    // Relationships
    public function careerOpportunity()
    {
        return $this->belongsTo(CareerOpportunity::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReviewed($query)
    {
        return $query->where('status', 'reviewed');
    }

    public function scopeShortlisted($query)
    {
        return $query->where('status', 'shortlisted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeEmailNotSent($query)
    {
        return $query->where('email_sent', false);
    }

    public function scopeEmailSent($query)
    {
        return $query->where('email_sent', true);
    }

    // Accessors & Mutators
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'warning',
            'reviewed' => 'info',
            'shortlisted' => 'primary',
            'rejected' => 'danger'
        ];

        return $badges[$this->status] ?? 'secondary';
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Menunggu Review',
            'reviewed' => 'Sudah Direview',
            'shortlisted' => 'Shortlisted',
            'rejected' => 'Ditolak'
        ];

        return $labels[$this->status] ?? 'Unknown';
    }

    public function getFormattedEmailSentAtAttribute()
    {
        return $this->email_sent_at ? $this->email_sent_at->format('d F Y H:i') : null;
    }

    // Helper Methods
    public function getCvUrl()
    {
        if ($this->cv_path) {
            return asset('storage/' . $this->cv_path);
        }
        return null;
    }

    public function getCoverLetterUrl()
    {
        if ($this->cover_letter_path) {
            return asset('storage/' . $this->cover_letter_path);
        }
        return null;
    }

    public function getApplicationValue($field)
    {
        return $this->application_data[$field] ?? null;
    }

    public function markAsReviewed($notes = null)
    {
        $this->update([
            'status' => 'reviewed',
            'notes' => $notes
        ]);
    }

    public function shortlist($notes = null)
    {
        $this->update([
            'status' => 'shortlisted',
            'notes' => $notes
        ]);
    }

    public function reject($notes = null)
    {
        $this->update([
            'status' => 'rejected',
            'notes' => $notes
        ]);
    }

    public function markEmailSent()
    {
        $this->update([
            'email_sent' => true,
            'email_sent_at' => now()
        ]);
    }

    // Media Collections
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cv')
            ->singleFile()
            ->acceptsMimeTypes(['application/pdf']);

        $this->addMediaCollection('cover_letter')
            ->singleFile()
            ->acceptsMimeTypes(['application/pdf']);

        $this->addMediaCollection('additional_files')
            ->acceptsMimeTypes(['application/pdf', 'image/jpeg', 'image/png', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']);
    }
}