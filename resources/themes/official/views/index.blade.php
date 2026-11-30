@php
    $headline = 'm-0 font-ubuntu-condensed font-normal leading-[1.2] text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]';
    $shadow = 'shadow-[3px_3px_rgba(0,0,0,0.3)]';
    $image = fn ($article): ?string => $article->image === '' ? null : asset('storage/' . $article->image);
    $first = $articles->first();
@endphp

<x-app-layout :title="__('Latest news')">
    @push('title', __('Welcome to the best hotel on the web!'))

    <x-slot:header>
        <x-official.header />
    </x-slot:header>

    <div class="min-[959px]:flex min-[959px]:items-start">
        <section class="w-full min-[959px]:w-[calc(100%-304px)] min-[959px]:pr-6">
            @if ($first)
                <article class="relative mb-6 text-white min-[767px]:h-[300px]">
                    <a href="{{ route('article.show', $first->slug) }}" class="mb-3 block min-[767px]:absolute min-[767px]:m-0 min-[767px]:h-[300px] min-[767px]:w-full min-[767px]:max-w-[759px] min-[767px]:overflow-hidden {{ $shadow }}">
                        <figure class="relative m-0 h-[200px] w-full overflow-hidden min-[767px]:absolute min-[767px]:h-[300px]">
                            @if ($image($first))
                                <img src="{{ $image($first) }}" alt="{{ $first->title }}" class="absolute top-[-50px] right-0 min-[767px]:static min-[767px]:h-full min-[767px]:w-full min-[767px]:object-cover min-[767px]:object-right">
                            @endif
                        </figure>
                    </a>

                    <a href="{{ route('article.show', $first->slug) }}" class="block min-[767px]:relative min-[767px]:m-0 min-[767px]:max-w-[330px] min-[767px]:px-3 min-[767px]:pt-3">
                        <h2 class="{{ $headline }} text-4xl min-[767px]:leading-none">{{ $first->title }}</h2>
                    </a>

                    <aside class="pointer-events-none text-sm leading-[1.4] text-[#999] italic min-[767px]:relative min-[767px]:max-w-[330px] min-[767px]:px-3 min-[767px]:pt-3">
                        <time datetime="{{ $first->created_at?->toIso8601String() }}">{{ $first->created_at?->translatedFormat('M j, Y') }}</time>
                        @if ($first->user)
                            <span class="not-italic"> | </span>
                            <span class="text-white">{{ $first->user->username }}</span>
                        @endif
                    </aside>

                    <p class="pointer-events-none m-0 mt-[0.75em] text-sm leading-[1.4] min-[767px]:relative min-[767px]:mt-0 min-[767px]:max-w-[330px] min-[767px]:px-3 min-[767px]:pt-3">
                        {{ $first->short_story }}
                    </p>
                </article>
            @else
                <p class="m-0 mb-6 leading-[1.4]">{{ __('No published articles') }}</p>
            @endif

            <div class="grid grid-cols-1 gap-6 min-[767px]:grid-cols-2 min-[959px]:grid-cols-1 min-[1199px]:grid-cols-2">
                @foreach ($articles->skip(1) as $article)
                    <article class="relative min-h-[100px] pl-[112px] min-[959px]:min-h-[120px] min-[959px]:pl-[132px]">
                        <a href="{{ route('article.show', $article->slug) }}" class="block">
                            <figure class="absolute top-0 left-0 m-0 size-[100px] overflow-hidden min-[959px]:size-[120px] {{ $shadow }}">
                                @if ($image($article))
                                    <img src="{{ $image($article) }}" alt="{{ $article->title }}" class="absolute inset-0 size-full max-w-none object-cover">
                                @endif
                            </figure>
                        </a>

                        <a href="{{ route('article.show', $article->slug) }}" class="block">
                            <h2 class="{{ $headline }} text-2xl">{{ $article->title }}</h2>
                        </a>

                        <aside class="text-sm leading-[1.4] text-[#999] italic">
                            <time datetime="{{ $article->created_at?->toIso8601String() }}">{{ $article->created_at?->translatedFormat('M j, Y') }}</time>
                            @if ($article->user)
                                <span class="not-italic"> | </span>
                                <span class="text-white">{{ $article->user->username }}</span>
                            @endif
                        </aside>

                        <p class="m-0 mt-[0.75em] text-sm leading-[1.4]">{{ $article->short_story }}</p>
                    </article>
                @endforeach
            </div>

            <div class="mt-6 flow-root">
                <a href="{{ route('article.index') }}" class="font-ubuntu-condensed relative float-right m-0 inline-block pr-[29px] text-right text-xl leading-7 text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)] hover:text-white">
                    {{ __('More news') }}
                    <x-official.sprite class="absolute top-1/2 right-0 -mt-[11px] block h-[22px] w-[23px]" at="-527px -359px" retina="-254px -461px" />
                </a>
            </div>
        </section>

        <div class="mt-6 min-[959px]:mt-0 min-[959px]:w-[304px]">
            <x-official.box :title="__('Safety tips')">
                {{ __('Protect yourself with awareness! Learn how to') }}
                <a href="{{ route('help-center.index') }}">{{ __('stay safe on the internet') }}</a>.
            </x-official.box>

            <x-official.box :title="__('Hotel rules')">
                {{ __('Want to know what keeps :hotel fun and fair? Read the', ['hotel' => setting('hotel_name')]) }}
                <a href="{{ route('help-center.rules.index') }}">{{ __('hotel rules on the Help Center') }}</a>
                {{ __('pages.') }}
            </x-official.box>
        </div>
    </div>

    @if ($photos->isNotEmpty())
        <section class="mt-6">
            <h2 class="font-ubuntu-condensed m-0 mb-3 text-2xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                {{ __('Latest photos') }}
            </h2>

            <div class="grid grid-cols-1 gap-3 min-[532px]:grid-cols-2 min-[767px]:grid-cols-3 min-[1199px]:grid-cols-4">
                @foreach ($photos as $photo)
                    @php
                        $byline = __('Photo by :user', ['user' => $photo->user?->username ?? __('a hotel member')]);
                    @endphp

                    <article class="mx-auto w-full max-w-[282px] border-[3px] border-solid border-[#2685bc] bg-[#0b6395] shadow-[0_1px_2px_rgba(0,0,0,0.3)]">
                        <a href="{{ $photo->url }}" data-fancybox="gallery" data-caption="{{ $byline }}" class="relative block h-[276px] overflow-hidden bg-[#0e3955]">
                            <img src="{{ $photo->url }}" alt="{{ $byline }}" class="size-full object-cover [image-rendering:pixelated]" loading="lazy">

                            @if ($photo->timestamp)
                                <span class="absolute bottom-0 left-0 block w-full bg-black/50 p-1.5 text-sm leading-6 text-white [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                                    <time datetime="{{ $photo->timestamp->toIso8601String() }}">{{ $photo->timestamp->format('n/j/y') }}</time>
                                </span>
                            @endif
                        </a>

                        @if ($photo->user)
                            <a href="{{ route('home.show', $photo->user->username) }}" class="font-ubuntu-condensed flex items-center gap-3 border-t border-solid border-[#2685bc] bg-[rgb(13,115,173)] px-3 py-1.5 text-base text-white hover:text-white">
                                <span class="relative my-1.5 block size-[50px] shrink-0 overflow-hidden rounded-full border-2 border-solid border-[#267b91] bg-[#02353c] shadow-[0_1px_0_2px_rgba(0,0,0,0.3)]">
                                    <x-official.figure :look="$photo->user->look" query="headonly=1" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2" />
                                </span>
                                <span class="truncate">{{ $photo->user->username }}</span>
                            </a>
                        @else
                            <span class="font-ubuntu-condensed flex items-center gap-3 border-t border-solid border-[#2685bc] bg-[rgb(13,115,173)] px-3 py-1.5 text-base text-white">
                                <span class="relative my-1.5 block size-[50px] shrink-0 overflow-hidden rounded-full border-2 border-solid border-[#267b91] bg-[#02353c] shadow-[0_1px_0_2px_rgba(0,0,0,0.3)]"></span>
                                <span class="truncate">{{ __('Unknown') }}</span>
                            </span>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</x-app-layout>
