@props(['position', 'role', 'action', 'section'])

@php
    $input = 'block min-h-0 w-full rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-[5px] text-base leading-[1.2] font-normal text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] placeholder:text-[#888] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none';
    $team = $section === 'team';
@endphp

<div class="min-[959px]:flex min-[959px]:items-start">
    <div class="w-full min-[959px]:w-[calc(100%-304px)] min-[959px]:pr-6">
        <x-official.community.group-heading
            :name="__('You are applying for :position', ['position' => $role->rank_name])"
            :description="__('Please fill out the fields below to apply for :position', ['position' => $role->rank_name])"
            :badge="$role->badge"
            :color="$role->staff_color"
        />

        <form class="mt-6 grid gap-3 rounded-[3px] bg-[#103960] p-3 min-[532px]:p-6" action="{{ $action }}" method="POST">
            @csrf

            <label class="block text-base leading-[1.4] font-normal text-white">
                {{ __('Username') }}
                <input name="username" class="{{ $input }} mt-1.5 opacity-80" value="{{ auth()->user()->username }}" readonly>
            </label>

            <label class="block text-base leading-[1.4] font-normal text-white">
                {{ __('About you') }}
                <textarea
                    name="content"
                    @class([$input, 'mt-1.5 min-h-[180px] resize-y', 'border-[#c0174e]!' => $errors->has('content')])
                    required
                    minlength="10"
                    maxlength="5000"
                    placeholder="{{ __('Tell us who you are and why you would be great for this.') }}"
                >{{ old('content') }}</textarea>
            </label>

            @error('content')
                <p class="m-0 text-sm leading-[1.4] text-[#ff9598]" role="alert">{{ $message }}</p>
            @enderror

            @if (setting('google_recaptcha_enabled') || setting('cloudflare_turnstile_enabled'))
                <x-site-captchas />
            @endif

            <x-official.community.button tone="green" class="w-full min-[532px]:ml-auto min-[532px]:w-fit">
                {{ __('Apply for :position', ['position' => $role->rank_name]) }}
            </x-official.community.button>
        </form>
    </div>

    <div class="mt-6 min-[959px]:mt-0 min-[959px]:w-[304px]">
        <x-official.box :title="__('Read before applying')">
            {{ __('Please fill out all the fields to apply for :position. Be honest and transparent. Providing incorrect information may lead to removal if hired.', ['position' => $role->rank_name]) }}
        </x-official.box>

        <x-official.box :title="$team ? __('Our teams') : __('Meet the staff')">
            {{ __('Curious who is already on board?') }}
            <a href="{{ $team ? route('teams.index') : route('staff.index') }}">{{ $team ? __('See all teams') : __('See the staff team') }}</a>.
        </x-official.box>
    </div>
</div>
