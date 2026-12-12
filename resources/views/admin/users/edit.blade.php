@extends('layouts.admin')
@section('title', 'Edit user')

@section('content')
    <form method="post" action="{{ route('admin.users.update', $user) }}" class="card max-w-xl space-y-4 p-6">
        @csrf @method('PUT')
        <p class="text-sm">{{ $user->email }}</p>
        <x-field name="name" label="Name" :value="$user->name" required />
        <x-field name="phone" label="Phone" :value="$user->phone" />
        <x-field name="organisation" label="Organisation" :value="$user->organisation" />
        <div>
            <label class="label" for="status">Status</label>
            <select class="input" id="status" name="status">
                @foreach (\App\Models\User::STATUSES as $key => $label)<option value="{{ $key }}" @selected(old('status', $user->status) === $key)>{{ $label }}</option>@endforeach
            </select>
        </div>
        @if (auth()->user()->isSuperAdmin())
            <div>
                <label class="label" for="role">Role</label>
                <select class="input" id="role" name="role">
                    @foreach (\App\Models\User::ROLES as $key => $label)<option value="{{ $key }}" @selected(old('role', $user->role) === $key)>{{ $label }}</option>@endforeach
                </select>
            </div>
        @endif
        <button class="btn-primary">Save</button>
    </form>
    @if (auth()->user()->isSuperAdmin() && ! $user->is(auth()->user()))
        <form method="post" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Delete this user and their requests?" class="mt-4">
            @csrf @method('DELETE')<button class="btn-danger"><x-icon name="trash-2" class="size-4" /> Delete user</button>
        </form>
    @endif
@endsection
