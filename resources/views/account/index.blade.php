@extends('layouts.site')
@section('title', 'My account')

@section('content')
    <x-page-header title="My Account" :intro="'Welcome, '.$user->name.'.'" image="images/art/header-services.svg" />
    <div class="wrap section grid gap-8 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="space-y-8">
            <div><x-flash /></div>
            <div class="card p-6">
                <h2 class="flex items-center gap-2"><x-icon name="send" /> Request a service</h2>
                <p class="mt-1 text-sm">Share only what you are comfortable with. This is not for emergencies: <a href="{{ route('urgent-help') }}" class="font-semibold underline">get urgent help</a>.</p>
                <form method="post" action="{{ route('account.request') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label class="label" for="service_id">Service</label>
                        <select class="input" id="service_id" name="service_id" required>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" @selected((string) old('service_id', request('service')) === (string) $service->id)>{{ $service->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label" for="preferred_contact">Contact me by</label>
                        <select class="input" id="preferred_contact" name="preferred_contact">
                            <option value="email">Email</option><option value="phone">Phone call</option><option value="whatsapp">WhatsApp</option>
                        </select>
                    </div>
                    <x-field name="message" label="Anything we should know? (optional)" type="textarea" rows="4" class="sm:col-span-2" />
                    <div><button class="btn-primary">Send request</button></div>
                </form>
            </div>
            <div class="card overflow-x-auto">
                <h2 class="flex items-center gap-2 p-5"><x-icon name="clipboard-list" /> My requests</h2>
                <table class="table">
                    <thead><tr><th>Date</th><th>Service</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($requests as $item)
                            <tr><td>{{ $item->created_at->format('j M Y') }}</td><td>{{ $item->service?->title ?? 'Removed service' }}</td><td><span class="badge">{{ \App\Models\ServiceRequest::STATUSES[$item->status] }}</span></td></tr>
                        @empty
                            <tr><td colspan="3">No requests yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <form method="post" action="{{ route('account.update') }}" class="card h-fit space-y-4 p-5">
            @csrf
            <h2 class="flex items-center gap-2"><x-icon name="user" /> My details</h2>
            <x-field name="name" label="Name" :value="$user->name" required />
            <x-field name="phone" label="Phone" :value="$user->phone" />
            <x-field name="organisation" label="Organisation" :value="$user->organisation" />
            <x-field name="current_password" label="Current password (to change password)" type="password" />
            <x-field name="password" label="New password" type="password" />
            <x-field name="password_confirmation" label="Confirm new password" type="password" />
            <button class="btn-ghost">Save details</button>
        </form>
    </div>
@endsection
