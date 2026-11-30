@props(['icon' => '', 'classes' => ''])

<section class="w-full overflow-hidden rounded-[3px] bg-[#0b6395] {{ $classes }}">
    <header class="bg-[#0e3955] px-3 py-1.5 min-[532px]:px-6">
        <h3 class="font-ubuntu-condensed m-0 text-2xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_#000]">{{ $title }}</h3>

        @if (isset($underTitle) && filled((string) $underTitle))
            <p class="m-0 pb-0.5 text-sm leading-[1.4] text-[#7ecaee]">{{ $underTitle }}</p>
        @endif
    </header>

    <div class="flex h-full flex-col px-3 pt-4 pb-4 leading-[1.4] text-[#cfe8f5] min-[532px]:px-6 [&_a]:text-white">
        {{ $slot }}
    </div>
</section>
