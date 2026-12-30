<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Participation policy
    |--------------------------------------------------------------------------
    |
    | These values are defaults. Administrators can override the operational
    | values from the Peer Learning settings screen (stored in peer_settings).
    |
    */

    'minimum_age' => (int) env('PEER_MINIMUM_AGE', 12),

    'guardian_consent_age' => (int) env('PEER_GUARDIAN_CONSENT_AGE', 18),

    'default_max_mentees' => 5,

    'request_expiry_days' => 7,

    'auto_hide_report_threshold' => 3,

    /*
    |--------------------------------------------------------------------------
    | Identity
    |--------------------------------------------------------------------------
    */

    'handle_min' => 3,

    'handle_max' => 24,

    'bio_max' => 500,

    'reserved_handles' => [
        'admin',
        'administrator',
        'calmathics',
        'help',
        'login',
        'logout',
        'mathics',
        'mentor',
        'mentors',
        'moderator',
        'moderation',
        'peer',
        'peerlearning',
        'profile',
        'register',
        'safety',
        'settings',
        'staff',
        'support',
        'teacher',
    ],

    /*
    |--------------------------------------------------------------------------
    | Safeguarding content checks
    |--------------------------------------------------------------------------
    */

    'allowed_link_hosts' => [
        'calmathics.com',
        'www.calmathics.com',
    ],

    /*
    |--------------------------------------------------------------------------
    | School verification storage
    |--------------------------------------------------------------------------
    |
    | Evidence is stored on the private local disk. It is never served from
    | the public disk and is only readable by authorised administrators.
    |
    */

    'verification_disk' => 'local',

    'verification_path' => 'peer/verifications',

    'verification_max_kb' => 2048,

    /*
    |--------------------------------------------------------------------------
    | Availability options
    |--------------------------------------------------------------------------
    */

    'availability' => [
        'days' => [
            'Mon' => 'Monday',
            'Tue' => 'Tuesday',
            'Wed' => 'Wednesday',
            'Thu' => 'Thursday',
            'Fri' => 'Friday',
            'Sat' => 'Saturday',
            'Sun' => 'Sunday',
        ],
        'times' => [
            'morning' => 'Morning (before 12:00)',
            'afternoon' => 'Afternoon (12:00 - 16:00)',
            'evening' => 'Evening (after 16:00)',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Feature flags (defaults; overridden by peer_settings)
    |--------------------------------------------------------------------------
    */

    'features' => [
        'mentor_applications' => false,
        'public_discussions' => true,
    ],

];
