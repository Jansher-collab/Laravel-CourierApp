<?php

return [

    /*
    |----------------------------------------------------------------------
    | SMS Driver
    |----------------------------------------------------------------------
    | 'log'    → stub, logs to storage/logs/laravel.log (local dev)
    | 'twilio' → sends real SMS via Twilio API
    |
    | Set SMS_DRIVER=twilio in your .env for production.
    */

    'driver' => env('SMS_DRIVER', 'log'),

    'twilio' => [
        'sid'   => env('TWILIO_SID'),
        'token' => env('TWILIO_TOKEN'),
        'from'  => env('TWILIO_FROM'),
    ],

];
