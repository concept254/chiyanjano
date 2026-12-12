@props(['title' => 'Be part of the work', 'text' => 'Volunteer, collaborate, share your expertise or support Chiyanjano as it grows.'])
<section class="bg-brand-800 text-brand-100">
    <div class="wrap flex flex-col items-start justify-between gap-5 py-10 md:flex-row md:items-center">
        <div class="flex gap-4">
            <span class="icon-badge !bg-white/10 !text-white"><x-icon name="heart-handshake" /></span>
            <div>
                <h2 class="!text-white">{{ $title }}</h2>
                <p class="mt-1 max-w-xl text-sm">{{ $text }}</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('get-involved') }}" class="btn bg-white text-brand-800 hover:bg-brand-50">Get involved</a>
            <a href="{{ route('contact') }}" class="btn border border-white/40 text-white hover:bg-white/10">Contact us</a>
        </div>
    </div>
</section>
