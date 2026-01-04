<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryArticle extends Model
{
    protected $table = 'history_articles';

    protected $fillable = [
        'title',
        'slug',
        'author_name',
        'cover_path',
        'content',
        'status',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
