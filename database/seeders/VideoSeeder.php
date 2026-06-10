<?php
/**
 * PENDULUM360 - Video Seeder
 * Creates sample video content
 */

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../app/Models/Video.php';

use App\Models\Video;

$videoModel = new Video();

$sampleVideos = [
    [
        'title' => 'Breaking: Presidential Address on National Security',
        'description' => 'Live coverage of the President address on new national security measures and counter-terrorism strategies.',
        'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
        'video_type' => 'youtube',
        'duration' => 1800,
        'category' => 'News',
        'is_featured' => 1,
        'is_live' => 0
    ],
    [
        'title' => 'Super Eagles Training Session Ahead of AFCON',
        'description' => 'Exclusive behind-the-scenes footage of the Nigerian national team training for the Africa Cup of Nations.',
        'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
        'video_type' => 'youtube',
        'duration' => 900,
        'category' => 'Sports',
        'is_featured' => 1,
        'is_live' => 0
    ],
    [
        'title' => 'Tech Review: New Nigerian Smartphone Brand',
        'description' => 'In-depth review of the latest smartphone manufactured in Nigeria. Testing camera, battery life, and performance.',
        'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
        'video_type' => 'youtube',
        'duration' => 1200,
        'category' => 'Technology',
        'is_featured' => 0,
        'is_live' => 0
    ],
    [
        'title' => 'LIVE: Lagos State Governorship Debate 2027',
        'description' => 'Live broadcast of the Lagos State governorship debate featuring all major candidates.',
        'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
        'video_type' => 'youtube',
        'duration' => 5400,
        'category' => 'Politics',
        'is_featured' => 1,
        'is_live' => 1
    ],
    [
        'title' => 'Cooking with Chef Fregz: Nigerian Fusion Cuisine',
        'description' => 'Celebrity chef Gbubemi Fregene shows how to create modern Nigerian fusion dishes perfect for dinner parties.',
        'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
        'video_type' => 'youtube',
        'duration' => 1500,
        'category' => 'Lifestyle',
        'is_featured' => 0,
        'is_live' => 0
    ]
];

foreach ($sampleVideos as $video) {
    $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $video['title']));
    $slug = trim($slug, '-');

    $videoModel->createVideo([
        'title' => $video['title'],
        'slug' => $slug,
        'description' => $video['description'],
        'video_url' => $video['video_url'],
        'video_type' => $video['video_type'],
        'duration' => $video['duration'],
        'category' => $video['category'],
        'is_featured' => $video['is_featured'],
        'is_live' => $video['is_live'],
        'status' => 'published'
    ]);
}

echo "Sample videos created successfully!\n";
echo "Total videos: " . count($sampleVideos) . "\n";