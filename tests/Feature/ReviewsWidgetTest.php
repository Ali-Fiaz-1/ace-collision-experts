<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * The reviews section swaps between the provider widget (all Google reviews)
 * and the built-in slider, depending on config('ace.reviews_widget').
 */
class ReviewsWidgetTest extends TestCase
{
    public function test_it_renders_the_provider_widget_when_one_is_configured(): void
    {
        config()->set('ace.reviews_widget', '<div id="featurable-widget-test"></div>');

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('featurable-widget-test', false);
        $response->assertSee('reviews-widget', false);
        // Built-in slider steps aside so the two never render together.
        $response->assertDontSee('tst-track', false);
    }

    public function test_it_falls_back_to_the_builtin_slider_when_no_widget_is_set(): void
    {
        config()->set('ace.reviews_widget', '');

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('tst-track', false);
        $response->assertDontSee('reviews-widget', false);
    }
}
