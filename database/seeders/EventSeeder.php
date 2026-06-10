<?php
/**
 * PENDULUM360 - Event Seeder
 * Creates sample events
 */

require_once __DIR__ . '/../../config/Database.php';

$db = new Database();
$conn = $db->connect();

$sampleEvents = [
    [
        'title' => 'Nigeria Tech Summit 2026',
        'slug' => 'nigeria-tech-summit-2026',
        'description' => 'The biggest technology conference in West Africa featuring keynote speeches, workshops, and networking sessions with global tech leaders.',
        'event_type' => 'conference',
        'venue' => 'Eko Convention Centre',
        'address' => 'Victoria Island, Lagos',
        'start_date' => '2026-09-15 09:00:00',
        'end_date' => '2026-09-17 18:00:00',
        'registration_url' => 'https://nigeriatechsummit.com/register',
        'ticket_price' => 25000.00,
        'capacity' => 5000,
        'is_featured' => 1
    ],
    [
        'title' => 'Lagos Fashion Week 2026',
        'slug' => 'lagos-fashion-week-2026',
        'description' => 'Annual showcase of African fashion featuring top designers, runway shows, and fashion business forums.',
        'event_type' => 'entertainment',
        'venue' => 'Federal Palace Hotel',
        'address' => 'Victoria Island, Lagos',
        'start_date' => '2026-10-20 10:00:00',
        'end_date' => '2026-10-24 22:00:00',
        'registration_url' => 'https://lagosfashionweek.com',
        'ticket_price' => 15000.00,
        'capacity' => 3000,
        'is_featured' => 1
    ],
    [
        'title' => 'Presidential Debate 2027',
        'slug' => 'presidential-debate-2027',
        'description' => 'Live presidential debate featuring all major candidates for the 2027 general elections.',
        'event_type' => 'politics',
        'venue' => 'International Conference Centre Abuja',
        'address' => 'Central Business District, Abuja',
        'start_date' => '2027-01-15 19:00:00',
        'end_date' => '2027-01-15 22:00:00',
        'registration_url' => 'https://inecnigeria.org/debate',
        'ticket_price' => 0.00,
        'capacity' => 2000,
        'is_featured' => 1
    ],
    [
        'title' => 'Nigeria Business Forum',
        'slug' => 'nigeria-business-forum-2026',
        'description' => 'Annual gathering of business leaders, investors, and policymakers to discuss economic growth strategies.',
        'event_type' => 'business',
        'venue' => 'Transcorp Hilton Abuja',
        'address' => 'Maitama, Abuja',
        'start_date' => '2026-08-10 08:00:00',
        'end_date' => '2026-08-12 17:00:00',
        'registration_url' => 'https://nigeriabusinessforum.org',
        'ticket_price' => 50000.00,
        'capacity' => 1500,
        'is_featured' => 0
    ],
    [
        'title' => 'Afrobeats Music Festival',
        'slug' => 'afrobeats-music-festival-2026',
        'description' => 'The biggest Afrobeats music festival featuring Wizkid, Burna Boy, Davido, and 50+ artists across 3 days.',
        'event_type' => 'entertainment',
        'venue' => 'Tafawa Balewa Square',
        'address' => 'Lagos Island, Lagos',
        'start_date' => '2026-12-20 16:00:00',
        'end_date' => '2026-12-22 23:59:00',
        'registration_url' => 'https://afrobeatsfestival.ng',
        'ticket_price' => 35000.00,
        'capacity' => 20000,
        'is_featured' => 1
    ]
];

$stmt = $conn->prepare("
    INSERT INTO events (title, slug, description, event_type, venue, address, 
                        start_date, end_date, registration_url, ticket_price, 
                        capacity, is_featured, status, created_at) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'upcoming', NOW())
");

foreach ($sampleEvents as $event) {
    $stmt->execute([
        $event['title'],
        $event['slug'],
        $event['description'],
        $event['event_type'],
        $event['venue'],
        $event['address'],
        $event['start_date'],
        $event['end_date'],
        $event['registration_url'],
        $event['ticket_price'],
        $event['capacity'],
        $event['is_featured']
    ]);
}

echo "Sample events created successfully!\n";
echo "Total events: " . count($sampleEvents) . "\n";