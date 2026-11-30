@props(['for', 'info' => ''])

<div class="mb-1.5">
    <label class="block text-base font-bold text-white" for="{{ $for }}">
        {{ $slot }}
    </label>

    @if (filled((string) $info))
        <p class="m-0 text-sm text-[#7ecaee]">
            {{ $info }}
        </p>
    @endif
</div>
