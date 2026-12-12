@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-3 xl:grid-cols-5">
        @foreach ($stats as [$label, $value, $icon, $url])
            <a href="{{ $url }}" class="card flex items-center gap-3 p-4 hover:border-brand-200">
                <span class="icon-badge"><x-icon :name="$icon" /></span>
                <span><span class="block text-2xl font-semibold text-brand-800">{{ $value }}</span><span class="text-xs">{{ $label }}</span></span>
            </a>
        @endforeach
    </div>
    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card overflow-x-auto">
            <h2 class="p-4 !text-base">Waiting for approval</h2>
            <table class="table"><tbody>
                @forelse ($pending as $person)
                    <tr><td>{{ $person->name }}<br><span class="text-xs text-slate-500">{{ $person->email }}</span></td>
                        <td class="text-right"><form method="post" action="{{ route('admin.users.approve', $person) }}">@csrf<button class="btn-primary btn-sm">Approve</button></form></td></tr>
                @empty
                    <tr><td>Nothing waiting.</td></tr>
                @endforelse
            </tbody></table>
        </div>
        <div class="card overflow-x-auto">
            <h2 class="p-4 !text-base">Latest service requests</h2>
            <table class="table"><tbody>
                @forelse ($requests as $item)
                    <tr><td><a class="font-semibold text-brand-700" href="{{ route('admin.requests.show', $item) }}">{{ $item->service?->title ?? 'Request' }}</a><br><span class="text-xs text-slate-500">{{ $item->user->name }}, {{ $item->created_at->diffForHumans() }}</span></td>
                        <td class="text-right"><span class="badge">{{ \App\Models\ServiceRequest::STATUSES[$item->status] }}</span></td></tr>
                @empty
                    <tr><td>No requests yet.</td></tr>
                @endforelse
            </tbody></table>
        </div>
        @if ($logs->isNotEmpty())
            <div class="card overflow-x-auto xl:col-span-2">
                <h2 class="p-4 !text-base">Recent activity</h2>
                <table class="table"><tbody>
                    @foreach ($logs as $log)
                        <tr><td class="whitespace-nowrap text-xs">{{ $log->created_at->format('j M H:i') }}</td><td>{{ $log->description }}</td><td class="text-xs">{{ $log->user?->name ?? 'Visitor' }}</td></tr>
                    @endforeach
                </tbody></table>
            </div>
        @endif
    </div>
@endsection
