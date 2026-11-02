<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    | Google Places - live Google reviews for the testimonials slider.
    |
    | Add GOOGLE_PLACES_API_KEY to .env to switch the slider from the stored
    | fallback reviews to live ones pulled from the Google Business Profile.
    | GOOGLE_PLACE_ID is optional: without it the service resolves the place
    | once from the business name + address and caches the result.
    |
    | NOTE: the Places API returns at most 5 reviews chosen by Google, not the
    | full review count. Showing every review needs a review-widget provider
    | or the owner-authenticated Google Business Profile API.
    */
    'google_places' => [
        'key' => env('GOOGLE_PLACES_API_KEY'),
        'place_id' => env('GOOGLE_PLACE_ID'),
        'cache_hours' => (int) env('GOOGLE_PLACES_CACHE_HOURS', 12),
    ],

];
