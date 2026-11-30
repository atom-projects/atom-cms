@php
    $hotel = setting('hotel_name');
    $fieldset = 'm-0 my-3 min-w-0 border-0 px-3 py-0';
    $box = 'm-0 my-3 min-w-0 rounded-[3px] border-0 bg-[#103960] p-3';
    $label = 'm-0 inline-block px-[3px] text-base leading-[1.4] font-normal text-white';
    $text = 'm-0 mt-3 px-[3px] leading-[1.4]';
    $error = 'm-0 mt-1.5 px-[3px] text-sm text-[#f37387]';
    $input = 'block min-h-0 w-full rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-[5px] text-base leading-[1.2] font-normal text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] placeholder:text-[#888] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none';
    $eye = 'official-sprite absolute top-[12.1px] right-3 m-0 block h-[11px] min-h-0 w-[19px] cursor-pointer rounded-none border-0 bg-transparent p-0';
    $eyeIdle = '[--sprite:-1237px_-1192px] [--sprite-2x:-218px_-183px]';
    $eyeActive = '[--sprite:-1216px_-1192px]! [--sprite-2x:-198px_-183px]!';
    $mail = (string) old('mail');
@endphp

<x-app-layout :title="__('Join for free!')">
    @push('title', __('Join for free!'))

    <div class="pointer-events-none absolute top-0 right-3 hidden h-[465px] w-[546px] bg-[url(/assets/official/art/teaser-registration.png)] [image-rendering:pixelated] min-[959px]:block" aria-hidden="true"></div>

    <form
        method="POST"
        action="{{ route('register.store') }}"
        class="relative m-0 block w-full gap-0 min-[532px]:w-[66%] min-[767px]:w-1/2 min-[959px]:w-[33%]"
        x-data="{
            local: @js(str_contains($mail, '@') ? strstr($mail, '@', true) : $mail),
            domain: @js(str_contains($mail, '@') ? substr(strstr($mail, '@'), 1) : ''),
            password: false,
            confirmation: false,
            get mail() {
                return this.domain ? `${this.local}@${this.domain}` : this.local;
            },
            splitMail() {
                const at = this.local.indexOf('@');

                if (at < 0) {
                    return;
                }

                this.domain = this.local.slice(at + 1) + this.domain;
                this.local = this.local.slice(0, at);
                this.$refs.domain.focus();
            },
        }"
    >
        @csrf

        <fieldset class="{{ $fieldset }}">
            <label for="register-username" class="{{ $label }}">{{ __('Username') }}</label>

            <p class="{{ $text }}">
                {{ __('This is the name other players see. You also use it to log in to :hotel.', ['hotel' => $hotel]) }}
            </p>

            <div class="relative mt-3">
                <input
                    id="register-username"
                    name="username"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    autocapitalize="none"
                    spellcheck="false"
                    @class([$input, 'border-[#f37387]!' => $errors->has('username')])
                    required
                    autofocus
                >
            </div>

            @error('username')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </fieldset>

        <fieldset class="{{ $fieldset }}">
            <label for="register-email" class="{{ $label }}">{{ __('Email') }}</label>

            <p class="{{ $text }}">
                {{ __("You'll need this email address if you ever forget your password. Please use a valid address.") }}
            </p>

            <div class="mt-3 flex items-center gap-1.5 px-[3px]">
                <input
                    id="register-email"
                    x-model="local"
                    x-on:input="splitMail()"
                    autocomplete="off"
                    autocapitalize="none"
                    spellcheck="false"
                    @class([$input, 'flex-1', 'border-[#f37387]!' => $errors->has('mail')])
                    aria-label="{{ __('Email') }}"
                    required
                >

                <span class="-mt-1.5 block text-xl leading-7">@</span>

                <div class="relative flex-1">
                    <input
                        x-ref="domain"
                        x-model="domain"
                        autocomplete="off"
                        autocapitalize="none"
                        spellcheck="false"
                        @class([$input, 'border-[#f37387]!' => $errors->has('mail')])
                        aria-label="{{ __('Email domain') }}"
                        required
                    >
                </div>
            </div>

            <input
                name="mail"
                type="email"
                value="{{ $mail }}"
                x-bind:value="mail"
                autocomplete="email"
                tabindex="-1"
                aria-hidden="true"
                class="pointer-events-none absolute top-0 -left-[9999px] size-px opacity-0"
                readonly
            >

            @error('mail')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </fieldset>

        <fieldset class="{{ $box }}">
            <label for="register-password" class="{{ $label }}">{{ __('Password') }}</label>

            <p class="{{ $text }}">
                {{ __('Use at least 12 characters with upper and lower case letters, a number and a symbol. Make sure to use a unique password.') }}
            </p>

            <div class="relative mt-3">
                <input
                    id="register-password"
                    name="password"
                    type="password"
                    x-bind:type="password ? 'text' : 'password'"
                    autocomplete="new-password"
                    @class([$input, 'pr-[35px]', 'border-[#f37387]!' => $errors->has('password')])
                    required
                >

                <button
                    type="button"
                    class="{{ $eye }} {{ $eyeIdle }}"
                    x-bind:class="password ? @js($eyeActive) : ''"
                    x-bind:aria-label="password ? @js(__('Hide password')) : @js(__('Show password'))"
                    aria-label="{{ __('Show password') }}"
                    x-on:click="password = !password"
                ></button>
            </div>

            @error('password')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror

            <label for="register-password-confirmation" class="{{ $label }} mt-[13px]">{{ __('Repeat password') }}</label>

            <div class="relative mt-3">
                <input
                    id="register-password-confirmation"
                    name="password_confirmation"
                    type="password"
                    x-bind:type="confirmation ? 'text' : 'password'"
                    autocomplete="new-password"
                    class="{{ $input }} pr-[35px]"
                    required
                >

                <button
                    type="button"
                    class="{{ $eye }} {{ $eyeIdle }}"
                    x-bind:class="confirmation ? @js($eyeActive) : ''"
                    x-bind:aria-label="confirmation ? @js(__('Hide password')) : @js(__('Show password'))"
                    aria-label="{{ __('Show password') }}"
                    x-on:click="confirmation = !confirmation"
                ></button>
            </div>
        </fieldset>

        @if (setting('requires_beta_code'))
            <fieldset class="{{ $fieldset }}">
                <label for="register-beta-code" class="{{ $label }}">{{ __('Beta code') }}</label>

                <p class="{{ $text }}">{{ __('Enter the beta code you have been provided with') }}</p>

                <div class="relative mt-3">
                    <input
                        id="register-beta-code"
                        name="beta_code"
                        value="{{ old('beta_code') }}"
                        @class([$input, 'border-[#f37387]!' => $errors->has('beta_code')])
                        required
                    >
                </div>

                @error('beta_code')
                    <p class="{{ $error }}">{{ $message }}</p>
                @enderror
            </fieldset>
        @endif

        <fieldset class="{{ $fieldset }}">
            <label class="relative m-0 block gap-0 pr-[3px] pl-[27px] text-base leading-[1.4] font-normal text-[#7ecaee]">
                <input
                    name="terms"
                    type="checkbox"
                    class="absolute top-0 left-[3px] m-0 h-[1.4em] w-[13px] appearance-auto accent-auto"
                    @checked(old('terms'))
                    required
                >
                <span>
                    {{ __('I accept the') }}
                    <a href="{{ route('help-center.rules.index') }}" target="_blank" class="text-white">{{ __(':hotel rules', ['hotel' => $hotel]) }}</a>.
                </span>
            </label>

            @error('terms')
                <p class="{{ $error }}">{{ $message }}</p>
            @enderror
        </fieldset>

        <p class="m-0 px-3 leading-[1.4]">
            {{ __('Welcome to :hotel! Have fun and', ['hotel' => $hotel]) }}
            <a href="{{ route('help-center.index') }}" target="_blank" class="px-[3px] text-white">{{ __('stay safe') }}</a>!
        </p>

        <input type="hidden" name="referral_code" value="{{ $referral_code }}">

        @if (setting('google_recaptcha_enabled') || setting('cloudflare_turnstile_enabled') === '1')
            <div class="mt-6 px-3">
                <x-site-captchas classes="mt-0!" />
            </div>
        @endif

        <div class="relative mt-6">
            <x-form.primary-button classes="mb-3">
                {{ __("Done! Let's make an avatar!") }}
            </x-form.primary-button>
        </div>
    </form>
</x-app-layout>
