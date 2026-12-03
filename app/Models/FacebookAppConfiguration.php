<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacebookAppConfiguration extends Model
{
    use HasFactory;

    protected $table = 'facebook_app_configurations';

    protected $fillable = [
        'app_id',
        'app_secret',
        'phone_number_id',
        'business_account_id',
        'access_token',
        'verify_token',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
