@props(['rare'])

<li class="flex flex-wrap items-center gap-x-4 gap-y-2 border-b border-[#0e3955] py-3 last:border-b-0">
    <span class="flex size-[58px] shrink-0 items-center justify-center bg-[#0e3955] shadow-[3px_3px_0_rgba(0,0,0,0.3)]">
        <img class="max-h-[44px] max-w-[44px] object-contain [image-rendering:pixelated]" src="{{ sprintf('%s/%s', setting('furniture_icons_path'), $rare->furniture_icon) }}" alt="{{ $rare->name }}">
    </span>

    <span class="flex min-w-0 flex-1 basis-[160px] items-center gap-1.5">
        @if ($rare->item_id)
            <a href="{{ route('values.value', $rare) }}" class="truncate text-white underline-offset-2 hover:underline">{{ $rare->name }}</a>
        @else
            <span class="truncate text-white">{{ $rare->name }}</span>
        @endif

        @if ($rare->isLimitedEdition())
            <img class="size-4 shrink-0 [image-rendering:pixelated]" src="{{ asset('assets/images/icons/ltd.png') }}" alt="{{ __('Limited edition') }}" title="{{ __('Limited edition') }}">
        @endif
    </span>

    <x-official.shop.values-prices :rare="$rare" />
</li>
