@props(['page'])
@if (filled($page->body))
    <div class="prose-site mb-8">{{ \App\Support\Md::render($page->body) }}</div>
@endif
