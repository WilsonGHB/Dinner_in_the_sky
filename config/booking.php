<?php

$everyDay = range(0, 6);

return [
    'max_guests' => 4,
    'hold_minutes' => 10,
    'booking_horizon_years' => 1,
    'sessions' => [
        'Lunch' => [
            'price' => 150,
            'category' => 'lunch',
            'available_days' => $everyDay,
            'welcome_time' => '12:00',
            'takeoff_time' => '13:30',
        ],
        'Dinner 1' => [
            'price' => 180,
            'category' => 'dinner',
            'available_days' => $everyDay,
            'welcome_time' => '18:00',
            'takeoff_time' => '19:30',
        ],
        'Dinner 2' => [
            'price' => 180,
            'category' => 'dinner',
            'available_days' => $everyDay,
            'welcome_time' => '19:30',
            'takeoff_time' => '21:00',
        ],
        'Cocktail & Tapas' => [
            'price' => 130,
            'category' => 'cocktail',
            'available_days' => [0, 6],
            // The project had conflicting separate cocktail and tapas times; confirm the intended schedule.
            'schedule_label' => 'Tijd nog te bevestigen',
        ],
    ],
    'extras' => [
        'celebrate' => [
            'product_id' => 1,
            'name' => 'Celebrate in the Sky',
            'description' => 'De inhoud van dit arrangement is niet gespecificeerd.',
            'price' => 175,
            'service_fee' => 5.33,
            'max_quantity' => 8,
            'image' => '../afbeeldignen/champagne_1.webp',
            'image_alt' => 'Fles champagne voor Celebrate in the Sky',
        ],
        'champagne' => [
            'product_id' => 2,
            'name' => 'Champagne in the Sky',
            'description' => 'De inhoud van dit product is niet gespecificeerd.',
            'price' => 95,
            'service_fee' => 3.39,
            'max_quantity' => 8,
            'image' => '../afbeeldignen/champagne.2e.webp',
            'image_alt' => 'Champagnefles voor Champagne in the Sky',
        ],
    ],
];
