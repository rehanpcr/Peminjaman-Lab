@props(['label', 'name', 'type' => 'text', 'value' => null])
@php
    $input = old($name, $value);
    $input = is_scalar($input) ? $input : '';
@endphp
<label class="field">
    <span>{{ $label }}</span>
    @if ($type === 'textarea')
        <textarea name="{{ $name }}" rows="3" @if($errors->has($name)) aria-invalid="true" @endif {{ $attributes }}>{{ $input }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $name }}" @unless(in_array($type, ['password'], true)) value="{{ $input }}" @endunless @if($errors->has($name)) aria-invalid="true" @endif {{ $attributes }}>
    @endif
</label>
