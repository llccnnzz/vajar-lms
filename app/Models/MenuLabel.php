<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class MenuLabel extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'default_name',
        'custom_name',
    ];

    public function getDisplayNameAttribute()
    {
        return $this->custom_name ?? $this->default_name;
    }

    public static function getLabel($slug)
    {
        return Cache::remember("menu_label_{$slug}", 3600, function () use ($slug) {
            $menuLabel = self::where('slug', $slug)->first();
            return $menuLabel ? $menuLabel->display_name : ucwords(str_replace('-', ' ', $slug));
        });
    }

    public static function clearCache()
    {
        $slugs = self::pluck('slug');
        foreach ($slugs as $slug) {
            Cache::forget("menu_label_{$slug}");
        }
    }

    protected static function boot()
    {
        parent::boot();

        static::saved(function () {
            self::clearCache();
        });

        static::deleted(function () {
            self::clearCache();
        });
    }
}
