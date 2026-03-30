<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['title', 'url', 'thumbnail_url', 'album_id'])]
class Photo extends Model
{
    use HasFactory, HasApiTokens;

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }
}
