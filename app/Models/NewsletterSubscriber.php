<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NewsletterSubscriber extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'name',
        'status',
        'subscribed_at',
        'unsubscribed_at',
        'verification_token',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'subscribed_at' => 'datetime',
            'unsubscribed_at' => 'datetime',
            'is_verified' => 'boolean',
        ];
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeUnsubscribed($query)
    {
        return $query->where('status', 'unsubscribed');
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeUnverified($query)
    {
        return $query->where('is_verified', false);
    }

    // Accessors & Mutators
    public function getFormattedSubscribedAtAttribute()
    {
        return $this->subscribed_at->format('d F Y');
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'active' => 'success',
            'unsubscribed' => 'danger'
        ];

        return $badges[$this->status] ?? 'secondary';
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'active' => 'Active',
            'unsubscribed' => 'Unsubscribed'
        ];

        return $labels[$this->status] ?? 'Unknown';
    }

    // Helper Methods
    public static function createSubscriber($email, $name = null)
    {
        return self::create([
            'email' => $email,
            'name' => $name,
            'status' => 'active',
            'subscribed_at' => now(),
            'verification_token' => Str::random(60),
            'is_verified' => false,
        ]);
    }

    public function unsubscribe()
    {
        $this->update([
            'status' => 'unsubscribed',
            'unsubscribed_at' => now()
        ]);
    }

    public function resubscribe()
    {
        $this->update([
            'status' => 'active',
            'subscribed_at' => now(),
            'unsubscribed_at' => null
        ]);
    }

    public function verify()
    {
        $this->update([
            'is_verified' => true,
            'verification_token' => null
        ]);
    }

    public function generateVerificationToken()
    {
        $this->update([
            'verification_token' => Str::random(60)
        ]);
    }
}