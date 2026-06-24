<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model {
    protected $table = 'posts';
    protected $fillable = [
        'tittle',
        'description',
        'published',
        'user_id'
    ];
}