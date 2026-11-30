@props(['label', 'name', 'type' => 'text', 'description' => null, 'value' => null])

@php
    $id = 'field-' . $name;
    $masked = $type === 'password';
@endphp

<div class="[&>*+*]:mt-3" @if ($masked) x-data="{ revealed: false }" @endif>
    <label for="{{ $id }}" class="m-0 block px-[3px] text-base leading-[1.4] font-normal text-white">{{ $label }}</label>

    @if ($description)
        <p class="m-0 px-[3px] leading-[1.4]">{{ $description }}</p>
    @endif

    <div class="relative">
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if ($masked) x-bind:type="revealed ? 'text' : 'password'" @endif
            @if ($value !== null) value="{{ $value }}" @endif
            {{ $attributes->class([
                'block min-h-0 w-full rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-[5px] text-base leading-[1.2] font-normal text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] placeholder:text-[#888] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none',
                'pr-[35px]' => $masked,
                'border-[#f37387]!' => $errors->has($name),
            ]) }}
        >

        @if ($masked)
            <button
                type="button"
                class="official-sprite absolute top-[12px] right-3 block h-[11px] min-h-0 w-[19px] cursor-pointer rounded-none border-0 bg-transparent p-0 [--sprite:-1237px_-1192px] [--sprite-2x:-218px_-183px]"
                x-bind:class="revealed ? '[--sprite:-1216px_-1192px]! [--sprite-2x:-198px_-183px]!' : ''"
                x-bind:aria-label="revealed ? @js(__('Hide password')) : @js(__('Show password'))"
                x-bind:aria-pressed="revealed"
                aria-label="{{ __('Show password') }}"
                x-on:click="revealed = !revealed"
            ></button>
        @endif
    </div>

    @error($name)
        <p class="m-0 px-[3px] text-sm text-[#f37387]">{{ $message }}</p>
    @enderror
</div>
