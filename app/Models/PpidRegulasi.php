<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpidRegulasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'file',
        'published_at',
        'sort_order',
    ];

    protected $casts = [
        'published_at' => 'date',
        'sort_order'   => 'integer',
    ];
}