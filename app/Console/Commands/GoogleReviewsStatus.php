<?php

namespace App\Console\Commands;

use App\Services\GoogleReviewsService;
use Illuminate\Console\Command;

/**
 * Check whether the testimonials slider is showing live Google reviews,
 * and refresh the cache on demand.
 *
 *   php artisan reviews:google            # show current status
 *   php artisan reviews:google --refresh  # clear the cache and re-fetch
 */
class GoogleReviewsStatus extends Command
{
    protected $signature = 'reviews:google {--refresh : Clear the cache and pull again}';

    protected $description = 'Show whether live Google reviews are working, and refresh them';

    public function handle(GoogleReviewsService $reviews): int
    {
        if ($this->option('refresh')) {
            $reviews->forget();
            $this->line('Cache cleared.');
        }

        $keySet = filled(config('services.google_places.key'));

        $this->newLine();
        $this->line('  API key configured : '.($keySet ? '<fg=green>yes</>' : '<fg=red>no</> (add GOOGLE_PLACES_API_KEY to .env)'));

        $list = $reviews->reviews();
        $live = $reviews->isLive();

        $this->line('  Source             : '.($live
            ? '<fg=green>LIVE</> Google Places API'
            : '<fg=yellow>fallback</> (config/ace.php fallback_reviews)'));

        $summary = $reviews->summary();
        $this->line('  Rating / count     : '.($summary['rating'] ?? '?').' stars, '.($summary['count'] ?? '?').' reviews');
        $this->line('  Showing on site    : '.count($list).' review'.(count($list) === 1 ? '' : 's'));
        $this->newLine();

        foreach ($list as $r) {
            $this->line(sprintf('   %s  %-16s %s', str_repeat('*', $r[2]), $r[0], \Illuminate\Support\Str::limit($r[3], 60)));
        }
        $this->newLine();

        if (! $live) {
            $this->comment('  Note: the Places API returns at most 5 reviews. To show all of them,');
            $this->comment('  use a review-widget embed or the owner-authenticated Business Profile API.');
            $this->newLine();
        }

        return self::SUCCESS;
    }
}
