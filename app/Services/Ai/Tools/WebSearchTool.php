<?php

namespace App\Services\Ai\Tools;

use App\Models\User;
use App\Services\WebSearchService;
use Illuminate\Support\Facades\Log;

class WebSearchTool implements ToolInterface
{
    protected WebSearchService $searchService;

    public function __construct(?WebSearchService $searchService = null)
    {
        $this->searchService = $searchService ?? app(WebSearchService::class);
    }

    public function name(): string
    {
        return 'web_search';
    }

    public function definition(): array
    {
        return [
            'name' => 'web_search',
            'description' => 'Search the live web for current events, facts, recent news, technical guides, documentation, or public knowledge via DuckDuckGo.',
            'parameters' => [
                'type' => 'OBJECT',
                'properties' => [
                    'query' => [
                        'type' => 'STRING',
                        'description' => 'The search query or keywords to look up on the web.',
                    ],
                ],
                'required' => ['query'],
            ],
        ];
    }

    public function execute(array $args, User $user): array
    {
        $query = trim((string) ($args['query'] ?? ''));

        if ($query === '') {
            return [
                'status' => 'error',
                'message' => 'Query cannot be empty.',
                'results' => [],
            ];
        }

        Log::info("WebSearchTool executing query: \"{$query}\" for user {$user->id}");

        $results = $this->searchService->search($query, 5);

        if (empty($results)) {
            return [
                'status' => 'not_found',
                'query' => $query,
                'count' => 0,
                'message' => "No web results found for \"{$query}\".",
                'results' => [],
            ];
        }

        return [
            'status' => 'success',
            'query' => $query,
            'count' => count($results),
            'results' => $results,
        ];
    }
}
