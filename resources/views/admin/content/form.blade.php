@extends('layouts.admin')
@section('title', ($item->exists ? 'Edit ' : 'Add ').strtolower($config['singular']))

@section('content')
    <form method="post" enctype="multipart/form-data" class="card max-w-3xl space-y-4 p-6"
          action="{{ $item->exists ? route('admin.content.update', [$resource, $item->id]) : route('admin.content.store', $resource) }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif
        @foreach ($config['fields'] as $name => $field)
            @php($value = old($name, $item->$name))
            <div>
                @if ($field['type'] === 'checkbox')
                    <label class="flex items-center gap-2 text-sm font-semibold text-brand-900">
                        <input type="hidden" name="{{ $name }}" value="0">
                        <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $item->exists ? $item->$name : $name === 'is_published'))>
                        {{ $field['label'] }}
                    </label>
                @else
                    <label class="label" for="{{ $name }}">{{ $field['label'] }}</label>
                    @if (in_array($field['type'], ['textarea', 'markdown']))
                        <textarea class="input" id="{{ $name }}" name="{{ $name }}" rows="{{ $field['type'] === 'markdown' ? 14 : 3 }}">{{ $value }}</textarea>
                        @if ($field['type'] === 'markdown')
                            <div class="mt-2 flex flex-wrap items-center gap-3">
                                <button type="button" class="btn-ghost btn-sm" data-md-upload="{{ $name }}" data-url="{{ route('admin.upload') }}"><x-icon name="image-plus" class="size-3.5" /> Insert image</button>
                                <span class="text-xs text-slate-500" data-md-status="{{ $name }}" role="status"></span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">Formatting: ## Heading, - list item, **bold**, [link text](https://address). "Insert image" uploads a picture and adds it where your cursor is.</p>
                        @endif
                    @elseif ($field['type'] === 'select')
                        <select class="input" id="{{ $name }}" name="{{ $name }}">
                            @foreach ($field['options'] as $key => $label)<option value="{{ $key }}" @selected($value === $key)>{{ $label }}</option>@endforeach
                        </select>
                    @elseif ($field['type'] === 'icon')
                        <select class="input" id="{{ $name }}" name="{{ $name }}">
                            @foreach (array_keys(\App\Support\Icons::all()) as $icon)<option value="{{ $icon }}" @selected(($value ?: 'sparkles') === $icon)>{{ $icon }}</option>@endforeach
                        </select>
                    @elseif ($field['type'] === 'image')
                        @if ($item->$name)
                            <x-img :src="$item->$name" class="mb-2 h-28 w-48 rounded-lg" />
                            <label class="mb-2 flex items-center gap-2 text-sm"><input type="checkbox" name="remove_{{ $name }}" value="1"> Remove image</label>
                        @endif
                        <input class="input" id="{{ $name }}" name="{{ $name }}" type="file" accept=".jpg,.jpeg,.png,.webp">
                    @elseif ($field['type'] === 'datetime')
                        <input class="input" id="{{ $name }}" name="{{ $name }}" type="datetime-local" value="{{ $value ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d\TH:i') : '' }}">
                    @else
                        <input class="input" id="{{ $name }}" name="{{ $name }}" type="{{ $field['type'] === 'number' ? 'number' : 'text' }}" value="{{ $value }}">
                    @endif
                @endif
                @error($name)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
        @endforeach
        <div class="flex gap-3">
            <button class="btn-primary"><x-icon name="check" class="size-4" /> Save</button>
            <a href="{{ route('admin.content.index', $resource) }}" class="btn-ghost">Cancel</a>
        </div>
    </form>
@endsection
