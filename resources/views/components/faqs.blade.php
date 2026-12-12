@props(['faqs', 'searchable' => false])
<div data-vue="FaqList" data-props="{{ json_encode(['items' => $faqs->map->only('id', 'question', 'answer')->values(), 'searchable' => $searchable]) }}">
    {{-- Shown to search engines and without JavaScript; Vue replaces it. --}}
    @foreach ($faqs as $faq)
        <details class="card mb-2 px-4 py-3"><summary class="text-sm font-semibold text-brand-800">{{ $faq->question }}</summary><p class="mt-2 text-sm">{{ $faq->answer }}</p></details>
    @endforeach
</div>
