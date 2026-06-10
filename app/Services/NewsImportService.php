<?php
/**
 * PENDULUM360 - News Import Service
 * Aggregates news from Nigeria & World sources
 */

namespace App\Services;

require_once __DIR__ . '/../../config/Config.php';

class NewsImportService
{
    private string $newsDataApiKey;
    private string $gnewsApiKey;

    public function __construct()
    {
        $this->newsDataApiKey = \Config::$NEWS_DATA_API_KEY;
        $this->gnewsApiKey = \Config::$GNEWS_API_KEY;
    }

    public function importNigeriaNews(): array
    {
        $articles = [];
        
        // NewsData.io - Nigeria news
        if (!empty($this->newsDataApiKey)) {
            $url = "https://newsdata.io/api/1/news?apikey={$this->newsDataApiKey}&country=ng&language=en";
            $response = $this->fetch($url);
            if ($response && isset($response['results'])) {
                $articles = array_merge($articles, $this->formatArticles($response['results'], 'nigeria'));
            }
        }

        // GNews - Nigeria
        if (!empty($this->gnewsApiKey)) {
            $url = "https://gnews.io/api/v4/search?q=nigeria&lang=en&country=ng&max=10&apikey={$this->gnewsApiKey}";
            $response = $this->fetch($url);
            if ($response && isset($response['articles'])) {
                $articles = array_merge($articles, $this->formatArticles($response['articles'], 'nigeria'));
            }
        }

        return $articles;
    }

    public function importWorldNews(): array
    {
        $articles = [];

        // GNews - World
        if (!empty($this->gnewsApiKey)) {
            $url = "https://gnews.io/api/v4/top-headlines?lang=en&max=10&apikey={$this->gnewsApiKey}";
            $response = $this->fetch($url);
            if ($response && isset($response['articles'])) {
                $articles = array_merge($articles, $this->formatArticles($response['articles'], 'world'));
            }
        }

        // NewsData.io - World
        if (!empty($this->newsDataApiKey)) {
            $url = "https://newsdata.io/api/1/news?apikey={$this->newsDataApiKey}&language=en";
            $response = $this->fetch($url);
            if ($response && isset($response['results'])) {
                $articles = array_merge($articles, $this->formatArticles($response['results'], 'world'));
            }
        }

        return $articles;
    }

    private function fetch(string $url): ?array
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response) {
            return json_decode($response, true);
        }

        return null;
    }

    private function formatArticles(array $items, string $source): array
    {
        $formatted = [];
        
        foreach ($items as $item) {
            $formatted[] = [
                'title' => $item['title'] ?? '',
                'description' => $item['description'] ?? $item['content'] ?? '',
                'content' => $item['content'] ?? '',
                'image_url' => $item['image_url'] ?? $item['urlToImage'] ?? $item['image'] ?? null,
                'source' => $item['source_id'] ?? $item['source']['name'] ?? 'Unknown',
                'source_url' => $item['link'] ?? $item['url'] ?? '',
                'published_at' => $item['pubDate'] ?? $item['publishedAt'] ?? date('Y-m-d H:i:s'),
                'category' => 'general',
                'imported_from' => $source,
                'is_imported' => true
            ];
        }

        return $formatted;
    }
}