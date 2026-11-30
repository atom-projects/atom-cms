@props(['open'])

<span {{ $attributes->class(['inline-block rounded-[3px] px-2 py-0.5 text-xs leading-[1.4] whitespace-nowrap text-white uppercase', $open ? 'bg-[#00813e]' : 'bg-[#406180]']) }}>
    {{ $open ? __('Open') : __('Closed') }}
</span>
