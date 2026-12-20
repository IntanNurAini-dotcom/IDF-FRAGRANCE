<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class AromaStory extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'reviewer_name',
        'title',
        'scent_mood',
        'youtube_url',
        'thumbnail',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Extract the 11-character YouTube video ID from Shorts, watch, share, or embed links.
     */
    public function getYoutubeIdAttribute(): ?string
    {
        if (empty($this->youtube_url)) {
            return null;
        }

        if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~i', (string) $this->youtube_url, $match)) {
            return $match[1];
        }

        return null;
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $id = $this->youtube_id;

        return $id
            ? 'https://www.youtube-nocookie.com/embed/' . $id . '?autoplay=1&rel=0'
            : null;
    }

    public function getIsVerticalYoutubeAttribute(): bool
    {
        return str_contains(strtolower((string) $this->youtube_url), '/shorts/');
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (!empty($this->thumbnail)) {
            if (str_starts_with($this->thumbnail, 'http')) {
                return $this->thumbnail;
            }
            if (Storage::disk('public')->exists($this->thumbnail) || file_exists(storage_path('app/public/' . $this->thumbnail))) {
                return asset('storage/' . $this->thumbnail);
            }
            if (file_exists(public_path($this->thumbnail))) {
                return asset($this->thumbnail);
            }
        }

        if ($this->youtube_id) {
            return 'https://i.ytimg.com/vi/' . $this->youtube_id . '/hqdefault.jpg';
        }

        return asset('images/placeholders/product-placeholder.svg');
    }
}
