<?php

use App\Models\Branch;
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

$f = fn (string $label, string $type = 'text', array $rules = ['nullable', 'string', 'max:255'], array $extra = []) => compact('label', 'type', 'rules') + $extra;

$title = $f('Title', 'text', ['required', 'string', 'max:190']);
$slug = $f('Web address (leave blank to create from the title)', 'text', ['required', 'string', 'max:190']);
$icon = $f('Icon', 'icon', ['required', 'string', 'max:40']);
$summary = $f('Short summary', 'textarea', ['required', 'string', 'max:500']);
$body = $f('Page content', 'markdown', ['nullable', 'string', 'max:30000']);
$image = $f('Image (JPG, PNG or WebP, up to 3 MB)', 'image');
$sort = $f('Display order', 'number', ['nullable', 'integer', 'min:0', 'max:9999']);
$published = $f('Published', 'checkbox');
$link = ['nullable', 'string', 'max:255', 'regex:#^(/|https?://)#'];

$basic = ['title' => $title, 'slug' => $slug, 'icon' => $icon, 'summary' => $summary, 'body' => $body, 'image' => $image];
$tail = ['sort' => $sort, 'is_published' => $published];
$resource = fn (string $model, string $label, string $singular, string $icon, array $columns, array $fields) => compact('model', 'label', 'singular', 'icon', 'columns', 'fields');

return [
    'resources' => [
        'slides' => $resource(Slide::class, 'Home slides', 'Slide', 'images', ['heading', 'sort', 'is_published'], [
            'heading' => $f('Heading', 'text', ['required', 'string', 'max:190']),
            'subheading' => $f('Sub heading', 'textarea', ['required', 'string', 'max:500']),
            'primary_label' => $f('Main button text'),
            'primary_url' => $f('Main button link', 'text', $link),
            'secondary_label' => $f('Second button text'),
            'secondary_url' => $f('Second button link', 'text', $link),
            'image' => $image,
        ] + $tail),
        'main-pages' => $resource(Page::class, 'Main pages', 'Page', 'layout-template', ['title', 'slug'], [
            'title' => $f('Heading', 'text', ['required', 'string', 'max:190']),
            'intro' => $f('Intro under the heading', 'textarea', ['nullable', 'string', 'max:500']),
            'image' => $f('Header background image (JPG, PNG or WebP, up to 3 MB; leave empty for the built-in artwork)', 'image'),
            'body' => $f('Text on the page (you can add pictures with the button)', 'markdown', ['nullable', 'string', 'max:30000']),
        ]) + ['kinds' => ['main'], 'kind' => 'main', 'can_create' => false, 'can_delete' => false, 'labels' => ['slug' => 'Page address']],
        'pages' => $resource(Page::class, 'Other pages', 'Page', 'file-text', ['title', 'slug', 'is_published'], [
            'title' => $title, 'slug' => $slug,
            'intro' => $f('Intro shown in the page header', 'textarea', ['nullable', 'string', 'max:500']),
            'body' => $body, 'image' => $f('Header background image (JPG, PNG or WebP, up to 3 MB)', 'image'), 'is_published' => $published,
        ]) + ['kinds' => ['legal', 'custom'], 'kind' => 'custom'],
        'branches' => $resource(Branch::class, 'Branches', 'Branch', 'map-pinned', ['name', 'country', 'is_published'], [
            'name' => $f('Branch name', 'text', ['required', 'string', 'max:190']),
            'country' => $f('Country', 'text', ['required', 'string', 'max:80']),
            'city' => $f('City or town', 'text', ['nullable', 'string', 'max:80']),
            'address' => $f('Address', 'textarea', ['nullable', 'string', 'max:500']),
            'phone' => $f('Phone', 'text', ['nullable', 'string', 'max:60']),
            'email' => $f('Email', 'text', ['nullable', 'email', 'max:190']),
            'whatsapp' => $f('WhatsApp number with country code', 'text', ['nullable', 'string', 'max:30']),
            'hours' => $f('Opening hours'),
            'latitude' => $f('Map latitude (optional, e.g. -15.7861)', 'text', ['nullable', 'numeric', 'between:-90,90']),
            'longitude' => $f('Map longitude (optional, e.g. 35.0058)', 'text', ['nullable', 'numeric', 'between:-180,180']),
        ] + $tail),
        'focus-areas' => $resource(FocusArea::class, 'Our work', 'Focus area', 'compass', ['title', 'sort', 'is_published'], $basic + $tail),
        'programmes' => $resource(Programme::class, 'Programmes', 'Programme', 'calendar-days', ['title', 'status', 'is_published'], $basic + [
            'status' => $f('Status', 'select', ['required', 'in:planned,active,completed'], ['options' => ['planned' => 'Planned', 'active' => 'Active', 'completed' => 'Completed']]),
        ] + $tail),
        'services' => $resource(Service::class, 'Services', 'Service', 'hand-heart', ['title', 'audience', 'is_published'], $basic + [
            'audience' => $f('Who it is for'),
            'is_featured' => $f('Show on the home page', 'checkbox'),
        ] + $tail),
        'products' => $resource(Product::class, 'Products', 'Product', 'package', ['title', 'price', 'is_published'], $basic + [
            'price' => $f('Price (optional, e.g. MWK 5,000 or Free)', 'text', ['nullable', 'string', 'max:60']),
        ] + $tail),
        'posts' => $resource(Post::class, 'News and updates', 'Post', 'newspaper', ['title', 'category', 'is_published'], [
            'title' => $title, 'slug' => $slug,
            'category' => $f('Category', 'text', ['required', 'string', 'max:60']),
            'excerpt' => $summary,
            'body' => $f('Story', 'markdown', ['required', 'string', 'max:30000']),
            'image' => $image,
            'published_at' => $f('Publish date', 'datetime', ['nullable', 'date']),
            'is_published' => $published,
        ]),
        'faqs' => $resource(Faq::class, 'FAQs', 'FAQ', 'circle-question-mark', ['question', 'category', 'is_published'], [
            'question' => $f('Question', 'text', ['required', 'string', 'max:255']),
            'answer' => $f('Answer', 'textarea', ['required', 'string', 'max:3000']),
            'category' => $f('Category', 'text', ['required', 'string', 'max:60']),
            'is_featured' => $f('Show on the home page', 'checkbox'),
        ] + $tail),
        'team' => $resource(TeamMember::class, 'Team members', 'Team member', 'id-card', ['name', 'position', 'is_published'], [
            'name' => $f('Name', 'text', ['required', 'string', 'max:120']),
            'position' => $f('Role', 'text', ['required', 'string', 'max:120']),
            'bio' => $f('Short biography', 'textarea', ['nullable', 'string', 'max:2000']),
            'image' => $f('Photo (only with their permission)', 'image'),
        ] + $tail),
        'helplines' => $resource(Helpline::class, 'Urgent help numbers', 'Helpline', 'phone-call', ['name', 'number', 'is_published'], [
            'name' => $f('Name', 'text', ['required', 'string', 'max:190']),
            'number' => $f('Number', 'text', ['required', 'string', 'max:80']),
            'description' => $f('What it is for', 'textarea', ['required', 'string', 'max:500']),
        ] + $tail),
    ],

    'settings' => [
        'Organisation' => [
            'site_name' => $f('Organisation name', 'text', ['required', 'string', 'max:190']),
            'tagline' => $f('Guiding statement'),
            'about_short' => $f('Short introduction', 'textarea', ['required', 'string', 'max:1000']),
            'registration_note' => $f('Registration note shown in the footer (clear it once registered)'),
        ],
        'Contact details (empty fields are hidden)' => [
            'email' => $f('Public email', 'text', ['nullable', 'email', 'max:190']),
            'phone' => $f('Phone'),
            'whatsapp' => $f('WhatsApp number with country code', 'text', ['nullable', 'string', 'max:30']),
            'address' => $f('Physical address', 'textarea', ['nullable', 'string', 'max:500']),
            'office_hours' => $f('Office hours'),
            'country' => $f('Country'),
        ],
        'Social media' => [
            'facebook' => $f('Facebook link', 'text', ['nullable', 'url', 'max:255']),
            'instagram' => $f('Instagram link', 'text', ['nullable', 'url', 'max:255']),
            'tiktok' => $f('TikTok link', 'text', ['nullable', 'url', 'max:255']),
            'linkedin' => $f('LinkedIn link', 'text', ['nullable', 'url', 'max:255']),
            'x_url' => $f('X link', 'text', ['nullable', 'url', 'max:255']),
        ],
        'Map' => [
            'map_lat' => $f('Latitude', 'text', ['required', 'numeric', 'between:-90,90']),
            'map_lng' => $f('Longitude', 'text', ['required', 'numeric', 'between:-180,180']),
            'map_span' => $f('Zoom width in degrees (4 = whole country, 0.02 = street)', 'text', ['required', 'numeric', 'between:0.005,20']),
        ],
    ],
];
