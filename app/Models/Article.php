<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'published_at',
    ];

    // Casting agar published_at otomatis jadi objek Carbon (bisa diformat tanggalnya)
    protected $casts = [
        'published_at' => 'datetime',
    ];
}