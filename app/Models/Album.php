<?php

namespace App\Models;

use App\Models\Artist;
use App\Models\Lyric;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Album extends Model
{
    use HasFactory;


    protected $fillable = [
        'title',
        'artist_id',
    ];

    public function artist():  BelongsTo
    {
        return $this->belongsTo(Artist::class);
    }

  
    public function lyrics(): HasMany
    {
        return $this->hasMany(Lyric::class);
    }
}