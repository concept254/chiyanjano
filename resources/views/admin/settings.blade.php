@extends('layouts.admin')
@section('title', 'Settings')

@section('content')
    <form method="post" action="{{ route('admin.settings.save') }}" class="max-w-3xl space-y-6">
        @csrf @method('PUT')
        @foreach ($groups as $group => $fields)
            <fieldset class="card grid gap-4 p-6 sm:grid-cols-2">
                <legend class="sr-only">{{ $group }}</legend>
                <h2 class="!text-base sm:col-span-2">{{ $group }}</h2>
                @foreach ($fields as $key => $field)
                    <x-field :name="$key" :label="$field['label']" :type="$field['type'] === 'textarea' ? 'textarea' : 'text'" :value="$values[$key] ?? null" rows="3"
                             :class="$field['type'] === 'textarea' ? 'sm:col-span-2' : ''" />
                @endforeach
            </fieldset>
        @endforeach
        <button class="btn-primary"><x-icon name="check" class="size-4" /> Save settings</button>
    </form>
@endsection
