<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Hostel Settings
    |--------------------------------------------------------------------------
    |
    | This file contains configuration settings for the hostel management system.
    | You can customize these settings according to your hostel requirements.
    |
    */

    'default_room_capacity' => 4,
    'max_room_capacity' => 6,
    'min_room_capacity' => 1,
    
    'booking_settings' => [
        'advance_payment_percentage' => 30,
        'refund_deadline_days' => 7,
        'max_booking_duration_months' => 12,
    ],
    
    'payment_settings' => [
        'late_fee_percentage' => 5,
        'grace_period_days' => 5,
        'currency' => 'USD',
    ],
    
    'maintenance_settings' => [
        'response_time_hours' => 24,
        'escalation_time_hours' => 72,
    ],
    
    'notice_settings' => [
        'default_expiry_days' => 30,
        'max_notice_length' => 1000,
    ],
];
