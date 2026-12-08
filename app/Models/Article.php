<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['title', 'author', 'content', 'thumbnail', 'published_at', 'status'];

    protected $casts = ['published_at' => 'date'];
}
