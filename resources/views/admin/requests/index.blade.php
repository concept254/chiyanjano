@extends('layouts.admin')
@section('title', 'Service requests')

@section('content')
    <div class="mb-4 flex flex-wrap justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.requests.index') }}" @class(['btn-ghost btn-sm', '!bg-brand-100' => ! $status])>All</a>
            @foreach (\App\Models\ServiceRequest::STATUSES as $key => $label)
                <a href="{{ route('admin.requests.index', ['status' => $key]) }}" @class(['btn-ghost btn-sm', '!bg-brand-100' => $status === $key])>{{ $label }}</a>
            @endforeach
        </div>
        <a href="{{ route('admin.export', 'requests') }}" data-no-progress class="btn-ghost"><x-icon name="download" class="size-4" /> Export CSV</a>
    </div>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr><th>#</th><th>Person</th><th>Service</th><th>Status</th><th>Received</th><th></th></tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr><td>{{ $item->id }}</td><td>{{ $item->user->name }}</td><td>{{ $item->service?->title ?? 'Removed service' }}</td>
                        <td><span class="badge">{{ \App\Models\ServiceRequest::STATUSES[$item->status] }}</span></td><td>{{ $item->created_at->format('j M Y H:i') }}</td>
                        <td class="text-right"><a href="{{ route('admin.requests.show', $item) }}" class="btn-ghost btn-sm">Open</a></td></tr>
                @empty
                    <tr><td colspan="6">No requests.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
@endsection
