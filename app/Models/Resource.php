<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Resource Model — Unit VI */
class Resource extends Model
{
    protected $fillable = [
        'title', 'description', 'file_url', 'file_type', 'language', 'is_published',
    ];

    protected $casts = ['is_published' => 'boolean'];
}
