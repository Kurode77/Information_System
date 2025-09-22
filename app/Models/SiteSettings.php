<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'label',
        'value',
        'type',
        'description',
        'group',
        'sort_order',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    // Relationships
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Scopes
    public function scopeByGroup($query, $group)
    {
        return $query->where('group', $group);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    // Accessors & Mutators
    public function getFormattedValueAttribute()
    {
        switch ($this->type) {
            case 'boolean':
                return (bool) $this->value;
            case 'json':
                return json_decode($this->value, true);
            case 'file':
                return $this->value ? asset('storage/' . $this->value) : null;
            default:
                return $this->value;
        }
    }

    public function setValueAttribute($value)
    {
        if ($this->type === 'json') {
            $this->attributes['value'] = is_string($value) ? $value : json_encode($value);
        } else {
            $this->attributes['value'] = $value;
        }
    }

    // Static Methods
    public static function get($key, $default = null)
    {
        $cacheKey = "setting_{$key}";
        
        return Cache::remember($cacheKey, 3600, function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            return $setting ? $setting->formatted_value : $default;
        });
    }

    public static function set($key, $value, $label = null, $type = 'text', $group = 'general')
    {
        $setting = self::updateOrCreate(
            ['key' => $key],
            [
                'label' => $label ?: $key,
                'value' => $value,
                'type' => $type,
                'group' => $group,
                'updated_by' => auth()->id(),
            ]
        );

        // Clear cache
        Cache::forget("setting_{$key}");
        
        return $setting;
    }

    public static function getByGroup($group)
    {
        $cacheKey = "settings_group_{$group}";
        
        return Cache::remember($cacheKey, 3600, function () use ($group) {
            return self::byGroup($group)
                      ->ordered()
                      ->get()
                      ->pluck('formatted_value', 'key')
                      ->toArray();
        });
    }

    public static function getAllSettings()
    {
        $cacheKey = 'all_settings';
        
        return Cache::remember($cacheKey, 3600, function () {
            return self::all()
                      ->groupBy('group')
                      ->map(function ($settings) {
                          return $settings->pluck('formatted_value', 'key');
                      })
                      ->toArray();
        });
    }

    public static function clearCache()
    {
        $keys = self::pluck('key');
        
        foreach ($keys as $key) {
            Cache::forget("setting_{$key}");
        }
        
        Cache::forget('all_settings');
        
        $groups = self::distinct('group')->pluck('group');
        foreach ($groups as $group) {
            Cache::forget("settings_group_{$group}");
        }
    }

    // Boot method to clear cache on model events
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($setting) {
            Cache::forget("setting_{$setting->key}");
            Cache::forget("settings_group_{$setting->group}");
            Cache::forget('all_settings');
        });

        static::deleted(function ($setting) {
            Cache::forget("setting_{$setting->key}");
            Cache::forget("settings_group_{$setting->group}");
            Cache::forget('all_settings');
        });
    }
}