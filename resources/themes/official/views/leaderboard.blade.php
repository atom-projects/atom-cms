@php
    $hotel = setting('hotel_name');

    $boards = collect([
        'credits' => [__('Credits'), __('Credits'), $credits],
        'duckets' => [__('Duckets'), __('Duckets'), $duckets],
        'diamonds' => [__('Diamonds'), __('Diamonds'), $diamonds],
        'mostOnline' => [__('Hours online'), __('Hours online'), $mostOnline],
        'respectsReceived' => [__('Respect'), __('Respect received'), $respectsReceived],
        'achievementScores' => [__('Achievements'), __('Achievement points'), $achievementScores],
    ])->reject(fn (array $board): bool => $board[2] === null);

    $amount = fn (string $key, $entry): string => number_format($key === 'mostOnline' ? intdiv((int) $entry->value, 3600) : $entry->value);

    // Podium blocks are cut from one sheet drawn at one and a half times its size.
    $places = [
        ['block' => 'h-[118.5px] [background-position:0_0]', 'tag' => 'bg-[#ffb900]'],
        ['block' => 'h-[93px] [background-position:0_-118.5px]', 'tag' => 'bg-[#ccd8df]'],
        ['block' => 'h-[67.5px] [background-position:0_-211.5px]', 'tag' => 'bg-[#f1851b]'],
    ];
@endphp

<x-app-layout :title="__('Leaderboards')">
    @push('title', __('Leaderboard'))

    <div class="min-[959px]:flex min-[959px]:items-start">
        <div class="w-full min-[959px]:w-[calc(100%-304px)] min-[959px]:pr-6" x-data="{ board: @js($boards->keys()->first()) }">
            @if ($boards->isNotEmpty())
                <p class="m-0 mb-1.5 leading-[1.4]">{{ __('Show me the top players in:') }}</p>

                <div class="flex flex-wrap">
                    @foreach ($boards as $key => [$name])
                        <button
                            type="button"
                            class="mr-1.5 mb-1.5 cursor-pointer rounded-[6px] border-0 px-1.5 py-[3px] text-base leading-[1.4] font-normal text-white hover:bg-[#0074a6]"
                            :class="board === @js($key) ? 'bg-[#0b6395]' : 'bg-[#103960]'"
                            :aria-pressed="board === @js($key)"
                            x-on:click="board = @js($key)"
                        >
                            {{ $name }}
                        </button>
                    @endforeach
                </div>

                @foreach ($boards as $key => [$name, $unit, $entries])
                    @php
                        $entries = collect($entries)->values();
                        $podium = collect([1, 0, 2])->filter(fn (int $place): bool => $entries->has($place));
                    @endphp

                    <section
                        @if (! $loop->first) x-cloak @endif
                        x-show="board === @js($key)"
                        class="mt-6 animate-[official-swap_220ms_ease-out] motion-reduce:animate-none"
                        aria-label="{{ $name }}"
                    >
                        @if ($podium->isNotEmpty())
                            <ol class="m-0 flex list-none items-end justify-center gap-1.5 p-0 pt-4" aria-label="{{ __('Top three') }}">
                                @foreach ($podium as $place)
                                    @php($entry = $entries[$place])
                                    <li class="flex w-[104px] min-w-0 flex-col items-center min-[532px]:w-[132px]">
                                        <a href="{{ route('home.show', $entry->user->username) }}" class="group flex w-full flex-col items-center text-white hover:text-white">
                                            <x-official.figure
                                                :look="$entry->user->look"
                                                :name="$entry->user->username"
                                                wave
                                                query="direction=3&head_direction=3&gesture=sml&size=m"
                                                class="relative z-10 -mb-[28px] h-[165px] w-24"
                                            />

                                            <span
                                                class="block w-[90px] bg-[url(/assets/official/art/podium.png)] bg-[length:90px_322.5px] bg-no-repeat [image-rendering:pixelated] {{ $places[$place]['block'] }}"
                                                aria-hidden="true"
                                            ></span>

                                            <strong class="font-ubuntu-condensed mt-2 block w-full truncate text-center text-lg leading-[1.2] font-normal [text-shadow:0_1px_rgba(0,0,0,0.3)] group-hover:underline">
                                                {{ $entry->user->username }}
                                            </strong>
                                        </a>

                                        <span class="mt-1 block max-w-full truncate rounded-full px-2.5 py-0.5 text-xs leading-[1.4] font-bold text-black {{ $places[$place]['tag'] }}">
                                            {{ $amount($key, $entry) }}
                                        </span>
                                    </li>
                                @endforeach
                            </ol>
                        @endif

                        @if ($entries->count() > 3)
                            <ol start="4" class="m-0 mt-6 list-none rounded-[3px] bg-[#103960] p-0 px-3 min-[532px]:px-6">
                                @foreach ($entries->slice(3) as $index => $entry)
                                    <li class="border-b border-solid border-[#0e3955] last:border-b-0">
                                        <a href="{{ route('home.show', $entry->user->username) }}" class="flex items-center gap-3 py-2 text-white hover:text-white">
                                            <span class="font-ubuntu-condensed w-7 shrink-0 text-right text-xl leading-[1.2] text-[#7ecaee]">{{ $index + 1 }}</span>

                                            <x-official.community.head :user="$entry->user" size="size-[46px]" />

                                            <span class="min-w-0 flex-1 truncate leading-[1.4]">{{ $entry->user->username }}</span>

                                            <span class="shrink-0 text-sm leading-[1.4] text-[#7ecaee]">{{ $amount($key, $entry) }} {{ $unit }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ol>
                        @endif

                        @if ($entries->isEmpty())
                            <p class="m-0 leading-[1.4]">{{ __('No rankings yet.') }}</p>
                        @endif
                    </section>
                @endforeach
            @else
                <p class="mt-6 mb-0 leading-[1.4]">{{ __('No rankings yet.') }}</p>
            @endif
        </div>

        <div class="mt-6 min-[959px]:mt-0 min-[959px]:w-[304px]">
            <x-official.box :title="__('Climb the ranks')">
                {{ __('Play, trade and make friends in :hotel to climb these lists. Give respect to the players you like, finish achievements and spend time in your favourite rooms.', ['hotel' => $hotel]) }}
            </x-official.box>

            <x-official.box :title="__('Play fair')">
                {{ __('Scams, bots and account sharing are against the rules. Read the') }}
                <a href="{{ route('help-center.rules.index') }}">{{ __('hotel rules') }}</a>.
            </x-official.box>
        </div>
    </div>
</x-app-layout>
