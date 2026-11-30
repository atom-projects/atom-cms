@php
    $hotel = setting('hotel_name');
@endphp

<x-app-layout :title="__('Our teams')">
    @push('title', __('Teams'))

    <div class="flex flex-col min-[959px]:flex-row-reverse min-[959px]:items-start" x-data="{ query: '' }">
        <div class="mb-6 min-[959px]:mb-0 min-[959px]:w-[304px]">
            @if (count($employees))
                <aside class="mb-6 overflow-hidden rounded-[3px] bg-[#0b6395] px-3 py-6 min-[532px]:px-6">
                    <h2 class="font-ubuntu-condensed m-0 -mx-3 -mt-6 mb-3 bg-[#0e3955] px-3 py-1.5 text-2xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_#000] min-[532px]:-mx-6 min-[532px]:px-6">
                        {{ __('Find a team') }}
                    </h2>

                    <input
                        type="search"
                        x-model="query"
                        class="block min-h-0 w-full rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-[5px] text-base leading-[1.2] font-normal text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] placeholder:text-[#888] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none"
                        aria-label="{{ __('Search teams…') }}"
                        placeholder="{{ __('Search teams…') }}"
                    >
                </aside>
            @endif

            <x-official.box :title="__('Apply for teams')">
                <p class="m-0 text-white">{{ __('How to join a team') }}</p>
                <p>
                    {{ __('Our community teams bring players together to host events, help others, and make :hotel a fun place to be.', ['hotel' => $hotel]) }}
                    {{ __('See a team you would love to be part of? Check the') }}
                    <a href="{{ route('team-applications.index') }}">{{ __('team applications') }}</a>.
                </p>
            </x-official.box>
        </div>

        <div class="w-full min-[959px]:w-[calc(100%-304px)] min-[959px]:pr-6">
            @forelse ($employees as $employee)
                <section
                    class="not-first:mt-8"
                    x-show="@js(mb_strtolower($employee->rank_name . ' ' . $employee->job_description)).includes(query.toLowerCase())"
                >
                    <x-official.community.group-heading
                        :name="$employee->rank_name"
                        :description="$employee->job_description"
                        :badge="$employee->badge"
                        :color="$employee->staff_color"
                    >
                        <span class="font-ubuntu rounded-[6px] bg-[#103960] px-1.5 py-0.5 text-sm leading-[1.4] normal-case [text-shadow:none]">
                            {{ trans_choice(':count member|:count members', count($employee->users), ['count' => count($employee->users)]) }}
                        </span>
                    </x-official.community.group-heading>

                    <x-official.community.divider />

                    <x-official.community.people :users="$employee->users" :empty="__('We currently have no members in this team')" />
                </section>
            @empty
                <div class="rounded-[3px] bg-[#103960] p-6 leading-[1.4]">
                    <h2 class="font-ubuntu-condensed m-0 mb-1.5 text-xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                        {{ __('No teams found') }}
                    </h2>
                    <p class="m-0">{{ __('There are no teams to display right now.') }} {{ __('Please check back later.') }}</p>
                </div>
            @endforelse

            @if (count($employees))
                <p
                    class="m-0 leading-[1.4]"
                    x-cloak
                    x-show="! @js($employees->map(fn ($team) => mb_strtolower($team->rank_name . ' ' . $team->job_description))->values()).some((text) => text.includes(query.toLowerCase()))"
                >
                    {{ __('No teams match your search.') }}
                </p>
            @endif
        </div>
    </div>
</x-app-layout>
