@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'rows' => 5])
<div {{ $attributes }}>
    <label class="label" for="{{ $name }}">{{ $label }}@if ($required) <span class="text-red-600">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea class="input" id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)>{{ old($name, $value) }}</textarea>
    @else
        <input class="input" id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $value) }}" @required($required)>
    @endif
    @error($name)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
</div>
