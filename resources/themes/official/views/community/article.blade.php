@php
    $image = $article->image ? asset('storage/' . $article->image) : null;
    $author = $article->user;
@endphp

<x-app-layout>
    @push('title', $article->title)
    @push('meta_description', $article->short_story)
    @push('meta_image', asset('storage/' . $article->image))

    <div class="min-[959px]:flex min-[959px]:items-start">
        <div class="w-full min-[959px]:w-[calc(100%-304px)] min-[959px]:pr-6">
            <header class="relative h-[170px] overflow-hidden bg-[#0e3955] text-white shadow-[3px_3px_rgba(0,0,0,0.3)] min-[767px]:h-[210px]">
                @if ($image)
                    <img src="{{ $image }}" alt="" class="absolute inset-0 size-full max-w-none object-cover object-right">
                @endif
                <span class="absolute inset-0 bg-[linear-gradient(90deg,rgba(14,57,85,0.95),rgba(14,57,85,0.7)_45%,transparent_75%)]" aria-hidden="true"></span>

                <div class="absolute inset-x-0 top-0 max-w-[480px] p-4 min-[767px]:p-5">
                    <h1 class="font-ubuntu-condensed m-0 line-clamp-2 text-3xl leading-[1.05] font-normal break-words text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)] min-[767px]:text-4xl">
                        {{ $article->title }}
                    </h1>

                    @if (filled($article->short_story))
                        <p class="m-0 mt-1.5 mb-2 line-clamp-2 text-sm leading-[1.4] text-white/70 min-[767px]:text-base">
                            {{ $article->short_story }}
                        </p>
                    @endif

                    <p class="m-0 text-sm leading-[1.4] text-[#999] italic">
                        <x-official.community.date :value="$article->created_at" />
                        @if ($author)
                            @if ($article->created_at)
                                <span class="not-italic"> | </span>
                            @endif
                            <a href="{{ route('home.show', $author->username) }}" class="text-white">{{ $author->username }}</a>
                        @endif
                    </p>
                </div>
            </header>

            <article class="mt-5">
                <div
                    id="article-content"
                    class="rounded-[3px] bg-[#0e3955]/75 px-5 py-5 text-[17px] leading-[1.7]! text-[#e8f3fa] min-[767px]:px-8 min-[767px]:py-7 [&_:is(h2,h3,h4)]:font-ubuntu-condensed [&_:is(h2,h3,h4)]:mt-7! [&_:is(h2,h3,h4)]:mb-2! [&_:is(h2,h3,h4)]:leading-[1.2] [&_:is(h2,h3,h4)]:font-normal [&_:is(h2,h3,h4)]:text-white [&_:is(h2,h3,h4)]:uppercase [&_:is(p,ul,ol)]:mb-4! [&_:is(p,ul,ol)]:max-w-[68ch] [&>*:first-child]:mt-0! [&>*:last-child]:mb-0! [&_a]:text-[#7ecaee]! [&_a]:underline! [&_a]:decoration-[#7ecaee]/50! [&_a]:underline-offset-2 [&_a:hover]:text-white! [&_h2]:text-[26px] [&_h3]:text-[22px] [&_h4]:text-lg [&_li]:mb-1 [&_ol]:list-decimal [&_ol]:pl-6 [&_p:empty]:hidden [&_p:has(>br:only-child)]:hidden [&_strong]:font-bold [&_strong]:text-white [&_ul]:list-disc [&_ul]:pl-6 [&_li::marker]:text-[#7ecaee] [&_img]:max-w-full [&_img]:h-auto"
                >
                    {!! $article->full_story !!}
                </div>

                <div class="mt-6">
                    <livewire:article-reactions :article="$article" :key="'reactions-' . $article->id" />
                </div>

                <livewire:article-comments :article="$article" :key="$article->id" />
            </article>
        </div>

        <div class="mt-6 min-[959px]:mt-0 min-[959px]:w-[304px]">
            @if ($author)
                <x-official.box :title="__('Written by')">
                    <a href="{{ route('home.show', $author->username) }}" class="group flex items-center gap-3 text-white hover:text-white">
                        <x-official.community.person :user="$author" />

                        <span class="min-w-0">
                            <strong class="font-ubuntu-condensed block truncate text-xl leading-[1.2] font-normal group-hover:underline">
                                {{ $author->username }}
                            </strong>
                            @if (filled($author->permission?->rank_name))
                                <span class="block truncate text-sm leading-[1.4] text-white">{{ $author->permission->rank_name }}</span>
                            @endif
                            <span class="block truncate text-sm leading-[1.4] text-[#7ecaee]">{{ $author->motto ?: __('No motto') }}</span>
                        </span>
                    </a>
                </x-official.box>
            @endif

            <x-official.box :title="__('Latest news')">
                @if ($otherArticles->isNotEmpty())
                    <ul class="m-0 list-none p-0">
                        @foreach ($otherArticles->take(5) as $other)
                            <li class="border-b border-solid border-[#0e3955] py-2 first:pt-0 last:border-b-0 last:pb-0">
                                <a href="{{ route('article.show', $other->slug) }}" class="block text-white hover:text-white hover:underline">
                                    {{ $other->title }}
                                </a>
                                <x-official.community.date :value="$other->created_at" class="text-sm text-[#9fc6dc]" />
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="m-0 leading-[1.4]">{{ __('There are no other articles yet.') }}</p>
                @endif
            </x-official.box>

            <x-official.community.safety-box />
        </div>
    </div>
</x-app-layout>
