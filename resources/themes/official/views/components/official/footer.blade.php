@php
    $links = [
        [__('Help center'), route('help-center.index')],
        [__('Hotel rules'), route('help-center.rules.index')],
        [__('News'), route('article.index')],
        [__('Leaderboard'), route('leaderboard.index')],
        [__('Shop'), route('shop.index')],
    ];

    $languages = \App\Models\Miscellaneous\WebsiteLanguage::query()->get(['language', 'country_code']);
@endphp

<footer class="block bg-[#001726] py-3">
    <div class="mx-auto max-w-[1200px] px-3">
        <div class="relative text-center min-[767px]:pt-3 min-[767px]:pr-[87px] min-[767px]:pl-3 min-[767px]:text-left">
            <ul class="m-0 block list-none p-0">
                @foreach ($links as [$label, $href])
                    <li class="inline text-sm leading-[1.4] text-[#a1b5c8] after:mx-3 after:inline-block after:content-['⁄'] last:after:hidden">
                        <a href="{{ $href }}" class="whitespace-nowrap text-inherit hover:text-inherit">{{ $label }}</a>
                    </li>
                @endforeach
            </ul>

            @if ($languages->count() > 1)
                <ul aria-label="{{ __('Language') }}" class="m-0 mt-[0.75em] flex list-none flex-wrap justify-center gap-2 p-0 min-[767px]:justify-start">
                    @foreach ($languages as $language)
                        @php($current = $language->country_code === app()->getLocale())
                        <li>
                            <a
                                href="{{ route('language.select', $language->country_code) }}"
                                title="{{ $language->language }}"
                                @if ($current) aria-current="true" @endif
                                @class(['flex rounded-[2px] p-[3px]', 'bg-[#1e4a6b]' => $current, 'opacity-60 hover:opacity-100' => ! $current])
                            >
                                <img src="/assets/images/icons/flags/{{ $language->country_code }}.png" alt="" class="block h-auto">
                                <span class="sr-only">{{ $language->language }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="m-0 mt-[0.75em] text-xs leading-[1.4] text-[#425c73]">
                <button
                    type="button"
                    x-data
                    x-on:click="$dispatch('open-modal', 'atom-credits')"
                    class="m-0 inline cursor-pointer border-0 bg-transparent p-0 text-left text-xs leading-[1.4] text-[#425c73] hover:text-[#a1b5c8]"
                >
                    &copy; {{ date('Y') }} {{ setting('hotel_name') }} {{ __('is a not for profit educational project & is in no way affiliated with Sulake Corporation Oy.') }}
                </button>
            </div>
        </div>
    </div>
</footer>

<x-footer-credits />
