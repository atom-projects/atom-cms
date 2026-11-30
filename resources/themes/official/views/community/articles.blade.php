<x-app-layout>
    @push('title', __('Articles'))

    <h1 class="sr-only">{{ __('News') }}</h1>

    <div class="min-[959px]:flex min-[959px]:items-start">
        <section class="w-full min-[959px]:w-[calc(100%-304px)] min-[959px]:pr-6">
            @forelse ($articles as $article)
                <x-official.community.article-item :article="$article" />
            @empty
                <p class="m-0 leading-[1.4]">{{ __('There are no articles yet.') }}</p>
            @endforelse

            <x-official.community.pager :paginator="$articles" />
        </section>

        <div class="mt-6 min-[959px]:mt-0 min-[959px]:w-[304px]">
            <x-official.community.safety-box />
        </div>
    </div>
</x-app-layout>
