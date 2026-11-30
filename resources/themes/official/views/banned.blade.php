@php
    $discord = setting('discord_invitation_link');
    $row = 'flex justify-between gap-6 border-0 border-b border-solid border-[#0e3955] py-2 last:border-b-0';
    $button = 'mx-auto mt-6 block w-max cursor-pointer rounded-[5px] border-2 border-solid border-[#2a9cde] bg-[#0f7dbc] px-6 py-3 text-base leading-[1.2] font-normal text-white! uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] hover:border-[#53bdf9] hover:bg-[#2a9cde] active:translate-y-0.5 active:border-[#1e7b9e] active:bg-[#084d74] active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)]';
@endphp

<x-app-layout>
    @push('title', __('Banned'))

    <x-official.front.status circle :image="asset('assets/images/angry_frank.png')" :title="__('You are banned from :hotel', ['hotel' => setting('hotel_name')])">
        <p class="m-0 leading-[1.4]">
            {{ __('Frank has closed the hotel doors for your account. You can see the details of your ban below.') }}
        </p>

        @if ($ban)
            <dl class="mx-auto my-6 max-w-[480px] rounded-[3px] bg-[#103960] px-6 py-3 text-left">
                <div class="{{ $row }}">
                    <dt class="text-white">{{ __('Ban type') }}</dt>
                    <dd class="m-0 text-right">{{ $ban->type }}</dd>
                </div>

                <div class="{{ $row }}">
                    <dt class="text-white">{{ __('Reason') }}</dt>
                    <dd class="m-0 text-right [overflow-wrap:anywhere]">{{ $ban->ban_reason }}</dd>
                </div>

                <div class="{{ $row }}">
                    <dt class="text-white">{{ __('Expires') }}</dt>
                    <dd class="m-0 text-right">{{ $ban->ban_expire === null ? __('Never') : date('Y/m/d', $ban->ban_expire) }}</dd>
                </div>
            </dl>
        @endif

        @if ($discord)
            <p class="m-0 leading-[1.4]">{{ __('Do you think this is a mistake? Talk to our staff on our Discord server.') }}</p>

            <a href="{{ $discord }}" target="_blank" rel="noopener noreferrer" class="{{ $button }}">{{ __('Join Discord') }}</a>
        @else
            <p class="m-0 leading-[1.4]">{{ __('Do you think this is a mistake? Ask our staff in the help center.') }}</p>

            <a href="{{ route('help-center.index') }}" class="{{ $button }}">{{ __('Help center') }}</a>
        @endif
    </x-official.front.status>
</x-app-layout>
