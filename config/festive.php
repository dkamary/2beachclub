<?php

/*
|--------------------------------------------------------------------------
| Festive landing pages
|--------------------------------------------------------------------------
|
| Page URLs are evergreen (no year). Each season, update here: `date`, `url`
| (Eat App), times, prices and highlights. `start`, `end` (24h, Mauritius
| time) and `offers` (Rs) feed the JSON-LD: keep them in line with `time` and
| `prices`. Menus are PDF routes whose files
| are set in config/2beachclub.php. SEO texts are in config/meta.php.
|
| `color` is the accent of the matching ad, used on the date only.
|
| The brunches are shared: the brunch page groups those of the Christmas and
| New Year pages, so they are set once below.
|
*/

$img = 'v2/img/festive/2beach-club-';

$brunch = [
    'color' => '#2f6b52',
    'time' => '11 am – 4 pm',
    'prices' => ['Rs 3,300 per adult', 'Rs 1,500 per child'],
    'start' => '11:00',
    'end' => '16:00',
    'offers' => ['Adult' => 3300, 'Child' => 1500],
    'menu' => 'menu_festive_brunch',
    'image' => $img . 'festive-brunch.webp',
    'image_wide' => $img . 'festive-brunch-wide.webp',
    'alt' => 'Fresh oysters on ice overlooking a turquoise lagoon',
];

$christmasBrunch = array_merge($brunch, [
    'key' => 'christmas_day_brunch',
    'date' => '2026-12-25',
    'name' => 'Christmas Day Brunch',
    'day' => 'Christmas Day',
    'url' => 'https://eatapp.co/reserve/2beachclub?date=2026-12-25&event=A+Very+Coastal+Christmas+%E2%9C%A8&event_id=d18208a7-25b9-4886-a7ea-dc49bc1c74a2',
    'text' => 'A leisurely seaside brunch with fresh seafood, seasonal favourites and sweet indulgences.',
    'highlights' => ['Fresh oysters', 'Omelettes made to order', 'Grilled jumbo prawns', 'Christmas yule log, 25 December only'],
]);

$newYearBrunch = array_merge($brunch, [
    'key' => 'new_years_day_brunch',
    'date' => '2027-01-01',
    'name' => 'New Year’s Day Brunch',
    'day' => 'New Year’s Day',
    'url' => 'https://eatapp.co/reserve/2beachclub?date=2027-01-01&event=The+first+brunch+of+the+year%2C+overlooking+the+lagoon.&event_id=e93edfc4-e690-42b1-ac33-41b076b5b726',
    'text' => 'Ease into the new year with a leisurely brunch and your favourite people.',
    'highlights' => ['Fresh oysters', 'Omelettes made to order', 'Pool and beach access', 'DJ from 12.30 pm'],
]);

return [
    'christmas' => [
        'route' => 'christmas_dinner_brunch',
        'h1' => 'Christmas Dinner & Brunch by the Sea',
        'intro' => 'Christmas Eve under the candles, Christmas Day by the lagoon. Choose your table at 2Beach Club, Pereybere.',
        'hero' => $img . 'christmas-eve-beach-hero.webp',
        'hero_mobile' => $img . 'christmas-eve-beach-hero-mobile.webp',
        'hero_position' => '60%', // vertical framing on large screens
        'other' => ['question' => 'Staying for New Year?', 'links' => ['new_year_dinner_brunch' => 'New Year’s dinner and brunch']],
        'events' => [
            [
                'key' => 'christmas_eve_dinner',
                'date' => '2026-12-24',
                'name' => 'Christmas Eve Dinner',
                'url' => 'https://eatapp.co/reserve/2beachclub?date=2026-12-24&event=Christmas+Eve+Magic+at+2Beach+Club&event_id=b519e916-5e05-4c44-897d-af7ef383a82c',
                'color' => '#7a1f33',
                'time' => '6 pm cocktail · 7 pm buffet',
                'prices' => ['Rs 6,100 per person'],
                'start' => '18:00',
                'offers' => ['Per person' => 6100],
                'menu' => 'menu_christmas_buffet',
                'image' => $img . 'christmas-eve-dinner.webp',
                'image_wide' => $img . 'christmas-eve-dinner-wide.webp',
                'alt' => 'Candlelit table on the beach at sunset',
                'text' => 'An evening of festive flavours, exceptional seafood and timeless Christmas favourites, shared by the sea.',
                'highlights' => ['Oysters and sea urchins', 'Live station: locally spiced crab', 'Roast turkey with cranberry sauce', 'Traditional Christmas yule log'],
            ],
            $christmasBrunch,
        ],
    ],

    'new-year' => [
        'route' => 'new_year_dinner_brunch',
        'h1' => 'New Year’s Dinner & Brunch by the Sea',
        'intro' => 'See the year out with dinner and dancing, then start the new one with brunch overlooking the lagoon.',
        'hero' => $img . 'new-years-eve-beach-hero.webp',
        'hero_mobile' => $img . 'new-years-eve-beach-hero-mobile.webp',
        'hero_position' => '22%', // keeps the fireworks below the logo
        'other' => ['question' => 'Joining us for Christmas too?', 'links' => ['christmas_dinner_brunch' => 'Christmas dinner and brunch']],
        'events' => [
            [
                'key' => 'new_years_eve_dinner',
                'date' => '2026-12-31',
                'name' => 'New Year’s Eve Dinner',
                'url' => 'https://eatapp.co/reserve/2beachclub?date=2026-12-31&event=New+Year%E2%80%99s+Eve+Dinner+at+2Beach+Club&event_id=0e55bb92-95e7-49cc-8bde-00238eff8c6c',
                'color' => '#1c2f5c',
                'time' => '6.30 pm cocktail · 7.30 pm buffet',
                'prices' => ['Rs 7,000 per person'],
                'start' => '18:30',
                'offers' => ['Per person' => 7000],
                'menu' => 'menu_new_years_eve_gala',
                'image' => $img . 'new-years-eve-dinner.webp',
                'image_wide' => $img . 'new-years-eve-dinner-wide.webp',
                'alt' => 'Two glasses of sparkling wine and fireworks over the sea',
                'text' => 'Welcome the New Year with refined flavours, festive moments and good company by the sea.',
                'highlights' => ['Lobster bisque', 'Live station: Creole-style giant prawns', 'Fresh oysters and sea urchins', 'DJ from 10 pm'],
            ],
            $newYearBrunch,
        ],
    ],

    // Both brunches on one page: one details block, split by day.
    'brunch' => [
        'route' => 'festive_brunch',
        'h1' => 'Christmas & New Year’s Brunch by the Sea',
        'intro' => 'Two festive brunches by the sea: Christmas Day and New Year’s Day. Fresh seafood and seasonal favourites at 2Beach Club, Pereybere.',
        'hero' => 'v2/img/restaurant/2beach-club-restaurant-sea-view.webp',
        'hero_mobile' => 'v2/img/restaurant/2beach-club-restaurant-sea-view.webp',
        'hero_position' => '35%',
        'other' => ['question' => 'Looking for a festive dinner?', 'links' => [
            'christmas_dinner_brunch' => 'Christmas Eve dinner',
            'new_year_dinner_brunch' => 'New Year’s Eve dinner',
        ]],
        'details' => [
            'name' => 'The Festive Brunch',
            'text' => 'A leisurely seaside brunch with fresh seafood, seasonal favourites and sweet indulgences, to celebrate Christmas or ease into the new year with your favourite people.',
            'menu' => $brunch['menu'],
            'image' => $brunch['image'],
            'image_wide' => $brunch['image_wide'],
            'alt' => $brunch['alt'],
        ],
        'events' => [$christmasBrunch, $newYearBrunch],
    ],

    // Home page section: one card per offer, so the cards leave out the
    // brunches of the Christmas and New Year pages.
    'home' => [
        'image' => $img . 'festive-season.webp',
        'image_mini' => $img . 'festive-season-1.webp',
        'alt' => 'Beach tables dressed for the festive season at 2Beach Club',
        'cards' => [
            ['route' => 'christmas_dinner_brunch', 'title' => 'Christmas', 'line' => '24 Dec dinner', 'image' => $img . 'christmas-eve-beach-hero.webp', 'position' => '78% 60%'],
            ['route' => 'new_year_dinner_brunch', 'title' => 'End of Year Dinner', 'line' => '31 Dec dinner', 'image' => $img . 'new-years-eve-beach-hero.webp', 'position' => '57% 30%'],
            ['route' => 'festive_brunch', 'title' => 'Festive Brunch', 'line' => '25 Dec · 1 Jan, 11 am – 4 pm', 'image' => $brunch['image'], 'position' => '50% 50%'],
        ],
    ],
];
