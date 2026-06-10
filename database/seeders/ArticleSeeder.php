<?php
/**
 * PENDULUM360 - Article Seeder
 * Creates sample articles for testing
 */

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../app/Models/Article.php';
require_once __DIR__ . '/../../app/Models/Category.php';

use App\Models\Article;
use App\Models\Category;

$articleModel = new Article();
$categoryModel = new Category();

// Get all categories
$categories = $categoryModel->all();

if (empty($categories)) {
    die("No categories found. Run schema.sql first.\n");
}

$sampleArticles = [
    [
        'title' => 'Nigeria Economy Shows Strong Growth in Q2 2026',
        'content' => 'The Nigerian economy has demonstrated remarkable resilience with a 4.2% GDP growth in the second quarter of 2026. Key sectors driving this growth include agriculture, technology, and manufacturing. Analysts attribute this positive trend to recent government reforms and increased foreign direct investment...',
        'category' => 'Business',
        'is_featured' => 1,
        'is_breaking' => 0,
        'status' => 'published'
    ],
    [
        'title' => 'Super Eagles Qualify for AFCON 2027 Finals',
        'content' => 'Nigeria national football team, the Super Eagles, have secured their spot in the 2027 Africa Cup of Nations finals after a thrilling 2-1 victory over Ghana in the qualifiers. The match, held at the Moshood Abiola National Stadium, saw Victor Osimhen score the winning goal in the 89th minute...',
        'category' => 'Sports',
        'is_featured' => 1,
        'is_breaking' => 1,
        'status' => 'published'
    ],
    [
        'title' => 'New Tech Hub Opens in Lagos, Promises 5000 Jobs',
        'content' => 'A state-of-the-art technology hub was officially opened in Yaba, Lagos yesterday, with projections to create over 5,000 direct and indirect jobs within the first year. The hub, backed by both local and international investors, will focus on fintech, AI development, and software engineering training...',
        'category' => 'Technology',
        'is_featured' => 0,
        'is_breaking' => 0,
        'status' => 'published'
    ],
    [
        'title' => 'Nollywood Producer Wins International Film Award',
        'content' => 'Nigerian film producer Kunle Afolayan has won the Best International Feature Film award at the Berlin International Film Festival for his latest movie "The Guardian of Destiny." This marks the third time a Nigerian filmmaker has received this prestigious honor, further cementing Nollywood position on the global stage...',
        'category' => 'Entertainment',
        'is_featured' => 0,
        'is_breaking' => 0,
        'status' => 'published'
    ],
    [
        'title' => 'Federal Government Announces New Education Reform',
        'content' => 'The Federal Ministry of Education has unveiled a comprehensive reform package aimed at overhauling the country education system. Key highlights include increased funding for STEM programs, digital literacy initiatives, and a new curriculum designed to prepare students for the global job market...',
        'category' => 'Education',
        'is_featured' => 0,
        'is_breaking' => 1,
        'status' => 'published'
    ],
    [
        'title' => 'Lagos Fashion Week 2026: A Celebration of African Design',
        'content' => 'The 2026 Lagos Fashion Week concluded yesterday with a spectacular finale showcasing the best of African fashion design. Over 50 designers from across the continent presented collections that blended traditional African aesthetics with contemporary global trends...',
        'category' => 'Lifestyle',
        'is_featured' => 1,
        'is_breaking' => 0,
        'status' => 'published'
    ],
    [
        'title' => 'Health Ministry Launches Malaria Eradication Campaign',
        'content' => 'The Federal Ministry of Health has launched an ambitious campaign to eradicate malaria in Nigeria by 2030. The program includes distribution of 50 million insecticide-treated bed nets, mass vaccination drives, and community health worker training across all 36 states...',
        'category' => 'Health',
        'is_featured' => 0,
        'is_breaking' => 0,
        'status' => 'published'
    ],
    [
        'title' => '2027 Elections: INEC Announces New Voting Technology',
        'content' => 'The Independent National Electoral Commission (INEC) has announced the deployment of new biometric voting technology for the 2027 general elections. The system, developed in partnership with international tech firms, aims to eliminate electoral fraud and ensure transparent vote counting...',
        'category' => 'Politics',
        'is_featured' => 1,
        'is_breaking' => 1,
        'status' => 'published'
    ]
];

// Get admin user ID
$db = new Database();
$conn = $db->connect();
$stmt = $conn->query("SELECT id FROM users WHERE role = 'super_admin' LIMIT 1");
$admin = $stmt->fetch();
$authorId = $admin['id'] ?? 1;

// Create articles
foreach ($sampleArticles as $article) {
    $category = array_filter($categories, function($c) use ($article) {
        return $c['name'] === $article['category'];
    });
    $category = array_values($category)[0] ?? $categories[0];

    $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $article['title']));
    $slug = trim($slug, '-');

    // Check if slug exists
    $checkStmt = $conn->prepare("SELECT id FROM articles WHERE slug = ?");
    $checkStmt->execute([$slug]);
    if ($checkStmt->fetch()) {
        $slug .= '-' . time();
    }

    $articleModel->createArticle([
        'title' => $article['title'],
        'slug' => $slug,
        'excerpt' => substr(strip_tags($article['content']), 0, 200) . '...',
        'content' => $article['content'],
        'category_id' => $category['id'],
        'author_id' => $authorId,
        'status' => $article['status'],
        'is_featured' => $article['is_featured'],
        'is_breaking' => $article['is_breaking'],
        'reading_time' => max(1, ceil(str_word_count($article['content']) / 200))
    ]);
}

echo "Sample articles created successfully!\n";
echo "Total articles: " . count($sampleArticles) . "\n";