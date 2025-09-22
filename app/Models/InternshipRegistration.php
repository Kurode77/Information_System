<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternshipRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'internship_program_id',
        'student_name',
        'student_id',
        'email',
        'phone',
        'department',
        'semester',
        'gpa',
        'motivation_letter',
        'cv_path',
        'portfolio_path',
        'additional_documents',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'gpa' => 'float',
            'additional_documents' => 'array',
        ];
    }

    // Relationships
    public function internshipProgram()
    {
        return $this->belongsTo(InternshipProgram::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeByProgram($query, $programId)
    {
        return $query->where('internship_program_id', $programId);
    }

    // Accessors & Mutators
    public function getFormattedGpaAttribute()
    {
        return number_format($this->gpa, 2);
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'warning',
            'accepted' => 'success',
            'rejected' => 'danger'
        ];

        return $badges[$this->status] ?? 'secondary';
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Menunggu Review',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak'
        ];

        return $labels[$this->status] ?? 'Unknown';
    }

    // Helper Methods
    public function getCvUrl()
    {
        if ($this->cv_path) {
            return asset('storage/' . $this->cv_path);
        }
        return null;
    }

    public function getPortfolioUrl()
    {
        if ($this->portfolio_path) {
            return asset('storage/' . $this->portfolio_path);
        }
        return null;
    }

    public function accept($notes = null)
    {
        $this->update([
            'status' => 'accepted',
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

    // Media Collections
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cv')
            ->singleFile()
            ->acceptsMimeTypes(['application/pdf']);

        $this->addMediaCollection('portfolio')
            ->singleFile()
            ->acceptsMimeTypes(['application/pdf']);

        $this->addMediaCollection('additional_documents')
            ->acceptsMimeTypes(['application/pdf', 'image/jpeg', 'image/png']);
    }
}