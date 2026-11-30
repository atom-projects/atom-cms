@php
    use App\Emulator\Data\Feature;
    use App\Emulator\Emulator;
    use App\Models\Help\WebsiteHelpCenterTicket;

    $user = auth()->user();

    // Each section lists its pages in the dark bar under the main navigation.
    $sections = [
        [
            ['me.*', 'home.*', 'draw-badge', 'logo-generator.*'],
            $user ? [
                [__("What's new"), route('me.show'), ['me.*']],
                [__('My home'), route('home.show', $user->username), ['home.*']],
            ] : [],
        ],
        [
            ['article.*', 'photos.*', 'staff.*', 'teams.*', 'team-applications.*', 'staff-applications.*', 'values.*'],
            array_filter([
                [__('News'), route('article.index'), ['article.*']],
                Emulator::supports(Feature::CameraPhotos) ? [__('Photos'), route('photos.index'), ['photos.*']] : null,
                [__('Staff'), route('staff.index'), ['staff.*']],
                [__('Teams'), route('teams.index'), ['teams.*']],
                [__('Team applications'), route('team-applications.index'), ['team-applications.*']],
                [__('Staff applications'), route('staff-applications.index'), ['staff-applications.*']],
                Emulator::supports(Feature::RareValues) ? [__('Rare values'), route('values.index'), ['values.*']] : null,
            ]),
        ],
        [
            ['help-center.*'],
            array_filter([
                [__('Help center'), route('help-center.index'), ['help-center.index']],
                [__('Hotel rules'), route('help-center.rules.index'), ['help-center.rules.*']],
                $user ? [__('Submit a ticket'), route('help-center.ticket.create'), ['help-center.ticket.create']] : null,
                $user?->can('viewAny', WebsiteHelpCenterTicket::class) ? [__('All tickets'), route('help-center.ticket.index'), ['help-center.ticket.index']] : null,
            ]),
        ],
    ];

    $tabs = [];

    foreach ($sections as [$match, $items]) {
        if (request()->routeIs(...$match)) {
            $tabs = array_values($items);
            break;
        }
    }

    $active = collect($tabs)->first(fn (array $tab): bool => request()->routeIs(...$tab[2])) ?? ($tabs[0] ?? null);
@endphp

@if (count($tabs) > 1)
    <nav class="block bg-[#001726] uppercase" x-data="{ open: false }" aria-label="{{ __('Section menu') }}">
        <div class="mx-auto max-w-[1200px] px-3">
            <button
                type="button"
                class="flex h-[50px] w-full cursor-pointer items-center justify-center border-0 bg-transparent p-0 text-base text-white uppercase min-[1199px]:hidden"
                :aria-expanded="open"
                x-on:click="open = !open"
            >
                <span class="relative pr-6 text-right leading-[22px]">
                    {{ $active[0] }}
                    <x-official.sprite class="absolute top-1/2 right-0 -mt-[9px] block size-[18px] transition-transform duration-300" x-bind:class="{ 'rotate-180': open }" at="-212px -612px" retina="-431px -297px" />
                </span>
            </button>

            <ul
                class="m-0 max-h-0 list-none overflow-hidden p-0 transition-[max-height] duration-150 ease-out min-[1199px]:flex min-[1199px]:max-h-[50px]! min-[1199px]:items-center min-[1199px]:justify-start"
                :class="{ 'max-h-[400px]!': open }"
            >
                @foreach ($tabs as [$label, $href])
                    <li class="flex h-[50px] items-center min-[1199px]:[&:not(:last-child)]:after:mx-6 min-[1199px]:[&:not(:last-child)]:after:inline-block min-[1199px]:[&:not(:last-child)]:after:h-[1em] min-[1199px]:[&:not(:last-child)]:after:w-0.5 min-[1199px]:[&:not(:last-child)]:after:bg-[#406180] min-[1199px]:[&:not(:last-child)]:after:align-text-bottom min-[1199px]:[&:not(:last-child)]:after:content-['']">
                        <a href="{{ $href }}" @if ($active[1] === $href) aria-current="page" @endif class="block w-full text-base leading-[50px] whitespace-nowrap text-white hover:text-[#406180]">
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>
@endif
