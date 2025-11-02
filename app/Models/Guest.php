<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'message',
        'will_attend',
        'is_visible',
        'email_sent'
    ];

    protected $casts = [
        'will_attend' => 'boolean',
        'is_visible' => 'boolean',
        'email_sent' => 'boolean',
    ];
}