@php
    $hotel = setting('hotel_name');
@endphp

<x-app-layout :title="__('Meet the staff')">
    @push('title', __('Staff'))

    <div class="min-[959px]:flex min-[959px]:items-start">
        <div class="w-full min-[959px]:w-[calc(100%-304px)] min-[959px]:pr-6">
            @forelse ($employees as $employee)
                <section class="not-first:mt-8">
                    <x-official.community.group-heading
                        :name="$employee->rank_name"
                        :description="$employee->job_description"
                        badge="ADM"
                        :color="$employee->staff_color"
                    />

                    <x-official.community.divider />

                    <x-official.community.people :users="$employee->users" :empty="__('No staff in this position yet')" />
                </section>
            @empty
                <p class="m-0">{{ __('There are no members in this group yet.') }}</p>
            @endforelse
        </div>

        <div class="mt-6 min-[959px]:mt-0 min-[959px]:w-[304px]">
            <x-official.box :title="__(':hotel staff', ['hotel' => $hotel])">
                {{ __('The :hotel staff team is one big happy family, each staff member has a different role and duties to fulfill.', ['hotel' => $hotel]) }}
                <br><br>
                {{ __('Most of our team usually consists of players that have been around :hotel for quite a while, but this does not mean we only recruit old & known players, we recruit those who shine out to us!', ['hotel' => $hotel]) }}
            </x-official.box>

            <x-official.box :title="__('Apply for staff')">
                {{ __('Every now and then staff applications may open up. Once they do we always make sure to post a news article explaining the process - So make sure you keep an eye out for those in you are interested in joining the :hotel staff team.', ['hotel' => $hotel]) }}
                <br><br>
                {{ __('You can also look at the') }}
                <a href="{{ route('staff-applications.index') }}">{{ __('staff applications page') }}</a>{{ __(', which shows all our open positions.') }}
            </x-official.box>
        </div>
    </div>
</x-app-layout>
