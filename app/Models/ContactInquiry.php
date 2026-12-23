<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInquiry extends Model
{
    protected $hidden = ['submission_hash', 'notification_state', 'dispatch_attempts'];

    protected $fillable = ['type', 'name', 'email', 'phone', 'company', 'service', 'message', 'preferred_time', 'locale', 'status'];

    protected $casts = ['preferred_time' => 'datetime'];
}
