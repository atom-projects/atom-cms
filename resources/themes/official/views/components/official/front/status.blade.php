@props(['title', 'image', 'circle' => false])

<section {{ $attributes->class('mx-auto max-w-[840px] pt-3 pb-6 text-center') }}>
    @if ($circle)
        <div class="relative mx-auto mb-3 h-[118px] w-[100px]">
            <span class="absolute inset-x-0 bottom-0 block size-[100px] rounded-full border-4 border-solid border-white bg-[#c7e2ee] shadow-[0_3px_0_1px_rgba(0,0,0,0.3)]" aria-hidden="true"></span>

            <span class="absolute inset-x-1 top-0 bottom-1 overflow-hidden rounded-b-[46px]">
                <img src="{{ $image }}" alt="" class="mx-auto block max-w-none [image-rendering:pixelated]">
            </span>
        </div>
    @else
        <img src="{{ $image }}" alt="" class="mx-auto mb-3 block [image-rendering:pixelated]">
    @endif

    <h1 class="font-ubuntu-condensed m-0 mb-3 text-2xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
        {{ $title }}
    </h1>

    <div class="leading-[1.4] [&_a]:text-white [&>*+*]:mt-3">
        {{ $slot }}
    </div>
</section>
