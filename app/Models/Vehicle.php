<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'year',
        'price',
        'description',
        'image',
        'specs',
    ];

    protected $casts = [
        'specs' => 'array',
        'price' => 'integer',
        'year' => 'integer',
    ];
}
