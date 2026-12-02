<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'category',
        'title',
        'content',
        'image',
        'published_at',
    ];

    protected $appends = ['created_at_date'];

    public function getCreatedAtDateAttribute(): ?string
    {
        return $this->published_at ?? ($this->created_at ? $this->created_at->format('Y-m-d') : null);
    }
}
