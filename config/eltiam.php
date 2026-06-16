<?php

return [

    'name' => env('ELTIAM_NAME', 'Eltiam'),

    'api' => [
        'version' => 'v1',
        'default_per_page' => 25,
        'max_per_page' => 100,
    ],

    'organization' => [
        'header' => 'X-Organization-Id',
        'trial_days' => 30,
        'trial_plan_name' => 'Trial',
    ],

    'therapist' => [
        'avatar_disk' => env('ELTIAM_THERAPIST_AVATAR_DISK', 'public'),
        'avatar_max_kb' => (int) env('ELTIAM_THERAPIST_AVATAR_MAX_KB', 2048),
    ],

];
