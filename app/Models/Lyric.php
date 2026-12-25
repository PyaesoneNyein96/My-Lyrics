<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lyric extends Model
{
    use HasFactory;

  
    protected $fillable = [
        'title',
        'slug',
        'content',
        'artist_id',
        'album_id',
        'category_id',
        'youtube_url',
        'is_published',
        'views',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'views' => 'integer',
        ];
    }

    /**
     * Get the artist that owns the lyric.
     */
    public function artist(): BelongsTo
    {
        return $this->belongsTo(Artist::class);
    }

    /**
     * Get the album that owns the lyric.
     */
    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    /**
     * Get the category that owns the lyric.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}