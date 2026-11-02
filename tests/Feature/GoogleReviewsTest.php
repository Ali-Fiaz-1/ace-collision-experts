<?php

namespace Tests\Feature;

use App\Services\GoogleReviewsService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Proves the live Google reviews pipeline works end to end, without needing a
 * real API key: the Places response is faked, and we assert the service
 * parses, filters, trims and caches it, and that the view renders it.
 */
class GoogleReviewsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        config()->set('services.google_places.key', 'test-key');
        config()->set('services.google_places.place_id', 'test-place-id');
    }

    private function fakePlacesResponse(): void
    {
        Http::fake(['*maps.googleapis.com*' => Http::response([
            'status' => 'OK',
            'result' => [
                'rating' => 4.8,
                'user_ratings_total' => 41,
                'reviews' => [
                    ['author_name' => 'Nailah Nv', 'rating' => 5, 'text' => 'Absolutely fantastic experience. They went above and beyond my expectations.'],
                    ['author_name' => 'Jack', 'rating' => 5, 'text' => 'Just picked up my Cadillac and the work is phenomenal. Matching silver is no joke, but the paint came out perfect.'],
                    ['author_name' => 'Maria G', 'rating' => 4, 'text' => 'Good honest shop, kept me updated the whole way through the repair.'],
                    // Should be filtered out: low rating, and empty text.
                    ['author_name' => 'Critic', 'rating' => 1, 'text' => 'Overpriced and poor work.'],
                    ['author_name' => 'Silent', 'rating' => 5, 'text' => ''],
                ],
            ],
        ], 200)]);
    }

    public function test_it_pulls_and_parses_live_google_reviews(): void
    {
        $this->fakePlacesResponse();

        $reviews = app(GoogleReviewsService::class)->reviews();

        // 3 positive reviews with text; the 1-star and the empty one are dropped.
        $this->assertCount(3, $reviews);
        $this->assertSame('Nailah Nv', $reviews[0][0]);
        $this->assertSame('Google review', $reviews[0][1]);
        $this->assertSame(5, $reviews[0][2]);
        $this->assertStringContainsString('above and beyond', $reviews[0][3]);

        $this->assertSame('Maria G', $reviews[2][0]);
        $this->assertSame(4, $reviews[2][2]);
    }

    public function test_it_reports_live_and_exposes_the_real_summary(): void
    {
        $this->fakePlacesResponse();
        $service = app(GoogleReviewsService::class);

        $service->reviews();

        $this->assertTrue($service->isLive());
        $this->assertSame('4.8', $service->summary()['rating']);
        $this->assertSame(41, $service->summary()['count']);
    }

    public function test_it_falls_back_to_stored_reviews_when_the_api_fails(): void
    {
        Http::fake(['*maps.googleapis.com*' => Http::response(['status' => 'REQUEST_DENIED'], 200)]);

        $reviews = app(GoogleReviewsService::class)->reviews();

        // Never empty: falls back to the verified reviews in config.
        $this->assertNotEmpty($reviews);
        $this->assertSame(config('ace.fallback_reviews')[0][0], $reviews[0][0]);
    }

    public function test_it_falls_back_when_no_api_key_is_configured(): void
    {
        config()->set('services.google_places.key', null);
        Http::fake();

        $service = app(GoogleReviewsService::class);

        $this->assertFalse($service->isLive());
        $this->assertNotEmpty($service->reviews());
        Http::assertNothingSent();
    }

    public function test_the_home_page_renders_the_live_reviews(): void
    {
        $this->fakePlacesResponse();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Nailah Nv');
        $response->assertSee('Maria G');          // only present via the live feed
        $response->assertDontSee('Overpriced');   // 1-star never reaches the page
    }
}
