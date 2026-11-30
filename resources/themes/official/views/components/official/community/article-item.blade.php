@props(['article'])

@php
    $link = route('article.show', $article->slug);
@endphp

<article class="relative my-6 min-h-[100px] pl-[112px] first:mt-0 min-[959px]:min-h-[120px] min-[959px]:pl-[132px]">
    <a
        href="{{ $link }}"
        class="absolute top-0 left-0 block size-[100px] overflow-hidden bg-[#0b6395] shadow-[3px_3px_rgba(0,0,0,0.3)] min-[959px]:size-[120px]"
        tabindex="-1"
        aria-hidden="true"
    >
        @if ($article->image)
            <img src="{{ asset('storage/' . $article->image) }}" alt="" class="size-full max-w-none object-cover">
        @endif
    </a>

    <a href="{{ $link }}" class="block">
        <h2 class="font-ubuntu-condensed m-0 text-2xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
            {{ $article->title }}
        </h2>
    </a>

    <p class="m-0 text-sm leading-[1.4] text-[#999] italic">
        <x-official.community.date :value="$article->created_at" />
        @if ($article->user)
            @if ($article->created_at)
                <span class="not-italic"> | </span>
            @endif
            <a href="{{ route('home.show', $article->user->username) }}" class="text-white">{{ $article->user->username }}</a>
        @endif
    </p>

    <p class="m-0 mt-[0.75em] text-sm leading-[1.4]">{{ $article->short_story }}</p>
</article>
