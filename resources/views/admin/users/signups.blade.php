@extends('layouts.admin')
@section('title', 'Sign-up approvals')

@section('content')
    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr><th>Person</th><th>Interest</th><th>Registered</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($users as $person)
                    <tr>
                        <td><span class="font-semibold text-brand-800">{{ $person->name }}</span><br><span class="text-xs">{{ $person->email }} {{ $person->phone }}</span></td>
                        <td>{{ $person->interest ?: 'Not sure yet' }}<br><span class="text-xs">{{ $person->organisation }}</span></td>
                        <td class="whitespace-nowrap">{{ $person->created_at->format('j M Y') }}</td>
                        <td><span class="badge">{{ \App\Models\User::STATUSES[$person->status] }}</span></td>
                        <td>
                            <div class="flex justify-end gap-2">
                                @if ($person->status === 'pending_approval')
                                    <form method="post" action="{{ route('admin.users.approve', $person) }}">@csrf<button class="btn-primary btn-sm"><x-icon name="check" class="size-3.5" /> Approve</button></form>
                                @endif
                                <form method="post" action="{{ route('admin.users.reject', $person) }}" data-confirm="Decline this sign-up?">@csrf<button class="btn-danger btn-sm">Decline</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No sign-ups are waiting.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
@endsection
