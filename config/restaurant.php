<?php

// Edit the restaurant's public information here, not inside the page layout.
return [
    // Change the big headlines here.
    'headlines' => [
        'hero' => 'MOMO',
        'menu' => 'What’s cooking',
        'reviews' => 'What People Say About Us !',
        'visit' => 'Where to Find Us',
        'contact' => 'Who are We ?',
    ],

    'founder' => 'Amrit Pal Singh Sidhu',
    'instagram' => 'https://www.instagram.com/momosjunction3b2/',
    'swiggy' => 'https://www.swiggy.com/city/chandigarh/momos-junction-north-mohali-3b2-north-mohali-rest537334',
    'zomato' => 'https://www.zomato.com/chandigarh/momos-junction-phase-3-mohali',

    // Contact form messages are emailed here. Set OWNER_EMAIL in .env.
    'owner_email' => env('OWNER_EMAIL'),

    // 24-hour times in India. The page shows "Open now" or "Closed now" from these.
    'hours' => ['opens' => '16:00', 'closes' => '01:00', 'text' => '4 pm to 1 am'],

    // The three plates at the top of the page. Use dish names from the menu that have photos.
    // The first one is the big plate.
    'hero' => ['Chicken tikka', 'Paneer momo', 'Tandoori paneer momo'],

    // Set only a confirmed WhatsApp number, including the country code, in .env.
    'whatsapp' => env('WHATSAPP_NUMBER'),
    // A null link intentionally hides directions until the second map pin is confirmed.
    'outlets' => [
        [
            'name' => ' SHOP 1',
            'address' => 'Booth Number 53, Phase 3B2, Sahibzada Ajit Singh Nagar, Punjab 160059',
            'phone' => '86994 70013',
            'map' => 'https://www.google.com/maps/search/?api=1&query=Momos+Junction&query_place_id=ChIJFUypBMDvDzkRboc_d-D5vb4',
        ],
        [
            'name' => 'Central Kitchen',
            'address' => 'SCF-81, Phase 6, Sector 56, Sahibzada Ajit Singh Nagar, Punjab 160055',
            'phone' => '86994 70013',
            'map' => 'https://www.google.com/maps/place/SCF-81,+Phase+6,+Sector+56,+Sahibzada+Ajit+Singh+Nagar,+Punjab+160055/@30.7324554,76.7181063,21z/data=!4m6!3m5!1s0x390fee6c5c9ed2bb:0x8e37aec3b17d56df!8m2!3d30.7325457!4d76.7181442!16s%2Fg%2F11ll6q0w0j?entry=ttu&g_ep=EgoyMDI2MTIxNi4wIKXMDSoASAFQAw%3D%3D',
        ],
        [
            'name' => 'SHOP 2',
            'address' => 'booth no 89, Phase 3B2, Sahibzada Ajit Singh Nagar, Punjab 160059',
            'phone' => '98778 16840',
            'map' => 'https://www.google.com/maps/place/Bunny+Bhaaji/@30.7093529,76.7122341,15z/data=!3m1!4b1!4m6!3m5!1s0x390fef0d34aeddd5:0x674c5c0d52db86b1!8m2!3d30.7093533!4d76.7225124!16s%2Fg%2F11w_v1bfsh?entry=ttu&g_ep=EgoyMDI2MTIxNi4wIKXMDSoASAFQAw%3D%3D',
        ],
    ],

    // Each dish: name, vegetarian (true or false), price in rupees (null shows "Ask us"), and an optional true for Bestseller.
    // Photo: save it in public/images/menu with the dish name, like veggie-momo.jpg.
    'menu' => [
        'Momos' => [
            ['Veggie momo · 8 pcs', true, 220, true],
            ['Paneer momo · 8 pcs', true, 250, true],
            ['Veg steam platter', true, 280,true],
            ['Tandoori momo platter', true, 390],
            ['Tandoori paneer momo', true, null],
        ],
        'Tandoor' => [
            ['Kali mirch paneer tikka', true, null],
            ['Malai paneer tikka', true, null],
            ['Tandoori soya', true, null],
            ['Masala soya chaap', true, 370],
            ['Afghani malai soya chaap', true, 380],
            ['Multani paneer tikka', true, 530],
            ['Masala paneer tikka', true, 530],
            ['Chicken tikka', false, 460],
            ['Chicken malai tikka', false, 480],
            ['Lehsuni fish tikka', false, null],
        ],
        'Rolls' => [
            ['Cigar rolls · 4 pcs', true, 200, true],
            ['Spring rolls', true, 240, true],
            ['Chicken jalapeño roll', false, 280],
        ],
        'Snacks' => [
            ['Honey chilli cauliflower', true, null],
            ['Dahi ke kabab', true, null],
            ['Chicken kurkure', false, null],
        ],
    ],
];