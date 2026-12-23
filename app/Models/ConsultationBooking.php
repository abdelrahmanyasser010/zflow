<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// A PENDING consultation request captured by the booking modal. There is no
// live calendar integration: `booked_date`/`booked_time` are the *requested*
// slot (app timezone) until the team confirms the appointment.
// Note: booked_date stays a plain Y-m-d string (no date cast) so slot-conflict
// queries compare consistently across drivers.
class ConsultationBooking extends Model
{
    protected $hidden = [
        'submission_hash', 'notification_state', 'dispatch_attempts',
        'internal_notification_state', 'internal_dispatch_attempts',
        'customer_notification_state', 'customer_dispatch_attempts',
    ];

    protected $fillable = ['locale', 'service', 'booked_date', 'booked_time', 'duration_minutes', 'name', 'email', 'phone', 'company', 'employees', 'notes', 'status'];
}
