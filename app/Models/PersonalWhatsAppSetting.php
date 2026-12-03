<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalWhatsAppSetting extends Model
{
    use HasFactory;

    protected $table = 'personal_whatsapp_settings';

    protected $fillable = [
        'user_id',
        'session_id',
        'phone_number',
        'status',
        'is_active',
        'connected_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'connected_at' => 'datetime',
    ];
}
