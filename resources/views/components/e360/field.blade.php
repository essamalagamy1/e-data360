@props(['name', 'label', 'type' => 'text', 'required' => false, 'optional' => false, 'placeholder' => null, 'rows' => null, 'hint' => null])
{{-- One form field: label above, the input, the error under it if the server sent one back. --}}
<label {{ $attributes->merge(['class' => 'x-field'.($errors->has($name) ? ' is-bad' : '')]) }}>
    <span class="x-field__lbl">{{ $label }}@if($optional) <em>{{ __('site.pages.request.optional') }}</em>@endif</span>
    @if($rows)
        <textarea name="{{ $name }}" rows="{{ $rows }}" @if($placeholder) placeholder="{{ $placeholder }}" @endif @if($required) required @endif>{{ old($name) }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name) }}" @if($placeholder) placeholder="{{ $placeholder }}" @endif @if($required) required @endif
            @if($type === 'email') autocomplete="email" @elseif($type === 'tel') autocomplete="tel" dir="ltr" @elseif($name === 'name' || $name === 'full_name' || $name === 'client_name') autocomplete="name" @endif>
    @endif
    @if($hint)<small class="x-field__hint">{{ $hint }}</small>@endif
    @error($name)<small class="x-field__err">{{ $message }}</small>@enderror
</label>
