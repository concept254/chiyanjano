@props(['compact' => false])
<div data-vue="SubscribeForm" data-props="{{ json_encode(['action' => route('subscribe'), 'token' => csrf_token()]) }}">
    <form method="post" action="{{ route('subscribe') }}" class="flex flex-col gap-2 sm:flex-row">
        @csrf
        <input type="email" name="email" required class="input" placeholder="Your email address" aria-label="Your email address">
        <button class="btn-primary shrink-0">Subscribe</button>
    </form>
</div>
