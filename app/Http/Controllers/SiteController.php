<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\FocusArea;
use App\Models\Helpline;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Programme;
use App\Models\Service;
use App\Models\Slide;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SiteController extends Controller
{
    private const SECTIONS = [
        'our-work' => [FocusArea::class, 'Our Work', 'header-work', 'The areas where we focus our energy to promote mental wellness and social wellbeing.'],
        'programmes' => [Programme::class, 'Programmes', 'header-programmes', 'Current and planned activities, updated as programmes become active.'],
        'services' => [Service::class, 'Services', 'header-services', 'What you can register for and ask us about.'],
        'products' => [Product::class, 'Products', 'header-default', 'Resources and items offered by Chiyanjano.'],
    ];

    public function home()
    {
        return view('site.home', [
            'slides' => Slide::published()->ordered()->get(),
            'focus' => FocusArea::published()->ordered()->get(),
            'services' => Service::published()->where('is_featured', true)->ordered()->take(6)->get(),
            'programmes' => Programme::published()->ordered()->take(3)->get(),
            'products' => Product::published()->ordered()->take(3)->get(),
            'faqs' => Faq::published()->where('is_featured', true)->ordered()->take(6)->get(),
            'posts' => Post::live()->take(3)->get(),
        ]);
    }

    public function about(?string $section = null)
    {
        $sections = [
            'our-story' => ['Our Story', 'How Chiyanjano started and where we are today.'],
            'vision-and-mission' => ['Vision, Mission and Goals', 'What we are working towards and how we intend to get there.'],
            'values' => ['Our Values', 'The values that guide our ways of working.'],
            'who-we-work-with' => ['Who We Work With', 'The people and organisations we seek to work alongside.'],
            'team' => ['Our Team', 'The people building Chiyanjano.'],
        ];
        abort_if($section && ! isset($sections[$section]), 404);

        return view('site.about', [
            'section' => $section,
            'title' => $section ? $sections[$section][0] : 'About Us',
            'intro' => $section ? $sections[$section][1] : 'A growing, community focused organisation in Malawi.',
            'team' => TeamMember::published()->ordered()->get(),
            'faqs' => Faq::published()->where('category', 'About us')->ordered()->get(),
        ]);
    }

    public function listing(string $section)
    {
        [$model, $title, $header, $intro] = self::SECTIONS[$section];

        return view('site.listing', compact('section', 'title', 'header', 'intro') + [
            'items' => $model::published()->ordered()->get(),
        ]);
    }

    public function detail(Request $request)
    {
        $section = $request->route()->defaults['section'];
        $slug = $request->route('slug');
        [$model, $title, $header] = self::SECTIONS[$section];

        return view('site.detail', compact('section', 'title', 'header') + [
            'item' => $model::published()->where('slug', $slug)->firstOrFail(),
            'siblings' => $model::published()->ordered()->get(),
        ]);
    }

    public function faqs()
    {
        return view('site.faqs', ['groups' => Faq::published()->ordered()->get()->groupBy('category')]);
    }

    public function news()
    {
        return view('site.news', ['posts' => Post::live()->paginate(9)]);
    }

    public function post(string $slug)
    {
        return view('site.post', [
            'post' => Post::live()->where('slug', $slug)->firstOrFail(),
            'recent' => Post::live()->take(5)->get(),
        ]);
    }

    public function getInvolved()
    {
        return view('site.get-involved');
    }

    public function urgentHelp()
    {
        return view('site.urgent-help', ['helplines' => Helpline::published()->ordered()->get()]);
    }

    public function page(string $slug)
    {
        return view('site.page', ['page' => Page::published()->where('slug', $slug)->firstOrFail()]);
    }

    public function sitemap()
    {
        $urls = collect(['/', '/about', '/about/our-story', '/about/vision-and-mission', '/about/values', '/about/who-we-work-with',
            '/about/team', '/our-work', '/programmes', '/services', '/faqs', '/news', '/get-involved', '/contact', '/urgent-help']);
        foreach (self::SECTIONS as $path => [$model]) {
            $urls = $urls->merge($model::published()->pluck('slug')->map(fn ($s) => "/{$path}/{$s}"));
        }
        $urls = $urls->merge(Post::live()->pluck('slug')->map(fn ($s) => "/news/{$s}"))
            ->merge(Page::published()->pluck('slug')->map(fn ($s) => in_array($s, ['privacy', 'terms', 'safeguarding']) ? "/{$s}" : "/page/{$s}"));

        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
            .$urls->map(fn ($u) => '<url><loc>'.e(url($u)).'</loc></url>')->implode('')
            .'</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
