<?php
/**
 * PENDULUM360 - Podcast Seeder
 * Creates sample podcast episodes
 */

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../app/Models/Podcast.php';

use App\Models\Podcast;

$podcastModel = new Podcast();

$samplePodcasts = [
    [
        'title' => 'The PENDULUM360 Morning Brief - June 2026',
        'description' => 'Your daily dose of Nigerian and international news, business updates, and political analysis. Hosted by our senior editors.',
        'audio_url' => 'https://example.com/podcasts/morning-brief-001.mp3',
        'duration' => 1800,
        'category' => 'News',
        'host' => 'Chinedu Okonkwo',
        'is_featured' => 1
    ],
    [
        'title' => 'Tech Talk Nigeria: AI Revolution in Lagos',
        'description' => 'Exploring how artificial intelligence is transforming businesses across Lagos and Nigeria. Special guest: Dr. Adaobi Nwosu, AI researcher at UNILAG.',
        'audio_url' => 'https://example.com/podcasts/tech-talk-045.mp3',
        'duration' => 2400,
        'category' => 'Technology',
        'host' => 'Tunde Bakare',
        'guests' => 'Dr. Adaobi Nwosu',
        'is_featured' => 1
    ],
    [
        'title' => 'Politics Uncovered: 2027 Election Preview',
        'description' => 'Deep dive into the upcoming 2027 general elections. Analyzing party strategies, candidate profiles, and voter sentiment across all geopolitical zones.',
        'audio_url' => 'https://example.com/podcasts/politics-uncovered-023.mp3',
        'duration' => 3600,
        'category' => 'Politics',
        'host' => 'Amina Ibrahim',
        'is_featured' => 0
    ],
    [
        'title' => 'Entertainment Weekly: Nollywood Box Office',
        'description' => 'Reviewing the biggest Nollywood hits of the month, upcoming releases, and interviews with top actors and directors.',
        'audio_url' => 'https://example.com/podcasts/ent-weekly-089.mp3',
        'duration' => 2700,
        'category' => 'Entertainment',
        'host' => 'Chioma Eze',
        'is_featured' => 0
    ],
    [
        'title' => 'Business Insights: Dangote Refinery Impact',
        'description' => 'Analyzing the economic impact of the Dangote Refinery on Nigeria energy sector, fuel prices, and forex savings.',
        'audio_url' => 'https://example.com/podcasts/business-insights-067.mp3',
        'duration' => 2100,
        'category' => 'Business',
        'host' => 'Emeka Nnamdi',
        'is_featured' => 1
    ]
];

foreach ($samplePodcasts as $podcast) {
    $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $podcast['title']));
    $slug = trim($slug, '-');

    $podcastModel->createPodcast([
        'title' => $podcast['title'],
        'slug' => $slug,
        'description' => $podcast['description'],
        'audio_url' => $podcast['audio_url'],
        'duration' => $podcast['duration'],
        'category' => $podcast['category'],
        'host' => $podcast['host'],
        'guests' => $podcast['guests'] ?? null,
        'is_featured' => $podcast['is_featured'],
        'status' => 'published'
    ]);
}

echo "Sample podcasts created successfully!\n";
echo "Total podcasts: " . count($samplePodcasts) . "\n";