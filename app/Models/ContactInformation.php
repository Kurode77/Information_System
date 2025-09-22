<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactInformation extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'label',
        'value',
        'description',
        'icon',
        'sort_order',
        'is_active',
        'is_public',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'is_public' => 'boolean',
        ];
    }

    // Relationships
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    // Accessors & Mutators
    public function getTypeLabelAttribute()
    {
        $labels = [
            'phone' => 'Telepon',
            'email' => 'Email',
            'address' => 'Alamat',
            'social_media' => 'Media Sosial',
            'website' => 'Website',
        ];

        return $labels[$this->type] ?? $this->type;
    }

    public function getFormattedValueAttribute()
    {
        switch ($this->type) {
            case 'phone':
                return $this->formatPhoneNumber($this->value);
            case 'email':
                return $this->value;
            case 'social_media':
            case 'website':
                return $this->formatUrl($this->value);
            default:
                return $this->value;
        }
    }

    public function getClickableValueAttribute()
    {
        switch ($this->type) {
            case 'phone':
                return 'tel:' . preg_replace('/[^0-9+]/', '', $this->value);
            case 'email':
                return 'mailto:' . $this->value;
            case 'social_media':
            case 'website':
                return $this->ensureUrl($this->value);
            default:
                return $this->value;
        }
    }

    public function getIconClassAttribute()
    {
        if ($this->icon) {
            return $this->icon;
        }

        // Default icons based on type and label
        $defaultIcons = [
            'phone' => 'fas fa-phone',
            'email' => 'fas fa-envelope',
            'address' => 'fas fa-map-marker-alt',
            'social_media' => $this->getSocialMediaIcon(),
            'website' => 'fas fa-globe',
        ];

        return $defaultIcons[$this->type] ?? 'fas fa-info-circle';
    }

    // Helper Methods
    private function formatPhoneNumber($phone)
    {
        // Format Indonesian phone number
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (substr($phone, 0, 1) === '0') {
            $phone = '+62' . substr($phone, 1);
        } elseif (substr($phone, 0, 2) === '62') {
            $phone = '+' . $phone;
        } elseif (substr($phone, 0, 3) !== '+62') {
            $phone = '+62' . $phone;
        }

        return $phone;
    }

    private function formatUrl($url)
    {
        if (!$url) return $url;
        
        // Remove protocol for display
        return preg_replace('/^https?:\/\//', '', $url);
    }

    private function ensureUrl($url)
    {
        if (!$url) return $url;
        
        if (!preg_match('/^https?:\/\//', $url)) {
            return 'https://' . $url;
        }
        
        return $url;
    }

    private function getSocialMediaIcon()
    {
        $label = strtolower($this->label);
        
        $socialIcons = [
            'instagram' => 'fab fa-instagram',
            'facebook' => 'fab fa-facebook',
            'twitter' => 'fab fa-twitter',
            'linkedin' => 'fab fa-linkedin',
            'youtube' => 'fab fa-youtube',
            'whatsapp' => 'fab fa-whatsapp',
            'telegram' => 'fab fa-telegram',
            'tiktok' => 'fab fa-tiktok',
        ];

        foreach ($socialIcons as $platform => $icon) {
            if (strpos($label, $platform) !== false) {
                return $icon;
            }
        }

        return 'fas fa-share-alt';
    }

    public static function getContactsByType($type)
    {
        return self::active()
                  ->public()
                  ->byType($type)
                  ->ordered()
                  ->get();
    }

    public static function getAllPublicContacts()
    {
        return self::active()
                  ->public()
                  ->ordered()
                  ->get()
                  ->groupBy('type');
    }
}