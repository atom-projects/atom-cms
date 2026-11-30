@props(['author', 'content', 'createdAt' => null, 'mine' => false])

@php
    $createdAt = $createdAt ? \Illuminate\Support\Carbon::parse($createdAt) : null;
@endphp

<article @class(['flex items-start gap-2', 'flex-row-reverse' => ! $mine])>
    <div class="flex w-[72px] shrink-0 flex-col items-center">
        @if ($author)
            <x-official.figure :look="$author->look" :query="$mine ? 'headonly=1&direction=2&head_direction=2' : 'headonly=1&direction=4&head_direction=4'" class="h-[62px] w-[54px] object-none" />
        @else
            <span class="h-[62px] w-[54px]"></span>
        @endif

        <span class="max-w-[72px] truncate text-center text-xs leading-[1.4] text-white">
            {{ $author?->username ?? __('Unknown') }}
        </span>
    </div>

    <div @class(['relative mt-3 min-w-0 flex-1 rounded-[8px] px-4 py-3 text-[#333] shadow-[0_2px_0_rgba(0,0,0,0.3)] min-[767px]:max-w-[85%]', 'bg-white' => $mine, 'bg-[#d6ecf7]' => ! $mine])>
        <span @class(['absolute top-4 size-0 border-y-[7px] border-y-transparent', '-left-2 border-r-8 border-r-white' => $mine, '-right-2 border-l-8 border-l-[#d6ecf7]' => ! $mine]) aria-hidden="true"></span>

        <x-official.help.prose class="overflow-x-auto text-[#333] [&_a]:text-[#0f7dbc]! [&_strong]:text-[#111]!">
            {!! $content !!}
        </x-official.help.prose>

        <div class="mt-2 flex items-center justify-end gap-3 text-xs leading-[1.4] text-[#777]">
            @if ($createdAt)
                <time datetime="{{ $createdAt->toIso8601String() }}" title="{{ $createdAt->diffForHumans() }}">
                    {{ $createdAt->isoFormat('LLL') }}
                </time>
            @endif

            {{ $actions ?? '' }}
        </div>
    </div>
</article>
