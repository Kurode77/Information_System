<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternshipProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'company_name',
        'company_email',
        'company_logo',
        'description',
        'requirements',
        'duration',
        'location',
        'start_date',
        'end_date',
        'registration_deadline',
        'quota',
        'benefits',
        'status',
        'is_active',
        'view_count',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'requirements' => 'array',
            'benefits' => 'array',
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'registration_deadline' => 'datetime',
            'quota' => 'integer',
            'is_active' => 'boolean',
            'view_count' => 'integer',
        ];
    }

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations()
    {
        return $this->hasMany(InternshipRegistration::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeInternship($query)
    {
        return $query->where('type', 'internship');
    }

    public function scopeMbkm($query)
    {
        return $query->where('type', 'mbkm');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeNotExpired($query)
    {
        return $query->where('registration_deadline', '>=', now()->format('Y-m-d'));
    }

    // Accessors & Mutators
    public function getIsExpiredAttribute()
    {
        return $this->registration_deadline < now();
    }

    public function getDaysUntilDeadlineAttribute()
    {
        return now()->diffInDays($this->registration_deadline, false);
    }

    public function getFormattedRegistrationDeadlineAttribute()
    {
        return $this->registration_deadline->format('d F Y');
    }

    public function getFormattedStartDateAttribute()
    {
        return $this->start_date->format('d F Y');
    }

    public function getFormattedEndDateAttribute()
    {
        return $this->end_date->format('d F Y');
    }

    public function getRegistrationCountAttribute()
    {
        return $this->registrations()->count();
    }

    public function getAvailableQuotaAttribute()
    {
        if ($this->quota) {
            return $this->quota - $this->registration_count;
        }
        return null;
    }

    public function getIsFullAttribute()
    {
        if ($this->quota) {
            return $this->registration_count >= $this->quota;
        }
        return false;
    }

    public function getAcceptedRegistrationsCountAttribute()
    {
        return $this->registrations()->where('status', 'accepted')->count();
    }

    public function getPendingRegistrationsCountAttribute()
    {
        return $this->registrations()->where('status', 'pending')->count();
    }

    // Helper Methods
    public function incrementViewCount()
    {
        $this->increment('view_count');
    }

    public function getCompanyLogoUrl()
    {
        if ($this->company_logo) {
            return asset('storage/' . $this->company_logo);
        }
        return asset('images/default-company-logo.png');
    }

    public function canRegister()
    {
        return !$this->is_expired && 
               $this->status === 'open' && 
               $this->is_active && 
               !$this->is_full;
    }

    // Media Collections
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('company_logo')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }
}