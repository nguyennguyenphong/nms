<?php

namespace App\Modules\Common\Application\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TranslationService
{
    protected ?string $apiKey;

    protected string $model;

    public function __construct()
    {
        // Fallback to env direct value if services config is not set yet
        $this->apiKey = config('services.gemini.key') ?: env('GEMINI_API_KEY');
        $this->model = config('services.gemini.model') ?: 'gemini-1.5-flash';
    }

    /**
     * Translate the news article using Gemini API with caching.
     */
    public function translateArticle($article, string $targetLocale): object
    {
        if ($targetLocale === 'vi' || empty($this->apiKey)) {
            if ($targetLocale !== 'vi') {
                Log::warning('GEMINI_API_KEY is missing. Skipping translation.');
            }

            return $article;
        }

        $cacheKey = "article_translation_{$article->id}_{$targetLocale}";

        if (Cache::has($cacheKey)) {
            $cachedData = Cache::get($cacheKey);
            if (is_array($cachedData)) {
                return $this->hydrateTranslatedArticle($article, $cachedData);
            }
        }

        return $this->performArticleTranslation($article, $cacheKey);
    }

    private function performArticleTranslation(object $article, string $cacheKey): object
    {
        try {
            $translated = clone $article;

            if (! empty($article->title)) {
                $translated->title = $this->translateText($article->title, 'Vietnamese', 'English');
            }

            if (! empty($article->summary)) {
                $translated->summary = $this->translateText($article->summary, 'Vietnamese', 'English');
            }

            if (! empty($article->content)) {
                $translated->content = $this->translateHtml($article->content, 'Vietnamese', 'English');
            }

            Cache::forever($cacheKey, [
                'title' => $translated->title,
                'summary' => $translated->summary,
                'content' => $translated->content,
            ]);

            return $translated;
        } catch (\Throwable $e) {
            Log::error('Gemini translation failed: '.$e->getMessage());

            return $article;
        }
    }

    private function hydrateTranslatedArticle(object $article, array $data): object
    {
        $translated = clone $article;
        $translated->title = $data['title'] ?? $article->title;
        $translated->summary = $data['summary'] ?? $article->summary;
        $translated->content = $data['content'] ?? $article->content;

        return $translated;
    }

    /**
     * Call Gemini API to translate plain text.
     */
    public function translateText(string $text, string $sourceLang, string $targetLang): string
    {
        $prompt = "You are a professional translator. Translate this text from {$sourceLang} to {$targetLang}. Provide ONLY the translated text, do not add any notes, commentary, or extra characters:\n\n{$text}";

        return $this->callGemini($prompt);
    }

    /**
     * Call Gemini API to translate HTML content while preserving tags.
     */
    public function translateHtml(string $html, string $sourceLang, string $targetLang): string
    {
        $prompt = "You are a professional web content translator. Translate this HTML content from {$sourceLang} to {$targetLang}. Crucial: Keep all HTML tags, structure, classes, and attributes exactly the same. Only translate the text inside the elements. Do not wrap the output in markdown code blocks like ```html. Output ONLY the translated HTML content:\n\n{$html}";

        return $this->callGemini($prompt);
    }

    /**
     * Perform HTTP request to Google Gemini API.
     */
    protected function callGemini(string $prompt): string
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$this->apiKey}";

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($url, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
        ]);

        if ($response->failed()) {
            throw new \Exception('Gemini API error: HTTP '.$response->status().' - '.$response->body());
        }

        $data = $response->json();
        $responseText = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;

        if (is_null($responseText)) {
            throw new \Exception('Gemini returned empty response: '.json_encode($data));
        }

        return trim($responseText);
    }
}
