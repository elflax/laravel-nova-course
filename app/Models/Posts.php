<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posts extends Model
{
    protected $table = 'posts';

    protected $fillable = [
        'title',
        'content',
        'published_at',
        'views',
        'is_featured',
        'author_id',
        'is_published',
    ];
}
