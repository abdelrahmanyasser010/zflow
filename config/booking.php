<?php

/*
|--------------------------------------------------------------------------
| Consultation Booking Configuration
|--------------------------------------------------------------------------
|
| Configuration-driven scheduling-request system. There is NO live calendar
| integration: the UI collects a *requested* slot which is stored as a
| PENDING consultation request and confirmed by the team afterwards.
|
| Slots are generated in the application timezone (APP_TIMEZONE).
*/

return [

    // Consultation types offered in the booking modal.
    // Labels/descriptions resolve through the `booking.services.<key>.*` i18n
    // keys. `duration` is in minutes (shown when present).
    'services' => [
        ['key' => 'zoho_erp', 'duration' => 60],
        ['key' => 'ai_automation', 'duration' => 60],
        ['key' => 'custom_software', 'duration' => 60],
        ['key' => 'mobile_app', 'duration' => 60],
        ['key' => 'website_ecommerce', 'duration' => 60],
        ['key' => 'it_services', 'duration' => 60],
        ['key' => 'general', 'duration' => 30],
    ],

    // Business hours per weekday (null = closed), in the app timezone.
    'hours' => [
        'sunday' => ['09:00', '17:00'],
        'monday' => ['09:00', '17:00'],
        'tuesday' => ['09:00', '17:00'],
        'wednesday' => ['09:00', '17:00'],
        'thursday' => ['09:00', '17:00'],
        'friday' => null,
        'saturday' => null,
    ],

    // Length of one slot (minutes). Start times step by this value.
    'slot_minutes' => 60,

    // How far ahead a slot must be when booking the current day (hours).
    'lead_hours' => 2,

    // Booking window: today + this many days.
    'max_days' => 13,

];
