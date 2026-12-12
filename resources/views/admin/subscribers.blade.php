@extends('layouts.admin')
@section('title', 'Subscribers')

@section('content')
    <div class="mb-4 flex justify-end"><a href="{{ route('admin.export', 'subscribers') }}" data-no-progress class="btn-ghost"><x-icon name="download" class="size-4" /> Export CSV</a></div>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr><th>Email</th><th>Status</th><th>Subscribed</th><th></th></tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr><td>{{ $item->email }}</td><td><span class="badge">{{ $item->status }}</span></td><td>{{ $item->created_at->format('j M Y') }}</td>
                        <td class="text-right"><form method="post" action="{{ route('admin.subscribers.destroy', $item) }}" data-confirm="Remove this subscriber?">@csrf @method('DELETE')<button class="btn-danger btn-sm">Remove</button></form></td></tr>
                @empty
                    <tr><td colspan="4">No subscribers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
@endsection
