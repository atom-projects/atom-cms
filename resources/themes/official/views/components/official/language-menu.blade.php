@props(['list' => false])

@php
    // Each language is shown in its own language, so visitors can find theirs on any page.
    $names = [
        'en' => 'English', 'da' => 'Dansk', 'fi' => 'Suomi', 'de' => 'Deutsch', 'fr' => 'Français', 'tr' => 'Türkçe',
        'se' => 'Svenska', 'nl' => 'Nederlands', 'br' => 'Português (Brasil)', 'it' => 'Italiano', 'es' => 'Español', 'no' => 'Norsk',
    ];

    $languages = \App\Models\Miscellaneous\WebsiteLanguage::query()->get(['language', 'country_code'])
        ->mapWithKeys(fn ($language) => [$language->country_code => $names[$language->country_code] ?? $language->language]);
@endphp

@if ($languages->count() > 1 && $list)
    <ul {{ $attributes->class(['m-0 list-none p-0']) }} aria-label="{{ __('Language') }}">
        @foreach ($languages as $code => $name)
            @php($active = $code === app()->getLocale())
            <li>
                <a
                    href="{{ route('language.select', $code) }}"
                    lang="{{ ['se' => 'sv', 'br' => 'pt-BR'][$code] ?? $code }}"
                    @if ($active) aria-current="true" @endif
                    @class([
                        'font-ubuntu-condensed flex items-center gap-3 px-5 py-2 text-base leading-[22px] uppercase hover:bg-black/5',
                        'text-[#09c]' => $active,
                        'text-[#036]' => ! $active,
                    ])
                >
                    <img src="/assets/images/icons/flags/{{ $code }}.png" alt="" class="block h-auto shrink-0">
                    {{ $name }}
                </a>
            </li>
        @endforeach
    </ul>
@elseif ($languages->count() > 1)
    <div
        {{ $attributes->class(['relative']) }}
        x-data="{ open: false }"
        x-on:click.outside="open = false"
        x-on:keydown.escape="open = false; $refs.button.focus()"
    >
        <button
            type="button"
            x-ref="button"
            class="group font-ubuntu-condensed flex cursor-pointer items-center gap-1.5 border-0 bg-transparent p-0 text-xs leading-[1.4] text-[#036] uppercase hover:text-[#999] min-[1199px]:text-xl"
            aria-haspopup="true"
            aria-expanded="false"
            :aria-expanded="open"
            aria-controls="official-language-menu"
            aria-label="{{ __('Language') }}: {{ $languages[app()->getLocale()] ?? strtoupper(app()->getLocale()) }}"
            x-on:click="open = !open"
        >
            <img src="/assets/images/icons/flags/{{ app()->getLocale() }}.png" alt="" class="block h-auto">
            <span class="hidden min-[1199px]:inline">{{ $languages[app()->getLocale()] ?? '' }}</span>
            <svg class="size-4 transition-transform duration-200" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 0 1 1.414 0L10 10.586l3.293-3.293a1 1 0 1 1 1.414 1.414l-4 4a1 1 0 0 1-1.414 0l-4-4a1 1 0 0 1 0-1.414Z" clip-rule="evenodd" />
            </svg>
        </button>

        <ul
            id="official-language-menu"
            x-show="open"
            x-cloak
            x-transition.opacity.duration.150ms
            aria-label="{{ __('Language') }}"
            class="absolute top-[calc(100%+10px)] right-0 z-[300] m-0 max-h-[70vh] w-max min-w-[190px] list-none overflow-y-auto rounded-[10px] bg-black/90 p-2 shadow-[0_2px_6px_rgba(0,0,0,0.4)]"
        >
            @foreach ($languages as $code => $name)
                @php($active = $code === app()->getLocale())
                <li>
                    <a
                        href="{{ route('language.select', $code) }}"
                        lang="{{ ['se' => 'sv', 'br' => 'pt-BR'][$code] ?? $code }}"
                        @if ($active) aria-current="true" @endif
                        @class([
                            'font-ubuntu-condensed flex items-center gap-2.5 rounded-[5px] px-3 py-1.5 text-base leading-[22px] uppercase hover:bg-white/10',
                            'text-[#ffea00]' => $active,
                            'text-white' => ! $active,
                        ])
                    >
                        <img src="/assets/images/icons/flags/{{ $code }}.png" alt="" class="block h-auto shrink-0">
                        {{ $name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endif
