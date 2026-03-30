<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'body', 'post_id'])]
class Comment extends Model
{
    use HasFactory, HasApiTokens;

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
