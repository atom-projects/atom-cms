@php
    $contributors = [
        ['Kasja', __('Design, ideas & GFX')],
        ['Nicollas', __('Dark mode, Turbolinks, performance, article reactions, user sessions, layout & PT-BR translations')],
        ['Dominic', __('Performance improvements & user sessions')],
        ['EntenKoeniq', __('Automatic language registration, rooms page, profile tweaks & shop additions')],
        ['MisterDeen', __('Custom Discord widget, bugfixes & tweaks')],
        ['Kani', __('RCON base & FindRetros API')],
        ['Beny', __('FindRetros API & Cloudflare fixes')],
        ['Oliver', __('Profile page additions & Finnish translations')],
        ['Live', __('French translations, bugfixes & tweaks')],
        ['DamienJolly', __('Bugfixes')],
        ['Danbo', __('Bugfixes')],
        ['Diddy/Josh', __('Code readability improvements')],
    ];

    $translators = [
        __('German') => 'Damue & EntenKoeniq',
        __('Turkish') => 'Talion',
        __('Swedish') => 'CentralCee, Rille & Tuborgs',
        __('Dutch') => 'Yannick',
        __('Spanish') => 'Gedomi',
        __('Italian') => 'Lorenzune',
        __('Norwegian') => 'Twana & Zaruzet',
        __('French') => 'Plow & Live',
        __('Finnish') => 'Oliver',
        __('Portuguese (BR)') => 'Nicollas',
    ];

    $skin = setting('theme') === 'official'
        ? [
            'body' => 'text-[#cfe8f5]',
            'link' => 'font-bold text-white underline hover:text-[#ffea00]',
            'heading' => 'font-ubuntu-condensed mb-2 text-xl leading-[1.2] font-normal uppercase text-white [text-shadow:0_1px_rgba(0,0,0,0.3)]',
            'divider' => 'divide-[#0e3955]',
            'name' => 'text-white',
            'detail' => 'text-[#cfe8f5]',
        ]
        : [
            'body' => 'text-gray-600 dark:text-gray-300',
            'link' => 'font-semibold text-blue-500 hover:underline',
            'heading' => 'mb-2 text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500',
            'divider' => 'divide-gray-100 dark:divide-gray-700',
            'name' => 'text-gray-800 dark:text-gray-100',
            'detail' => 'text-gray-500 dark:text-gray-400',
        ];
@endphp

<x-ui.modal name="atom-credits" :title="setting('hotel_name')" maxWidth="xl">
    <div class="space-y-6 text-sm {{ $skin['body'] }}">
        <p>
            {{ __('Thank you for playing :hotel. We have put a lot of effort into making the hotel what it is, and we truly appreciate you being here', ['hotel' => setting('hotel_name')]) }} ❤️
        </p>

        <p>
            {{ __(':hotel is driven by Atom CMS made by:', ['hotel' => setting('hotel_name')]) }}
            <a
                class="{{ $skin['link'] }}"
                href="https://devbest.com/threads/atom-cms-a-multi-theme-cms.93034/"
                target="_blank"
                rel="noopener"
            >Object</a>
        </p>

        <div>
            <h4 class="{{ $skin['heading'] }}">
                {{ __('Credits:') }}
            </h4>

            <ul class="divide-y {{ $skin['divider'] }}">
                @foreach ($contributors as [$name, $contribution])
                    <li class="flex flex-col gap-0.5 py-2 sm:flex-row sm:items-baseline sm:justify-between sm:gap-4">
                        <span class="shrink-0 font-semibold {{ $skin['name'] }}">{{ $name }}</span>
                        <span class="sm:text-right {{ $skin['detail'] }}">{{ $contribution }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div>
            <h4 class="{{ $skin['heading'] }}">
                {{ __('Translations') }}
            </h4>

            <ul class="grid grid-cols-1 gap-x-6 gap-y-1.5 sm:grid-cols-2">
                @foreach ($translators as $language => $names)
                    <li class="flex items-baseline justify-between gap-3">
                        <span class="font-medium {{ $skin['name'] }}">{{ $language }}</span>
                        <span class="text-right {{ $skin['detail'] }}">{{ $names }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</x-ui.modal>
