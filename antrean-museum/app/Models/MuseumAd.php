<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MuseumAd extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image_path',
        'image_data',
        'image_mime',
        'duration_seconds',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'duration_seconds' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function imageUrl(): string
    {
        $hasDatabaseImage = array_key_exists('has_database_image', $this->attributes)
            ? (bool) $this->attributes['has_database_image']
            : $this->image_data !== null;

        if ($hasDatabaseImage) {
            return route('queue.ads.image', $this);
        }

        return Storage::disk(config('filesystems.ads_disk', 'public'))->url($this->image_path);
    }
}
