@props(['position', 'role', 'status' => null, 'applied' => false, 'applyUrl'])

@php
    $statusLabels = [
        'pending' => __('Your application is pending'),
        'approved' => __('You have been approved'),
        'rejected' => __('Your application was rejected'),
    ];
    $statusColors = [
        'pending' => 'bg-[#ffb900] text-[#593b00]',
        'approved' => 'bg-[#00813e] text-white',
        'rejected' => 'bg-[#c0174e] text-white',
    ];
@endphp

<article class="border-b border-solid border-[#0e3955] pb-6 not-first:pt-6 last:border-b-0">
    <x-official.community.group-heading
        :name="$role->rank_name"
        :description="$role->job_description"
        :badge="$role->badge"
        :color="$role->staff_color"
    >
        @if ($status)
            <span class="font-ubuntu rounded-[6px] px-1.5 py-0.5 text-sm leading-[1.4] normal-case [text-shadow:none] {{ $statusColors[$status] ?? 'bg-[#103960] text-white' }}">
                {{ __(ucfirst($status)) }}
            </span>
        @endif
    </x-official.community.group-heading>

    <p class="m-0 mt-3 leading-[1.4] whitespace-pre-line">{{ $position->description }}</p>

    <div class="mt-3 flex flex-col gap-3 min-[532px]:flex-row min-[532px]:items-center min-[532px]:justify-between">
        <p class="m-0 text-sm leading-[1.4] text-[#999] italic">
            {{ __('Application deadline: :date', ['date' => $position->apply_to ? $position->apply_to->format('F j, Y, g:i A') : __('No deadline set')]) }}
        </p>

        @if ($applied)
            <p class="m-0 rounded-[5px] bg-[#103960] px-4 py-2 text-white">
                {{ __('You have already applied for :position', ['position' => $role->rank_name]) }}
            </p>
        @elseif ($status)
            <p class="m-0 rounded-[5px] bg-[#103960] px-4 py-2 text-white">
                {{ $statusLabels[$status] ?? __('Application submitted') }}
            </p>
        @else
            @auth
                <x-official.community.button tone="green" :href="$applyUrl" class="text-center">
                    {{ __('Apply for :position', ['position' => $role->rank_name]) }}
                </x-official.community.button>
            @else
                <x-official.community.button tone="yellow" :href="route('login')" class="text-center">
                    {{ __('Login to apply') }}
                </x-official.community.button>
            @endauth
        @endif
    </div>
</article>
