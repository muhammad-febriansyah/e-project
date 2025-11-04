<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'keyword',
        'email',
        'address',
        'phone',
        'description',
        'logo',
    ];

    protected $casts = [
        'site_name' => 'string',
        'keyword' => 'string',
        'email' => 'string',
        'address' => 'string',
        'phone' => 'string',
        'description' => 'string',
        'logo' => 'string',
    ];
}
