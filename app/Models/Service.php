<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'title',
        'scope',
        'description',
        'image',
        'url',
        'lists',
        'status',
    ];

    protected $casts = [
        'lists' => 'array',
        'status'=>'boolean',
        
    ];
}