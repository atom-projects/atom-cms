@props(['name', 'label', 'description' => null, 'type' => 'text', 'value' => null, 'errorBag' => 'default'])

@php
    $masked = $type === 'password';
    $failed = $errors->getBag($errorBag)->has($name);
@endphp

<div class="[&>*+*]:mt-3" @if ($masked) x-data="{ revealed: false }" @endif>
    <label for="{{ $name }}" class="m-0 block px-[3px] text-base leading-[1.4] font-normal text-white">
        {{ $label }}
    </label>

    @if ($description)
        <p class="m-0 px-[3px] leading-[1.4]">{{ $description }}</p>
    @endif

    <div>
        <div class="relative">
            <input
                id="{{ $name }}"
                name="{{ $name }}"
                type="{{ $type }}"
                @if (! $masked) value="{{ $value }}" @endif
                @if ($masked) x-bind:type="revealed ? 'text' : 'password'" @endif
                {{ $attributes->class([
                    'block min-h-0 w-full rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-[5px] text-base leading-[1.2] font-normal text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] placeholder:text-[#888] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none',
                    'pr-[35px]' => $masked,
                    'border-[#f37387]!' => $failed,
                ]) }}
            >

            @if ($masked)
                <button
                    type="button"
                    class="official-sprite absolute top-[12px] right-3 block h-[11px] min-h-0 w-[19px] cursor-pointer border-0 bg-transparent p-0"
                    x-bind:class="revealed ? '[--sprite:-1216px_-1192px] [--sprite-2x:-198px_-183px]' : '[--sprite:-1237px_-1192px] [--sprite-2x:-218px_-183px]'"
                    x-bind:aria-label="revealed ? @js(__('Hide password')) : @js(__('Show password'))"
                    x-bind:aria-pressed="revealed"
                    aria-label="{{ __('Show password') }}"
                    x-on:click="revealed = !revealed"
                ></button>
            @endif
        </div>

        @error($name, $errorBag)
            <p class="m-0 mt-1 px-[3px] text-sm text-[#f37387]">{{ $message }}</p>
        @enderror
    </div>
</div>
