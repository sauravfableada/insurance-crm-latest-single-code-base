<?php

return [
    'is_active' => true,
    'company_name' => env('HELPLINE_COMPANY', 'Fablead Developers Technolab'),
    'phone' => env('HELPLINE_PHONE', '+91 9824734531'),
    'phone_href' => env('HELPLINE_PHONE_HREF', '+919824734531'),
    'whatsapp' => env('HELPLINE_WHATSAPP', '919824734531'),
    'email' => env('HELPLINE_EMAIL', 'info@fableadtechnolabs.com'),
    'timezone' => env('HELPLINE_TIMEZONE', 'Asia/Kolkata'),
    'timezone_label' => env('HELPLINE_TIMEZONE_LABEL', 'IST'),
    'schedule' => [
        'mon_fri' => [
            'label' => 'Monday – Friday',
            'short_label' => 'Mon–Fri',
            'time_text' => '10:00 AM – 6:00 PM',
            'short_time' => '10 AM–6 PM',
            'start' => '10:00',
            'end' => '18:00',
        ],
        'saturday' => [
            'label' => 'Saturday',
            'short_label' => 'Sat',
            'time_text' => '10:00 AM – 1:00 PM',
            'short_time' => '10 AM–1 PM',
            'start' => '10:00',
            'end' => '13:00',
        ],
        'sunday' => [
            'label' => 'Sunday',
            'short_label' => 'Sun',
            'time_text' => 'Closed',
            'short_time' => 'Closed',
            'start' => null,
            'end' => null,
        ],
    ],
];
