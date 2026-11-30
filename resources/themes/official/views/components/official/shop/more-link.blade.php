@props(['href'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'font-ubuntu-condensed relative inline-block pr-[29px] text-xl leading-7 text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)] hover:text-white']) }}>
    {{ $slot }}
    <x-official.sprite at="-527px -359px" retina="-254px -461px" class="absolute top-1/2 right-0 -mt-[11px] block h-[22px] w-[23px]" />
</a>
