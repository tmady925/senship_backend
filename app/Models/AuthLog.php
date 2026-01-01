<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthLog extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'action',
        'ip_address',
        'user_agent',
    ];
}
