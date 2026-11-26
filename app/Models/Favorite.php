<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Favorite extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'store_title',
        'store_image',
        'store_tag',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
