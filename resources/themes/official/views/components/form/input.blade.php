@props(['errorBag' => '', 'classes' => '', 'name', 'type' => 'text', 'value' => '', 'placeholder' => '', 'required' => true, 'autofocus' => false, 'readonly' => false])

<input
    {{ $attributes->class([
        $classes,
        'block min-h-0 w-full rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-[5px] text-base leading-[1.2] font-normal text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] placeholder:text-[#888] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none read-only:opacity-70',
        'border-[#f37387]!' => $errors->getBag($errorBag ?: 'default')->has($name),
    ]) }}
    id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $value }}"
    autocomplete="{{ $name }}" placeholder="{{ $placeholder }}"
    @if ($autofocus) autofocus @endif
    @if ($readonly) readonly @endif>

@error($name, $errorBag)
    <p class="mt-1 text-sm text-[#f37387]">
        {{ $message }}
    </p>
@enderror
