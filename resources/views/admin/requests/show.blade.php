@extends('layouts.admin')
@section('title', 'Request #'.$item->id)

@section('content')
    <div class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
        <div class="space-y-6">
            <div class="card p-6">
                <h2>{{ $item->service?->title ?? 'Removed service' }}</h2>
                <p class="mt-2 text-sm">{{ $item->user->name }} &middot; {{ $item->user->email }} &middot; {{ $item->user->phone ?: 'No phone' }}</p>
                <p class="text-sm">Prefers contact by <strong>{{ $item->preferred_contact }}</strong>.</p>
                <p class="mt-4 whitespace-pre-line rounded-lg bg-slate-50 p-4 text-sm">{{ $item->message ?: 'No message.' }}</p>
            </div>
            <form method="post" action="{{ route('admin.requests.update', $item) }}" class="card space-y-4 p-6">
                @csrf @method('PUT')
                <div>
                    <label class="label" for="status">Status (the person is emailed when it changes)</label>
                    <select class="input" id="status" name="status">
                        @foreach (\App\Models\ServiceRequest::STATUSES as $key => $label)<option value="{{ $key }}" @selected(old('status', $item->status) === $key)>{{ $label }}</option>@endforeach
                    </select>
                </div>
                <x-field name="admin_notes" label="Internal notes (never shown to the person)" type="textarea" :value="$item->admin_notes" />
                <button class="btn-primary">Save</button>
            </form>
        </div>
        <div class="card h-fit p-5">
            <h2 class="!text-base">Service log</h2>
            <ul class="mt-3 space-y-3 text-sm">
                @foreach ($item->logs as $log)
                    <li class="border-l-2 border-brand-200 pl-3">{{ $log->description }}<br><span class="text-xs text-slate-500">{{ $log->created_at->format('j M Y H:i') }} by {{ $log->user?->name ?? 'System' }}</span></li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
