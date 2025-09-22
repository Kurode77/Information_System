<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CareerOpportunity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'company_name',
        'company_email',
        'company_phone',
        'company_website',
        'company_logo',
        'type',
        'location',
        'work_type',
        'employment_type',
        'description',
        'requirements',
        'benefits',
        'salary_range',
        'deadline',
        'application_type',
        'external_link',
        'application_fields',
        'is_active',
        'is_featured',
        'view_count',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'requirements' => 'array',
            'benefits' => 'array',
            'application_fields' => 'array',
            'deadline' => 'datetime',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'view_count' => 'integer',
        ];
    }

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeNotExpired($query)
    {
        return $query->where('deadline', '>=', now()->format('Y-m-d'));
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeJobs($query)
    {
        return $query->where('type', 'job');
    }

    public function scopeInternships($query)
    {
        return $query->where('type', 'internship');
    }

    public function scopeByWorkType($query, $workType)
    {
        return $query->where('work_type', $workType);
    }

    public function scopeByEmploymentType($query, $employmentType)
    {
        return $query->where('employment_type', $employmentType);
    }

    // Accessors & Mutators
    public function getIsExpiredAttribute()
    {
        return $this->deadline < now();
    }

    public function getDaysUntilDeadlineAttribute()
    {
        return now()->diffInDays($this->deadline, false);
    }

    public function getFormattedDeadlineAttribute()
    {
        return $this->deadline->format('d F Y');
    }

    public function getIsExternalApplicationAttribute()
    {
        return $this->application_type === 'external';
    }

    public function getIsInternalApplicationAttribute()
    {
        return $this->application_type === 'internal';
    }

    public function getApplicationCountAttribute()
    {
        return $this->jobApplications()->count();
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

    // Media Collections
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('company_logo')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }
}