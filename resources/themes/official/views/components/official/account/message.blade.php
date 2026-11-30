@props(['icon', 'title'])

@php
    $icons = [
        'exclamation' => ['top-[2.5px] left-5 h-[45px] w-[10px]', '-1200px -594px', '-495px -316px'],
        '2fa-on' => ['-top-[3px] -left-px h-[56px] w-[52px]', '-586px -1016px', '-106px -131px'],
        '2fa-off' => ['-top-[3px] -left-px h-[56px] w-[52px]', '-532px -1016px', '-106px -74px'],
    ];
    [$size, $at, $retina] = $icons[$icon];
@endphp

<section class="mb-6 overflow-hidden rounded-[3px] bg-[#103960] px-3 py-6 min-[532px]:px-6">
    <div class="relative min-h-[50px] pl-[62px] min-[532px]:pl-[74px]">
        <span class="absolute top-0 left-0 block size-[50px] rounded-full bg-white shadow-[0_3px_0_1px_rgba(0,0,0,0.3)]" aria-hidden="true"></span>

        <x-official.sprite class="absolute block {{ $size }}" :at="$at" :retina="$retina" />

        <h2 class="font-ubuntu-condensed m-0 mb-3 text-2xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
            {{ $title }}
        </h2>

        <div class="[&_a]:text-white [&>*+*]:mt-3">
            {{ $slot }}
        </div>
    </div>
</section>
