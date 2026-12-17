<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebSearchService
{
    /**
     * Search DuckDuckGo HTML endpoint and return structured results with graceful fallback.
     *
     * @param string $query
     * @param int $maxResults
     * @return array<int, array{title: string, url: string, snippet: string}>
     */
    public function search(string $query, int $maxResults = 5): array
    {
        $query = trim($query);
        if ($query === '') {
            return [];
        }

        // 1. Attempt primary fast HTML scraper
        $results = $this->scrapeHtml($query, $maxResults);
        if (! empty($results)) {
            return $results;
        }

        // 2. Fallback to DuckDuckGo Instant Answer JSON API if HTML scraper throttles or times out
        return $this->fallbackApiSearch($query, $maxResults);
    }

    /**
     * Scrape clean DuckDuckGo HTML endpoint.
     */
    protected function scrapeHtml(string $query, int $maxResults): array
    {
        try {
            $response = Http::asForm()
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:128.0) Gecko/20100101 Firefox/128.0',
                    'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                    'Accept-Language' => 'en-US,en;q=0.5',
                    'Referer' => 'https://html.duckduckgo.com/',
                ])
                ->timeout(5)
                ->post('https://html.duckduckgo.com/html/', [
                    'q' => $query,
                ]);

            if (! $response->successful()) {
                return [];
            }

            $html = $response->body();
            if (empty($html)) {
                return [];
            }

            $dom = new DOMDocument();
            @$dom->loadHTML($html);
            $xpath = new DOMXPath($dom);

            $results = [];
            $nodes = $xpath->query("//div[contains(@class, 'web-result')]");

            foreach ($nodes as $node) {
                if (count($results) >= $maxResults) {
                    break;
                }

                $titleEl = $xpath->query(".//a[contains(@class, 'result__a')]", $node)->item(0);
                $snippetEl = $xpath->query(".//a[contains(@class, 'result__snippet')]", $node)->item(0);

                if (! $titleEl) {
                    continue;
                }

                $rawHref = $titleEl->getAttribute('href');
                parse_str(parse_url($rawHref, PHP_URL_QUERY) ?? '', $queryParams);
                $cleanUrl = $queryParams['uddg'] ?? $rawHref;

                $title = trim($titleEl->textContent);
                $snippet = trim($snippetEl ? $snippetEl->textContent : '');

                if ($title === '') {
                    continue;
                }

                $results[] = [
                    'title' => $title,
                    'url' => $cleanUrl,
                    'snippet' => $snippet,
                ];
            }

            return $results;
        } catch (\Throwable $e) {
            Log::warning('DuckDuckGo HTML search attempt failed, trying fallback: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Fallback to DuckDuckGo Instant Answer JSON API.
     */
    protected function fallbackApiSearch(string $query, int $maxResults): array
    {
        try {
            $response = Http::timeout(4)
                ->get('https://api.duckduckgo.com/', [
                    'q' => $query,
                    'format' => 'json',
                    'no_redirect' => 1,
                    'no_html' => 1,
                ]);

            if (! $response->successful()) {
                return [];
            }

            $data = $response->json();
            $results = [];

            // Primary abstract if available
            if (! empty($data['AbstractText']) && ! empty($data['AbstractURL'])) {
                $results[] = [
                    'title' => $data['Heading'] ?? $query,
                    'url' => $data['AbstractURL'],
                    'snippet' => $data['AbstractText'],
                ];
            }

            // Related topics
            if (! empty($data['RelatedTopics']) && is_array($data['RelatedTopics'])) {
                foreach ($data['RelatedTopics'] as $topic) {
                    if (count($results) >= $maxResults) {
                        break;
                    }

                    if (! empty($topic['Text']) && ! empty($topic['FirstURL'])) {
                        $results[] = [
                            'title' => explode(' - ', $topic['Text'])[0] ?? $topic['Text'],
                            'url' => $topic['FirstURL'],
                            'snippet' => $topic['Text'],
                        ];
                    }
                }
            }

            return $results;
        } catch (\Throwable $e) {
            Log::error('DuckDuckGo fallback API failed: ' . $e->getMessage());
            return [];
        }
    }
}
