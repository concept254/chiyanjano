<?php

namespace App\Models;

use App\Support\Headers;

class Page extends Content
{
    /**
     * The editable header (title, intro, image, body) of a main page, with the built-in
     * wording and artwork filling anything the admin left empty.
     */
    public static function header(string $slug): static
    {
        $page = static::where('kind', 'main')->where('slug', $slug)->first() ?? new static(['slug' => $slug, 'kind' => 'main']);
        [$title, $intro, $image] = Headers::DEFAULTS[$slug] ?? [ucfirst($slug), null, 'images/art/header-default.svg'];

        $page->title = filled($page->title) ? $page->title : $title;
        $page->intro = filled($page->intro) ? $page->intro : $intro;
        $page->image = filled($page->image) ? $page->image : $image;

        return $page;
    }
}
