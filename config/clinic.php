<?php
//config/clinic.php
return [
    'phone_numbers' => ['+20 11 52577753', '+20 10 33592577', '+20 11 02867469', '+20 10 60656797'],
    'whatsapp' => '',
    'map_url' => 'https://maps.app.goo.gl/N9mnCkip66TmFhH66',
    'hours' => [
        'saturday' => ['open' => '16:00', 'close' => '22:00'],
        'sunday' => ['open' => '16:00', 'close' => '22:00'],
        'monday' => ['open' => '16:00', 'close' => '22:00'],
        'tuesday' => ['open' => '16:00', 'close' => '22:00'],
        'wednesday' => ['open' => '16:00', 'close' => '22:00'],
        'thursday' => ['open' => '16:00', 'close' => '22:00'],
        'friday' => null,
    ],
    'addresses' => [
        'branch1' => 'B1Address',
        'branch2' => 'B2Address',
    ],
    'branches' => [
        [
            'name' => ['en' => 'First Branch', 'ar' => 'الفرع الأول'],
            'address' => ['en' => 'Street, area, city', 'ar' => 'الشارع، المنطقة، المدينة'],
            'hours' => ['en' => 'Days and times', 'ar' => 'الأيام والمواعيد'],
            'phone' => '01XXXXXXXXX',
            'whatsapp' => '201XXXXXXXXX',
            'map' => '',
        ],
        [
            'name' => ['en' => 'Second Branch', 'ar' => 'الفرع الثاني'],
            'address' => ['en' => 'Street, area, city', 'ar' => 'الشارع، المنطقة، المدينة'],
            'hours' => ['en' => 'Days and times', 'ar' => 'الأيام والمواعيد'],
            'phone' => '01XXXXXXXXX',
            'whatsapp' => '201XXXXXXXXX',
            'map' => '',
        ],
    ],
];
