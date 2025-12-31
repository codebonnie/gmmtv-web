<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    use HasFactory;

    protected $table = 'artist';

    protected $fillable = [
        'name',
        'nickname',
        'image',
        'biography',
        'filmography',
        'awards',
        'birth_date',
        'education',
        'nationality',
        'instagram_url',
        'tiktok_url',
        'x_url'
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];
}
