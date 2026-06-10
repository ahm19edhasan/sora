<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class board_post extends Model
{
    use HasFactory;

    protected $table = 'board_post';

    public function post() {
        return $this->belongsToMany(Post::class, 'board_post');
    }

    public function user() {
        return $this->belongsToMany(User::class, 'board_post');
    }
}
