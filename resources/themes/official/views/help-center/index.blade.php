@php
    $articles = $categories->where('small_box', false);
    $boxes = $categories->where('small_box', true);
    $openTickets = auth()->user()->tickets()->where('open', true)->latest('id')->get();
    $imageUrl = fn (string $image): string => str_starts_with($image, '/') || preg_match('#^https?://#', $image)
        ? $image
        : asset('/assets/images/help-center/' . $image);
@endphp

<x-app-layout>
    @push('title', __('Help center'))

    <x-official.help.columns>
        <x-official.help.heading>{{ __('Help center') }}</x-official.help.heading>

        <p class="m-0 mb-6 leading-[1.4]">
            {{ __('Stuck, unsure or worried about something in :hotel? Most answers are right here. If you still need a hand, send our staff a ticket and we will get back to you.', ['hotel' => setting('hotel_name')]) }}
        </p>

        @foreach ($articles as $category)
            @unless ($loop->first)
                <x-official.help.divider />
            @endunless

            <section class="flow-root">
                <h2 class="font-ubuntu-condensed m-0 mb-3 text-2xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                    {{ $category->name }}
                </h2>

                @if ($category->image_url)
                    <img class="mx-auto mb-3 block max-w-full min-[532px]:float-right min-[532px]:mb-3 min-[532px]:ml-6 min-[532px]:max-w-[40%]" src="{{ $imageUrl($category->image_url) }}" alt="">
                @endif

                <x-official.help.prose>{!! $category->content !!}</x-official.help.prose>

                @if ($category->button_url)
                    <x-official.help.button :href="$category->button_url" class="mt-4">
                        {{ $category->button_text ?: __('Read more') }}
                    </x-official.help.button>
                @endif
            </section>
        @endforeach

        @if ($categories->isEmpty())
            <p class="m-0 leading-[1.4]">{{ __('There are no help topics yet. You can still send us a ticket.') }}</p>
        @endif

        <x-slot:aside>
            <x-official.help.open-tickets :tickets="$openTickets" />

            @foreach ($boxes as $category)
                <x-official.box :title="$category->name" x-data="{ expanded: false }">
                    <x-official.help.prose id="help-box-{{ $category->id }}" x-bind:class="{ 'line-clamp-5': ! expanded }" class="line-clamp-5">
                        {!! $category->content !!}
                    </x-official.help.prose>

                    <button
                        type="button"
                        class="m-0 block cursor-pointer border-0 bg-transparent p-0 text-left text-base leading-[1.4] font-normal text-white hover:underline"
                        aria-controls="help-box-{{ $category->id }}"
                        x-bind:aria-expanded="expanded"
                        x-on:click="expanded = ! expanded"
                        x-text="expanded ? @js(__('Show less')) : @js(__('Read more'))"
                    >
                        {{ __('Read more') }}
                    </button>

                    @if ($category->button_url)
                        <a href="{{ $category->button_url }}" class="block text-white hover:text-white hover:underline">
                            {{ $category->button_text ?: __('Read more') }}
                        </a>
                    @endif
                </x-official.box>
            @endforeach

            <x-official.box :title="__('Hotel rules')">
                <p class="m-0 leading-[1.4]">
                    {{ __('Not sure what is allowed? The :hotel Way explains how we keep the hotel safe and fun for everyone.', ['hotel' => setting('hotel_name')]) }}
                </p>

                <a href="{{ route('help-center.rules.index') }}" class="text-white hover:text-white hover:underline">
                    {{ __('Read the hotel rules') }}
                </a>
            </x-official.box>
        </x-slot:aside>
    </x-official.help.columns>
</x-app-layout>
