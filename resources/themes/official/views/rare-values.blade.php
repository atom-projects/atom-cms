@php
    $single = $categories instanceof \App\Models\Community\RareValue\WebsiteRareValueCategory;
    $list = $single ? collect([$categories]) : $categories->filter(fn ($category): bool => $category->furniture->isNotEmpty());
    $activeId = $single ? $categories->id : null;
    $searchTerm = request()->routeIs('values.search') ? (string) request()->input('search') : '';
    $navLink = 'block border-b border-[#0e3955] py-2 text-white last:border-b-0 hover:underline';
@endphp

<x-app-layout>
    @push('title', __('Rare values'))

    <x-official.heading>{{ __('Rare values') }}</x-official.heading>

    <p class="m-0 mb-6 max-w-[760px] leading-[1.4]">
        {{ __('Get an overview of all of the rares on :hotel. Check what a rare is worth before you trade it.', ['hotel' => setting('hotel_name')]) }}
    </p>

    <div class="grid grid-cols-1 gap-6 min-[959px]:grid-cols-[minmax(0,1fr)_304px] min-[959px]:grid-rows-[auto_auto_1fr]">
        <x-official.shop.box :title="__('Search')" class="min-[959px]:col-start-2 min-[959px]:row-start-1">
            <form action="{{ route('values.search') }}" method="POST" class="flex flex-col gap-3">
                @csrf

                <x-form.input name="search" :value="old('search', $searchTerm)" :placeholder="__('Search for a rare')" aria-label="{{ __('Search for a rare') }}" maxlength="255" />

                @if (setting('google_recaptcha_enabled') || setting('cloudflare_turnstile_enabled') === '1')
                    <x-site-captchas classes="mt-0" />
                @endif

                <x-form.primary-button>
                    {{ __('Search') }}
                </x-form.primary-button>
            </form>
        </x-official.shop.box>

        <div class="flex animate-[official-swap_220ms_ease-out] flex-col gap-6 motion-reduce:animate-none min-[959px]:col-start-1 min-[959px]:row-span-3 min-[959px]:row-start-1">
            @forelse ($list as $category)
                <x-official.shop.box :title="$category->name">
                    <p class="m-0 text-sm leading-[1.4]">
                        {{ __('All the :category rares', ['category' => $category->name]) }}
                    </p>

                    @if ($category->furniture->isNotEmpty())
                        <ul class="m-0 mt-3 list-none p-0">
                            @foreach ($category->furniture as $rare)
                                <x-official.shop.values-row :rare="$rare" />
                            @endforeach
                        </ul>
                    @else
                        <p class="m-0 pt-3 leading-[1.4] text-white">
                            {{ __('No rares are listed in this category yet.') }}
                        </p>
                    @endif
                </x-official.shop.box>
            @empty
                <section class="rounded-[3px] bg-[#103960] p-3 text-center min-[532px]:p-6">
                    <p class="m-0 text-xl leading-[1.4] text-white">
                        {{ __('We currently have no rares listed here') }}
                    </p>

                    <p class="m-0 mt-1.5 leading-[1.4]">
                        {{ __('The hotel team adds values here. Check back soon!') }}
                    </p>
                </section>
            @endforelse
        </div>

        <x-official.shop.box :title="__('Rare categories')" class="min-[959px]:col-start-2 min-[959px]:row-start-2">
            <nav aria-label="{{ __('Rare categories') }}">
                <a href="{{ route('values.index') }}" @class([$navLink, 'underline' => $activeId === null && $searchTerm === ''])>
                    {{ __('All values') }}
                </a>

                @foreach ($categoriesNav as $category)
                    <a href="{{ route('values.category', $category->id) }}" @class([$navLink, 'underline' => $activeId === $category->id])>
                        {{ $category->name }}
                    </a>
                @endforeach
            </nav>
        </x-official.shop.box>
    </div>
</x-app-layout>
