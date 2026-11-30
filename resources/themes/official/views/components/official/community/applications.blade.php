@props(['positions', 'relation', 'section', 'statuses' => []])

@php
    $hotel = setting('hotel_name');
    $team = $section === 'team';
    $viewer = auth()->user();
@endphp

<div class="min-[959px]:flex min-[959px]:items-start">
    <div class="w-full min-[959px]:w-[calc(100%-304px)] min-[959px]:pr-6">
        @forelse ($positions as $position)
            @php($role = $position->{$relation})
            <x-official.community.position
                :position="$position"
                :role="$role"
                :status="$team && $viewer ? ($statuses[$role->id] ?? null) : null"
                :applied="! $team && $viewer && $viewer->hasAppliedForPosition($role->id)"
                :apply-url="$team ? route('team-applications.show', $position) : route('staff-applications.show', $position)"
            />
        @empty
            <div class="rounded-[3px] bg-[#103960] p-6 leading-[1.4]">
                <h2 class="font-ubuntu-condensed m-0 mb-1.5 text-xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                    {{ $team ? __('No team positions open') : __('No positions open') }}
                </h2>
                <p class="m-0">
                    {{ $team
                        ? __('Please come back later to check for new openings. Thank you!')
                        : __('Please come back at a later time to check if we have any positions open by then! Thank you for your interest.') }}
                </p>
            </div>
        @endforelse
    </div>

    <div class="mt-6 min-[959px]:mt-0 min-[959px]:w-[304px]">
        <x-official.box :title="$team ? __('Apply for :hotel Team', ['hotel' => $hotel]) : __('Apply for :hotel staff', ['hotel' => $hotel])">
            {{ $team
                ? __('We open team applications periodically. If you see a team you fit, do not hesitate to apply!')
                : __('Here at :hotel we open up for staff applications every now and then. Sometimes you will find this page empty other times it might be filled with positions, if you ever come across a position you feel you would fit perfectly into, then do not hesitate to apply for it.', ['hotel' => $hotel]) }}
        </x-official.box>

        <x-official.box :title="$team ? __('Our teams') : __('Meet the staff')">
            {{ __('Curious who is already on board?') }}
            <a href="{{ $team ? route('teams.index') : route('staff.index') }}">{{ $team ? __('See all teams') : __('See the staff team') }}</a>.
        </x-official.box>
    </div>
</div>
