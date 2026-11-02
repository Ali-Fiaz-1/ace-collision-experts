<?php

namespace App\Http\Controllers;

/**
 * Every public page of the Ace Collision Experts site.
 *
 * All content comes from config/ace.php so the 7 service pages and the 10
 * service-area pages each render from one view rather than 17 templates.
 */
class PageController extends Controller
{
    public function home()
    {
        return view('site.home', [
            'services' => config('ace.services'),
            'areas' => config('ace.areas'),
            'faqs' => array_slice(config('ace.faqs'), 0, 5),
        ]);
    }

    public function servicesIndex()
    {
        return view('site.services.index', [
            'services' => config('ace.services'),
        ]);
    }

    public function service(string $service)
    {
        $services = config('ace.services');
        abort_unless(isset($services[$service]), 404);

        return view('site.services.show', [
            'slug' => $service,
            'service' => $services[$service],
            'services' => $services,
            'areas' => config('ace.areas'),
        ]);
    }

    public function serviceAreas()
    {
        return view('site.service-areas', [
            'areas' => config('ace.areas'),
            'services' => config('ace.services'),
        ]);
    }

    public function area(string $area)
    {
        $areas = config('ace.areas');
        abort_unless(isset($areas[$area]), 404);

        $services = config('ace.services');
        $meta = $areas[$area];

        return view('site.area', [
            'slug' => $area,
            'area' => $meta,
            'focus' => $services[$meta['focus']],
            'focusSlug' => $meta['focus'],
            'services' => $services,
            'areas' => $areas,
        ]);
    }

    public function about()
    {
        return view('site.about', [
            'services' => config('ace.services'),
            'areas' => config('ace.areas'),
        ]);
    }

    public function contact()
    {
        return view('site.contact');
    }

    public function blogIndex()
    {
        return view('site.blog.index', [
            'posts' => config('ace.blog.posts'),
        ]);
    }

    public function blogShow(string $post)
    {
        $posts = config('ace.blog.posts');
        abort_unless(isset($posts[$post]), 404);

        return view('site.blog.show', [
            'slug' => $post,
            'post' => $posts[$post],
            'posts' => $posts,
        ]);
    }

    public function faqs()
    {
        return view('site.faqs', [
            'faqs' => config('ace.faqs'),
            'services' => config('ace.services'),
        ]);
    }
}
