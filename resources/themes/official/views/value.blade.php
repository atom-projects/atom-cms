<x-app-layout>
    @push('title', __('Rare values'))

    <div class="mb-6 flex flex-wrap items-end justify-between gap-x-6 gap-y-3">
        <h1 class="font-ubuntu-condensed m-0 text-4xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
            {{ $value->name }}
        </h1>

        <x-official.shop.more-link :href="route('values.index')">{{ __('Go back to values') }}</x-official.shop.more-link>
    </div>

    <div class="flex flex-col gap-6 min-[959px]:flex-row-reverse min-[959px]:items-start">
        <aside class="min-[959px]:w-[304px] min-[959px]:shrink-0">
            <x-official.shop.box :title="__('Value')">
                <div class="flex flex-col items-center gap-3 pt-3">
                    <span class="flex size-[120px] items-center justify-center bg-[#0e3955] shadow-[3px_3px_0_rgba(0,0,0,0.3)]">
                        <img class="max-h-[44px] max-w-[44px] scale-200 object-contain [image-rendering:pixelated]" src="{{ sprintf('%s/%s', setting('furniture_icons_path'), $value->furniture_icon) }}" alt="{{ $value->name }}">
                    </span>

                    @if ($value->isLimitedEdition())
                        <span class="flex items-center gap-1.5 text-sm text-white">
                            <img class="size-4 [image-rendering:pixelated]" src="{{ asset('assets/images/icons/ltd.png') }}" alt="">
                            {{ __('Limited edition') }}
                        </span>
                    @endif

                    <x-official.shop.values-prices :rare="$value" class="justify-center" />
                </div>
            </x-official.shop.box>
        </aside>

        <x-official.shop.box :title="__('Owners')" class="min-w-0 flex-1">
            <p class="m-0 leading-[1.4]">
                {{ __('Here is a list of all the owned :value`s', ['value' => $value->name]) }}
            </p>

            @if (count($items))
                <ul class="m-0 mt-3 grid list-none grid-cols-1 gap-x-6 p-0 min-[532px]:grid-cols-2">
                    @foreach ($items as $item)
                        <li class="border-b border-[#0e3955]">
                            <a href="{{ $item['user'] ? route('home.show', $item['user']->username) : route('values.index') }}" class="flex items-center gap-3 py-2 text-white">
                                <span class="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#0e3955]">
                                    @if ($item['user'])
                                        <x-official.figure :look="$item['user']->look" query="headonly=1&direction=2&head_direction=2" />
                                    @endif
                                </span>

                                <span class="min-w-0 flex-1 truncate">
                                    {{ $item['user']?->username ?? __('Unknown member') }}
                                </span>

                                <span class="flex shrink-0 items-center gap-1.5 bg-[#ffb900] py-0.5 pr-3 pl-1.5 text-sm leading-[1.4] text-black">
                                    <img class="h-3.5 w-auto [image-rendering:pixelated]" src="{{ asset('assets/images/icons/amount.png') }}" alt="">
                                    {{ $item['item_count'] ?? 0 }} {{ __('owned') }}
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="m-0 mt-3 leading-[1.4] text-white">
                    {{ __('No owners found.') }}
                </p>
            @endif
        </x-official.shop.box>
    </div>
</x-app-layout>
