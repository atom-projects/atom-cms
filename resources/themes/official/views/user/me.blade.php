<x-app-layout>
    @push('title', $user->username)

    <div class="min-[959px]:flex min-[959px]:items-start">
        <div class="w-full min-w-0 min-[959px]:w-[calc(100%-304px)] min-[959px]:pr-6">
            <x-official.account.me-hero :user="$user" />

            <div class="mt-6">
                <x-official.account.me-friends :friends="$onlineFriends" />

                <x-official.account.me-referral :user="$user" />
            </div>

            @if ($articles->isNotEmpty())
                <h2 class="font-ubuntu-condensed m-0 mt-10 mb-[0.6em] text-4xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                    {{ __('Latest news') }}
                </h2>

                <x-official.account.news :articles="$articles" />
            @endif
        </div>

        <div class="mt-6 min-[959px]:mt-0 min-[959px]:w-[304px]">
            <x-official.account.me-discord />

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
</x-app-layout>
