<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Post extends Content
{
    public function scopeLive(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }
}
