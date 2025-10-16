<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $table = 'news'; // Tên bảng trong database

    protected $fillable = [
        'title',
        'content',
    ];

    // Quan hệ 1-nhiều: 1 bài viết có nhiều bình luận
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
