<?php
/**
 * PENDULUM360 - Advert Seeder
 * Creates sample advertisements
 */

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../app/Models/Advert.php';

use App\Models\Advert;

$advertModel = new Advert();

$sampleAdverts = [
    [
        'title' => 'PENDULUM360 Premium Subscription',
        'type' => 'banner',
        'position' => 'header',
        'link_url' => 'https://pendulum360.com/subscribe',
        'content' => 'Get unlimited access to premium content, ad-free reading, and exclusive newsletters.',
        'advertiser_name' => 'PENDULUM360 Media',
        'start_date' => '2026-01-01',
        'end_date' => '2026-12-31',
        'priority' => 10
    ],
    [
        'title' => 'GTBank Business Account',
        'type' => 'sidebar',
        'position' => 'sidebar',
        'link_url' => 'https://gtbank.com/business',
        'content' => 'Open a business account today and get free POS terminal and online banking setup.',
        'advertiser_name' => 'Guaranty Trust Bank',
        'start_date' => '2026-05-01',
        'end_date' => '2026-08-31',
        'priority' => 5
    ],
    [
        'title' => 'Tech Summit Lagos 2026',
        'type' => 'native',
        'position' => 'inline',
        'link_url' => 'https://techsummitlagos.com',
        'content' => 'Join 5000+ tech professionals at the biggest technology conference in West Africa. Early bird tickets available.',
        'advertiser_name' => 'Tech Summit Nigeria',
        'start_date' => '2026-03-01',
        'end_date' => '2026-11-30',
        'priority' => 8
    ],
    [
        'title' => 'Jumia Black Friday Deals',
        'type' => 'popup',
        'position' => 'footer',
        'link_url' => 'https://jumia.com.ng/black-friday',
        'content' => 'Up to 70% off on electronics, fashion, and home appliances. Limited time offer!',
        'advertiser_name' => 'Jumia Nigeria',
        'start_date' => '2026-11-01',
        'end_date' => '2026-11-30',
        'priority' => 7
    ]
];

foreach ($sampleAdverts as $advert) {
    $advertModel->createAdvert($advert);
}

echo "Sample adverts created successfully!\n";
echo "Total adverts: " . count($sampleAdverts) . "\n";