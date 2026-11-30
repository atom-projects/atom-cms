@php
    $hotel = setting('hotel_name');
    $byline = fn ($photo) => __('Photo by :user', ['user' => $photo->user?->username ?? __('a hotel member')]);
    $slides = $photos->getCollection()->map(fn ($photo) => ['url' => $photo->url, 'title' => $byline($photo)])->values();
    $arrow = 'absolute top-1/2 z-10 -mt-5 grid size-10 cursor-pointer place-items-center rounded-full border-2 border-solid border-[#2685bc] bg-[#0e3955]/80 p-0 text-2xl leading-none text-white hover:bg-[#0b6395]';
@endphp

<x-app-layout>
    @push('title', __('Photos'))

    <x-slot:hero>
        <section class="relative bg-[#069] before:absolute before:-bottom-0.5 before:block before:h-0.5 before:w-full before:bg-[linear-gradient(rgba(0,0,0,0.3),transparent)] before:content-['']">
            <div class="mx-auto max-w-[1200px] px-3 py-6 min-[767px]:flex min-[767px]:items-center">
                <div class="relative hidden h-[240px] w-[174px] shrink-0 min-[767px]:block" aria-hidden="true">
                    @foreach ($photos->getCollection()->take(2)->reverse()->values() as $index => $photo)
                        <span
                            @class([
                                'absolute top-6 -left-8 block size-[160px] border-[3px] border-solid border-[#2685bc] bg-[#0b6395] bg-cover bg-center shadow-[0_1px_2px_rgba(0,0,0,0.3)] [image-rendering:pixelated]',
                                '-rotate-6' => $index === min(2, $photos->count()) - 1,
                                'translate-x-6 translate-y-4 rotate-6' => $index !== min(2, $photos->count()) - 1,
                            ])
                            style="background-image: url('{{ $photo->url }}')"
                        ></span>
                    @endforeach
                </div>

                <div class="min-[767px]:flex-1">
                    <h1 class="font-ubuntu-condensed relative m-0 border-b border-solid border-[#0c3a65] pb-3 text-4xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)] after:absolute after:-bottom-0.5 after:left-0 after:block after:h-px after:w-full after:bg-[#2a9cde] after:content-['']">
                        {{ __('Photos from :hotel', ['hotel' => $hotel]) }}
                    </h1>

                    <p class="m-0 mt-6 leading-[1.4]">
                        {{ __('Have a look at some of the great moments captured by :hotel players around the hotel.', ['hotel' => $hotel]) }}
                    </p>
                </div>
            </div>
        </section>
    </x-slot:hero>

    <div
        x-data="{
            photos: @js($slides),
            selected: 0,
            get current() { return this.photos[this.selected] },
            open(index) { this.selected = index; this.$refs.dialog.showModal() },
            step(offset) {
                const count = this.photos.length;
                if (count) this.selected = (this.selected + offset + count) % count;
            },
        }"
    >
        <div class="grid grid-cols-1 gap-3 min-[532px]:grid-cols-2 min-[767px]:grid-cols-3 min-[1199px]:grid-cols-4">
            @foreach ($photos as $photo)
                <article class="mx-auto w-full max-w-[282px] border-[3px] border-solid border-[#2685bc] bg-[#0b6395] shadow-[0_1px_2px_rgba(0,0,0,0.3)]">
                    <a
                        href="{{ $photo->url }}"
                        target="_blank"
                        rel="noopener"
                        class="relative block h-[276px] overflow-hidden bg-[#0e3955]"
                        x-on:click.prevent="open({{ $loop->index }})"
                    >
                        <img src="{{ $photo->url }}" alt="{{ $byline($photo) }}" class="size-full object-cover [image-rendering:pixelated]" loading="lazy">

                        <span class="absolute bottom-0 left-0 block w-full bg-black/50 p-1.5 text-sm leading-6 text-white [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                            @if ($photo->timestamp)
                                <time datetime="{{ $photo->timestamp->toIso8601String() }}">{{ $photo->timestamp->format('n/j/y') }}</time>
                            @endif
                        </span>
                    </a>

                    @php($author = $photo->user)
                    <{{ $author ? 'a' : 'span' }}
                        @if ($author) href="{{ route('home.show', $author->username) }}" @endif
                        class="font-ubuntu-condensed flex items-center gap-3 border-t border-solid border-[#2685bc] bg-[rgb(13,115,173)] px-3 py-1.5 text-base text-white hover:text-white"
                    >
                        <x-official.community.head :user="$author" class="my-1.5" />
                        <span class="truncate">{{ $author?->username ?? __('Unknown') }}</span>
                    </{{ $author ? 'a' : 'span' }}>
                </article>
            @endforeach
        </div>

        @if ($photos->isEmpty())
            <p class="m-0 text-center leading-[1.4]">{{ __('No photos have been shared yet.') }}</p>
        @endif

        <x-official.community.pager :paginator="$photos" />

        <dialog
            x-ref="dialog"
            class="font-ubuntu m-auto w-fit max-w-[calc(100vw-24px)] overflow-visible rounded-[10px] border-[3px] border-solid border-[#2685bc] bg-[#006392] p-0 text-base leading-[1.4] text-[#7ecaee] shadow-[0_1px_2px_rgba(0,0,0,0.3)] backdrop:bg-[#0c3a65]/90"
            aria-label="{{ __('Hotel photos') }}"
            x-on:keydown.left.prevent="step(-1)"
            x-on:keydown.right.prevent="step(1)"
            x-on:click="$event.target === $el && $el.close()"
        >
            <h2
                class="font-ubuntu-condensed m-0 truncate rounded-[8px] bg-[#0e3955] px-10 text-center text-2xl leading-[42px] font-normal text-white [text-shadow:0_1px_#000]"
                x-text="current ? current.title : @js(__('Hotel photos'))"
            ></h2>

            <button
                type="button"
                class="official-sprite absolute top-[11px] right-3 block size-5 cursor-pointer border-0 bg-transparent p-0 [--sprite:-762px_-588px] [--sprite-2x:-152px_-508px]"
                aria-label="{{ __('Close') }}"
                x-on:click="$refs.dialog.close()"
            ></button>

            <template x-if="current">
                <div class="relative p-3">
                    <button type="button" class="{{ $arrow }} left-5" aria-label="{{ __('Previous photo') }}" x-show="photos.length > 1" x-on:click="step(-1)">&lsaquo;</button>

                    <img :src="current.url" :alt="current.title" class="block max-h-[75vh] max-w-full object-contain [image-rendering:pixelated] min-[532px]:min-w-[320px]">

                    <button type="button" class="{{ $arrow }} right-5" aria-label="{{ __('Next photo') }}" x-show="photos.length > 1" x-on:click="step(1)">&rsaquo;</button>
                </div>
            </template>
        </dialog>
    </div>
</x-app-layout>
