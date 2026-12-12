@extends('layouts.admin')
@section('title', 'Activity logs')

@section('content')
    <div class="mb-4 flex flex-wrap justify-between gap-3">
        <form class="flex gap-2">
            <select class="input !w-auto" name="action" aria-label="Action">
                <option value="">All actions</option>
                @foreach ($actions as $name)<option value="{{ $name }}" @selected($action === $name)>{{ str_replace('_', ' ', $name) }}</option>@endforeach
            </select>
            <button class="btn-ghost">Filter</button>
        </form>
        <a href="{{ route('admin.export', 'logs') }}" data-no-progress class="btn-ghost"><x-icon name="download" class="size-4" /> Export CSV</a>
    </div>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr><th>When</th><th>Who</th><th>Action</th><th>Details</th><th>IP address</th></tr></thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr><td class="whitespace-nowrap">{{ $log->created_at->format('j M Y H:i') }}</td><td>{{ $log->user?->email ?? 'Visitor' }}</td>
                        <td><span class="badge">{{ str_replace('_', ' ', $log->action) }}</span></td><td>{{ $log->description }}</td><td>{{ $log->ip_address }}</td></tr>
                @empty
                    <tr><td colspan="5">No activity yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
