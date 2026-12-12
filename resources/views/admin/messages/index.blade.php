@extends('layouts.admin')
@section('title', 'Messages')

@section('content')
    <div class="mb-4 flex justify-end"><a href="{{ route('admin.export', 'messages') }}" data-no-progress class="btn-ghost"><x-icon name="download" class="size-4" /> Export CSV</a></div>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr><th>From</th><th>Subject</th><th>Received</th><th></th></tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr @class(['font-semibold text-brand-900' => ! $item->read_at])><td>{{ $item->name }}</td><td>{{ $item->subject }}</td><td>{{ $item->created_at->format('j M Y H:i') }}</td>
                        <td class="text-right"><a href="{{ route('admin.messages.show', $item) }}" class="btn-ghost btn-sm">Read</a></td></tr>
                @empty
                    <tr><td colspan="4">No messages.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
@endsection
