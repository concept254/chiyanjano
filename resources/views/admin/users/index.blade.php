@extends('layouts.admin')
@section('title', 'Users')

@section('content')
    <div class="mb-4 flex flex-wrap justify-between gap-3">
        <form class="flex flex-wrap gap-2">
            <input class="input !w-56" type="search" name="q" value="{{ $q }}" placeholder="Name or email" aria-label="Search">
            <select class="input !w-auto" name="status" aria-label="Status">
                <option value="">All statuses</option>
                @foreach (\App\Models\User::STATUSES as $key => $label)<option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>@endforeach
            </select>
            <button class="btn-ghost"><x-icon name="search" class="size-4" /> Search</button>
        </form>
        <a href="{{ route('admin.export', 'users') }}" data-no-progress class="btn-ghost"><x-icon name="download" class="size-4" /> Export CSV</a>
    </div>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last sign-in</th><th></th></tr></thead>
            <tbody>
                @foreach ($users as $person)
                    <tr>
                        <td class="font-semibold text-brand-800">{{ $person->name }}</td><td>{{ $person->email }}</td>
                        <td>{{ \App\Models\User::ROLES[$person->role] }}</td>
                        <td><span class="badge">{{ \App\Models\User::STATUSES[$person->status] }}</span></td>
                        <td>{{ $person->last_login_at?->format('j M Y') ?? 'Never' }}</td>
                        <td class="text-right">
                            @if (! $person->isStaff() || auth()->user()->isSuperAdmin())
                                <a href="{{ route('admin.users.edit', $person) }}" class="btn-ghost btn-sm"><x-icon name="pencil" class="size-3.5" /> Edit</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
@endsection
