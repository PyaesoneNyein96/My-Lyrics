<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'type',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => 'string',
        ];
    }

    /**
     * Get the type badge color for the artist.
     */
    public function typeBadgeColor(): string
    {
        return $this->type === 'band' ? 'primary' : 'info';
    }

    /**
     * Get the type label for the artist.
     */
    public function typeLabel(): string
    {
        return $this->type === 'band' ? 'Band' : 'Solo';
    }

    /**
     * Get the albums for the artist.
     */
    public function albums()
    {
        return $this->hasMany(Album::class);
    }

    /**
     * Get the lyrics for the artist.
     */
    public function lyrics()
    {
        return $this->hasMany(Lyric::class);
    }
}
