<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Live Google reviews for the testimonials slider.
 *
 * Pulls reviews from the Google Places API for the Ace Collision Experts
 * Business Profile, caches them, and falls back to the reviews stored in
 * config/ace.php if the API is unavailable or no key is configured - so the
 * slider never renders empty.
 *
 * Limitation worth knowing: the Places API returns at most 5 reviews, chosen
 * by Google. It is not possible to pull the full review list through it.
 */
class GoogleReviewsService
{
    private const DETAILS_URL = 'https://maps.googleapis.com/maps/api/place/details/json';
    private const FIND_URL = 'https://maps.googleapis.com/maps/api/place/findplacefromtext/json';

    /**
     * Reviews ready for the view: [name, source label, rating, text].
     *
     * @return array<int, array{0:string,1:string,2:int,3:string}>
     */
    public function reviews(int $limit = 8): array
    {
        $live = $this->cachedLiveReviews();

        if ($live !== []) {
            return array_slice($live, 0, $limit);
        }

        return array_slice($this->fallbackReviews(), 0, $limit);
    }

    /** True when the slider is showing live API data rather than the fallback. */
    public function isLive(): bool
    {
        return $this->cachedLiveReviews() !== [];
    }

    /** Overall rating + count, preferring live data, else the stored figures. */
    public function summary(): array
    {
        $cached = Cache::get($this->cacheKey().':summary');

        if (is_array($cached) && $cached !== []) {
            return $cached;
        }

        $stored = collect(config('ace.business.ratings'))->firstWhere('platform', 'Google') ?: [];

        return [
            'rating' => $stored['score'] ?? null,
            'count' => $stored['count'] ?? null,
        ];
    }

    public function forget(): void
    {
        Cache::forget($this->cacheKey());
        Cache::forget($this->cacheKey().':summary');
        Cache::forget($this->cacheKey().':place');
    }

    /** @return array<int, array{0:string,1:string,2:int,3:string}> */
    private function cachedLiveReviews(): array
    {
        if (! $this->apiKey()) {
            return [];
        }

        $hours = max(1, (int) config('services.google_places.cache_hours', 12));

        return Cache::remember(
            $this->cacheKey(),
            now()->addHours($hours),
            fn () => $this->fetchReviews()
        ) ?: [];
    }

    /** @return array<int, array{0:string,1:string,2:int,3:string}> */
    private function fetchReviews(): array
    {
        $placeId = $this->placeId();

        if (! $placeId) {
            return [];
        }

        try {
            $response = Http::timeout(8)->get(self::DETAILS_URL, [
                'place_id' => $placeId,
                'fields' => 'rating,user_ratings_total,reviews',
                'reviews_sort' => 'newest',
                'key' => $this->apiKey(),
            ]);

            $body = $response->json();

            if (! $response->successful() || ($body['status'] ?? null) !== 'OK') {
                Log::warning('Google Places reviews lookup failed', [
                    'status' => $body['status'] ?? $response->status(),
                    'error' => $body['error_message'] ?? null,
                ]);

                return [];
            }

            $result = $body['result'] ?? [];

            Cache::put($this->cacheKey().':summary', [
                'rating' => isset($result['rating']) ? number_format((float) $result['rating'], 1) : null,
                'count' => $result['user_ratings_total'] ?? null,
            ], now()->addHours(max(1, (int) config('services.google_places.cache_hours', 12))));

            return collect($result['reviews'] ?? [])
                // Only show positive reviews in the marketing slider.
                ->filter(fn ($r) => (int) ($r['rating'] ?? 0) >= 4)
                ->filter(fn ($r) => filled($r['text'] ?? null))
                ->map(fn ($r) => [
                    (string) ($r['author_name'] ?? 'Google user'),
                    'Google review',
                    (int) ($r['rating'] ?? 5),
                    $this->trim((string) $r['text']),
                ])
                ->values()
                ->all();
        } catch (\Throwable $e) {
            Log::warning('Google Places reviews request threw', ['message' => $e->getMessage()]);

            return [];
        }
    }

    /**
     * The Places place_id. Uses the configured one when present, otherwise
     * resolves it once from the business name + address and caches it.
     */
    private function placeId(): ?string
    {
        $configured = config('services.google_places.place_id');

        if (filled($configured)) {
            return $configured;
        }

        return Cache::remember($this->cacheKey().':place', now()->addDays(30), function () {
            $biz = config('ace.business');

            try {
                $response = Http::timeout(8)->get(self::FIND_URL, [
                    'input' => $biz['name'].' '.$biz['address'],
                    'inputtype' => 'textquery',
                    'fields' => 'place_id',
                    'key' => $this->apiKey(),
                ]);

                return $response->json('candidates.0.place_id');
            } catch (\Throwable $e) {
                Log::warning('Google place_id lookup threw', ['message' => $e->getMessage()]);

                return null;
            }
        });
    }

    /** Keep card copy to a readable length; the full review is a click away. */
    private function trim(string $text, int $max = 190): string
    {
        $text = trim(preg_replace('/\s+/', ' ', $text));

        if (mb_strlen($text) <= $max) {
            return $text;
        }

        $cut = mb_substr($text, 0, $max);
        $lastStop = max(mb_strrpos($cut, '. ') ?: 0, mb_strrpos($cut, '! ') ?: 0);

        // Prefer ending on a sentence; otherwise cut on a word and mark it.
        if ($lastStop > $max * 0.5) {
            return mb_substr($cut, 0, $lastStop + 1);
        }

        return rtrim(mb_substr($cut, 0, mb_strrpos($cut, ' ') ?: $max), ' ,;:').'...';
    }

    private function apiKey(): ?string
    {
        return config('services.google_places.key');
    }

    private function cacheKey(): string
    {
        return 'google_reviews';
    }

    /**
     * Verified reviews stored in config, used when the API is not configured
     * or unreachable.
     *
     * @return array<int, array{0:string,1:string,2:int,3:string}>
     */
    private function fallbackReviews(): array
    {
        return config('ace.fallback_reviews', []);
    }
}
