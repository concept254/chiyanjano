@extends('layouts.admin')
@section('title', $config['label'])

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.content.create', $resource) }}" class="btn-primary"><x-icon name="plus" class="size-4" /> Add {{ strtolower($config['singular']) }}</a>
    </div>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr>
                @foreach ($config['columns'] as $column)<th>{{ $config['fields'][$column]['label'] }}</th>@endforeach
                <th></th>
            </tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        @foreach ($config['columns'] as $column)
                            <td>
                                @if ($column === 'is_published')
                                    <span @class(['badge', '!bg-leaf-100 !text-leaf-700' => $item->$column])>{{ $item->$column ? 'Published' : 'Hidden' }}</span>
                                @else
                                    {{ \Illuminate\Support\Str::limit((string) $item->$column, 70) }}
                                @endif
                            </td>
                        @endforeach
                        <td>
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.content.edit', [$resource, $item->id]) }}" class="btn-ghost btn-sm"><x-icon name="pencil" class="size-3.5" /> Edit</a>
                                <form method="post" action="{{ route('admin.content.destroy', [$resource, $item->id]) }}" data-confirm="Delete this item?">@csrf @method('DELETE')<button class="btn-danger btn-sm" aria-label="Delete"><x-icon name="trash-2" class="size-3.5" /></button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($config['columns']) + 1 }}">Nothing here yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
@endsection
