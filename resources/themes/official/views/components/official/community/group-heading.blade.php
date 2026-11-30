@props(['name' => null, 'description' => null, 'badge' => null, 'color' => null, 'tag' => 'h2'])

<header {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    @if (filled($badge))
        <span
            x-data="{ missing: false }"
            x-show="! missing"
            class="grid size-[54px] shrink-0 place-items-center rounded-full border-2 border-solid border-[#267b91] shadow-[0_1px_0_2px_rgba(0,0,0,0.3)]"
            style="background-color: {{ $color ?: '#02353c' }}"
        >
            <img
                src="{{ asset(sprintf('%s/%s.gif', setting('badges_path'), $badge)) }}"
                alt=""
                class="[image-rendering:pixelated]"
                x-init="if ($el.complete && ! $el.naturalWidth) missing = true"
                x-on:error="missing = true"
            >
        </span>
    @endif

    <div class="min-w-0">
        <{{ $tag }} class="font-ubuntu-condensed m-0 flex flex-wrap items-center gap-x-3 gap-y-1 text-2xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
            {{ $name }}
            {{ $slot }}
        </{{ $tag }}>

        @if (filled($description))
            <p class="m-0 text-sm leading-[1.4]">{{ $description }}</p>
        @endif
    </div>
</header>
