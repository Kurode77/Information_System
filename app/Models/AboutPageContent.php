<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutPageContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_key',
        'section_title',
        'content',
        'featured_image',
        'gallery_images',
        'sort_order',
        'is_active',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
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

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    public function scopeByKey($query, $key)
    {
        return $query->where('section_key', $key);
    }

    // Accessors & Mutators
    public function getFeaturedImageUrlAttribute()
    {
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }
        return null;
    }

    public function getSectionKeyLabelAttribute()
    {
        $labels = [
            'what_is' => 'Apa itu CDC',
            'vision' => 'Visi',
            'mission' => 'Misi',
            'history' => 'Sejarah',
            'objectives' => 'Tujuan',
            'services' => 'Layanan',
            'team' => 'Tim',
        ];

        return $labels[$this->section_key] ?? $this->section_title;
    }

    // Helper Methods
    public static function getByKey($key)
    {
        return self::where('section_key', $key)->first();
    }

    public static function createOrUpdateSection($key, $title, $content, $featuredImage = null)
    {
        return self::updateOrCreate(
            ['section_key' => $key],
            [
                'section_title' => $title,
                'content' => $content,
                'featured_image' => $featuredImage,
                'is_active' => true,
                'updated_by' => auth()->id(),
            ]
        );
    }

    // Media Collections
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this->addMediaCollection('gallery')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }
}