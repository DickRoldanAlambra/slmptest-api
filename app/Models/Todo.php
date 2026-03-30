<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['title', 'completed', 'user_id'])]
class Todo extends Model
{
    use HasFactory, HasApiTokens;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
