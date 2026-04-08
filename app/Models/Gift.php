<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gift extends Model
{
     protected $fillable = [
        'recipient_name',
        'recipient_phone',
        'package_type',
        'stage',
        'subject',
        'sessions_count',
        'price',
        'user_id',
        'is_used',
    ];
}
