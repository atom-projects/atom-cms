@php
    $user = auth()->user();

    $icons = [
        'profile' => ['-375px -334px', '-249px -508px', '-376px -192px', '-211px -508px', 'h-5 w-[18px] -mt-2.5'],
        'settings' => ['-392px -612px', '-306px -508px', '-352px -612px', '-178px -168px', 'size-[18px] -mt-[9px]'],
        'help' => ['-272px -612px', '-488px -297px', '-232px -612px', '-450px -297px', 'size-[18px] -mt-[9px]'],
        'logout' => ['-332px -612px', '-159px -168px', '-292px -612px', '-159px -111px', 'size-[18px] -mt-[9px]'],
    ];

    $links = array_filter([
        [__('View my public profile'), route('home.show', $user->username), 'profile', false],
        [__('Settings'), route('settings.account.show'), 'settings', false],
        [__('Badge drawer'), route('draw-badge'), 'profile', false],
        hasPermission('generate_logo') ? [__('Logo generator'), route('logo-generator.index'), 'settings', false] : null,
        hasPermission('housekeeping_access') ? [__('Housekeeping'), \App\Support\WebsiteSettingRules::housekeepingUrl(), 'settings', true] : null,
        [__('Help'), route('help-center.index'), 'help', false],
    ]);

    $link = 'group font-ubuntu-condensed relative block w-full cursor-pointer border-0 bg-transparent py-1.5 pr-0 pl-6 text-left text-base leading-[22px] font-normal text-white uppercase hover:text-[#999] active:text-[#09c]';
    $sprite = 'official-sprite absolute top-1/2 left-0 block [--sprite:var(--icon)] [--sprite-2x:var(--icon-2x)] group-hover:[--sprite:var(--icon-hover)] group-hover:[--sprite-2x:var(--icon-hover-2x)]';
    $style = fn (string $icon): string => "--icon: {$icons[$icon][0]}; --icon-2x: {$icons[$icon][1]}; --icon-hover: {$icons[$icon][2]}; --icon-hover-2x: {$icons[$icon][3]}";
@endphp

<div
    class="relative -mr-3 ml-auto w-[190px] self-start min-[532px]:w-[240px]"
    x-data="{ open: false }"
    x-on:click.outside="open = false"
    x-on:keydown.escape="open = false"
>
    <div class="absolute top-0 left-0 z-[201] w-full px-3 min-[532px]:px-6">
        <button
            type="button"
            class="relative flex h-[70px] w-full cursor-pointer items-center justify-start border-0 bg-transparent p-0 text-white"
            :aria-expanded="open"
            aria-expanded="false"
            aria-label="{{ __('Open the menu for :name', ['name' => $user->username]) }}"
            x-on:click="open = !open"
        >
            <span class="font-ubuntu-condensed block w-[145px] rounded-[3px] border-2 border-solid border-[#267b91] bg-[#02353c] py-[5px] pr-[39px] pl-3 text-base leading-[1.4] text-white uppercase shadow-[0_1px_0_2px_rgba(0,0,0,0.3)] min-[532px]:w-[171px]">
                <span class="relative block truncate pl-6 text-right leading-[22px] normal-case">
                    <x-official.sprite class="absolute top-1/2 left-0 -mt-[9px] block size-[18px] transition-transform duration-300" x-bind:class="{ 'rotate-180': open }" at="-212px -612px" retina="-431px -297px" />
                    {{ $user->username }}
                </span>
            </span>

            <span class="absolute top-[3px] -right-1.5 block before:absolute before:top-1.5 before:left-0 before:size-[46px] before:rounded-full before:border-2 before:border-solid before:border-[#267b91] before:bg-[#02353c] before:shadow-[0_1px_0_2px_rgba(0,0,0,0.3)] before:content-['']">
                <img
                    src="{{ setting('avatar_imager') }}{{ $user->look }}&headonly=1&size=m&direction=2&head_direction=2"
                    alt=""
                    class="relative block h-[62px] w-[54px]"
                >
            </span>
        </button>
    </div>

    <ul
        aria-label="{{ __('Account menu') }}"
        class="pointer-events-none absolute top-0 z-[200] m-0 max-h-0 w-full list-none overflow-hidden rounded-[10px] bg-black/90 p-0 opacity-0 transition-[max-height,opacity] duration-200 ease-out"
        :class="{ 'pointer-events-auto! max-h-[400px]! opacity-100!': open }"
    >
        @foreach ($links as [$label, $href, $icon, $external])
            <li class="px-3 pt-px first:pt-[70px] min-[532px]:px-6">
                <a href="{{ $href }}" @if ($external) target="_blank" rel="noopener" @endif class="{{ $link }}">
                    <span class="{{ $sprite }} {{ $icons[$icon][4] }}" style="{{ $style($icon) }}" aria-hidden="true"></span>
                    {{ $label }}
                </a>
            </li>
        @endforeach

        <li class="px-3 pt-px pb-3 min-[532px]:px-6">
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf

                <button type="submit" class="{{ $link }}">
                    <span class="{{ $sprite }} {{ $icons['logout'][4] }}" style="{{ $style('logout') }}" aria-hidden="true"></span>
                    {{ __('Logout') }}
                </button>
            </form>
        </li>
    </ul>
</div>
