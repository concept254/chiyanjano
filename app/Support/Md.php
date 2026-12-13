<?php

namespace App\Support;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class Md
{
    /** Markdown with raw HTML and unsafe links removed. */
    public static function render(?string $text): HtmlString
    {
        $html = Str::markdown($text ?? '', ['html_input' => 'strip', 'allow_unsafe_links' => false]);

        return new HtmlString(str_replace('<img ', '<img loading="lazy" ', $html));
    }
}
