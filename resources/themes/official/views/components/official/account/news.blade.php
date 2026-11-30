@props(['articles'])

@php
    $shadow = 'shadow-[3px_3px_rgba(0,0,0,0.3)]';
    $title = 'm-0 font-ubuntu-condensed font-normal leading-[1.2] text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]';
    $image = fn ($article) => filled($article->image) ? asset('storage/' . $article->image) : null;
    $first = $articles->first();
@endphp

<section>
    @if ($first)
        <article class="relative mb-6 text-white min-[767px]:h-[300px]">
            <a href="{{ route('article.show', $first->slug) }}" class="{{ $shadow }} mb-3 block min-[767px]:absolute min-[767px]:m-0 min-[767px]:h-[300px] min-[767px]:w-full min-[767px]:max-w-[759px] min-[767px]:overflow-hidden">
                <figure class="relative m-0 h-[200px] w-full overflow-hidden min-[767px]:absolute min-[767px]:h-[300px]">
                    @if ($image($first))
                        <img src="{{ $image($first) }}" alt="{{ $first->title }}" class="absolute top-[-50px] right-0 min-[767px]:static min-[767px]:h-full min-[767px]:w-full min-[767px]:object-cover min-[767px]:object-right">
                    @endif
                </figure>
            </a>

            <a href="{{ route('article.show', $first->slug) }}" class="block min-[767px]:relative min-[767px]:m-0 min-[767px]:max-w-[330px] min-[767px]:px-3 min-[767px]:pt-3">
                <h2 class="{{ $title }} text-4xl min-[767px]:leading-none">{{ $first->title }}</h2>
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
    @endif

    <div class="grid grid-cols-1 gap-6 min-[767px]:grid-cols-2 min-[959px]:grid-cols-1 min-[1199px]:grid-cols-2">
        @foreach ($articles->skip(1) as $article)
            <article class="relative min-h-[100px] pl-[112px] min-[959px]:min-h-[120px] min-[959px]:pl-[132px]">
                <a href="{{ route('article.show', $article->slug) }}" class="block">
                    <figure class="{{ $shadow }} absolute top-0 left-0 m-0 size-[100px] overflow-hidden min-[959px]:size-[120px]">
                        @if ($image($article))
                            <img src="{{ $image($article) }}" alt="{{ $article->title }}" class="absolute inset-0 size-full max-w-none object-cover">
                        @endif
                    </figure>
                </a>

                <a href="{{ route('article.show', $article->slug) }}" class="block">
                    <h2 class="{{ $title }} text-2xl">{{ $article->title }}</h2>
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
        <a
            href="{{ route('article.index') }}"
            class="font-ubuntu-condensed relative float-right m-0 inline-block pr-[29px] text-right text-xl leading-7 text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)] hover:text-white"
        >
            {{ __('More news') }}
            <x-official.sprite class="absolute top-1/2 right-0 -mt-[11px] block h-[22px] w-[23px]" at="-527px -359px" retina="-254px -461px" />
        </a>
    </div>
</section>
