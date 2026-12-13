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

class SiteController extends Controller
{
    private const SECTIONS = [
        'our-work' => FocusArea::class,
        'programmes' => Programme::class,
        'services' => Service::class,
        'products' => Product::class,
    ];

    private const ABOUT_SECTIONS = ['our-story', 'vision-and-mission', 'values', 'who-we-work-with', 'team'];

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
        abort_if($section && ! in_array($section, self::ABOUT_SECTIONS, true), 404);
        $meta = Page::header($section ? "about-$section" : 'about');

        return view('site.about', [
            'section' => $section,
            'meta' => $meta,
            'title' => $meta->title,
            'intro' => $meta->intro,
            'team' => TeamMember::published()->ordered()->get(),
            'faqs' => Faq::published()->where('category', 'About us')->ordered()->get(),
        ]);
    }

    public function listing(Request $request)
    {
        $section = $request->route()->defaults['section'];
        $meta = Page::header($section);

        return view('site.listing', ['section' => $section, 'meta' => $meta, 'title' => $meta->title, 'intro' => $meta->intro,
            'items' => self::SECTIONS[$section]::published()->ordered()->get()]);
    }

    public function detail(Request $request)
    {
        $section = $request->route()->defaults['section'];
        $model = self::SECTIONS[$section];
        $meta = Page::header($section);

        return view('site.detail', ['section' => $section, 'meta' => $meta, 'title' => $meta->title,
            'item' => $model::published()->where('slug', $request->route('slug'))->firstOrFail(),
            'siblings' => $model::published()->ordered()->get()]);
    }

    public function faqs()
    {
        return view('site.faqs', ['meta' => Page::header('faqs'), 'groups' => Faq::published()->ordered()->get()->groupBy('category')]);
    }

    public function news()
    {
        return view('site.news', ['meta' => Page::header('news'), 'posts' => Post::live()->paginate(9)]);
    }

    public function post(string $slug)
    {
        return view('site.post', [
            'meta' => Page::header('news'),
            'post' => Post::live()->where('slug', $slug)->firstOrFail(),
            'recent' => Post::live()->take(5)->get(),
        ]);
    }

    public function getInvolved()
    {
        return view('site.get-involved', ['meta' => Page::header('get-involved')]);
    }

    public function urgentHelp()
    {
        return view('site.urgent-help', ['meta' => Page::header('urgent-help'), 'helplines' => Helpline::published()->ordered()->get()]);
    }

    public function page(string $slug)
    {
        return view('site.page', ['page' => Page::published()->whereIn('kind', ['legal', 'custom'])->where('slug', $slug)->firstOrFail()]);
    }

    public function sitemap()
    {
        $urls = collect(['/', '/about', '/about/our-story', '/about/vision-and-mission', '/about/values', '/about/who-we-work-with',
            '/about/team', '/our-work', '/programmes', '/services', '/faqs', '/news', '/get-involved', '/contact', '/urgent-help']);
        foreach (self::SECTIONS as $path => $model) {
            $urls = $urls->merge($model::published()->pluck('slug')->map(fn ($s) => "/{$path}/{$s}"));
        }
        $urls = $urls->merge(Post::live()->pluck('slug')->map(fn ($s) => "/news/{$s}"))
            ->merge(Page::published()->where('kind', 'custom')->pluck('slug')->map(fn ($s) => "/page/{$s}"))
            ->merge(Page::published()->where('kind', 'legal')->pluck('slug')->map(fn ($s) => "/{$s}"));

        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
            .$urls->map(fn ($u) => '<url><loc>'.e(url($u)).'</loc></url>')->implode('')
            .'</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
