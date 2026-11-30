@php
    $user = auth()->user();
@endphp

<x-app-layout>
    @push('title', __('Two-factor authentication'))

    <x-official.account.settings-page :heading="__('Two-factor authentication')" small>
        <p class="m-0 mb-3 leading-[1.4]">
            {{ __('Two-factor authentication makes your account much harder to steal. When it is on, you log in with your password and a code from your phone.') }}
        </p>

        @if ($user->hasEnabledTwoFactorAuthentication())
            <x-official.account.message icon="2fa-on" :title="__('Two-factor authentication is on')">
                <p class="m-0 leading-[1.4]">
                    {{ __('Your account asks for a code from your authenticator app every time you log in. To turn this off, confirm your password.') }}
                </p>

                <form action="{{ route('user.two-factor.disable') }}" method="POST" class="m-0 mt-3 block max-w-[339px]">
                    @csrf
                    @method('DELETE')

                    <x-official.account.field name="current_password" type="password" :label="__('Current password')" autocomplete="current-password" required />

                    <x-form.danger-button classes="mt-3">
                        {{ __('Disable 2FA') }}
                    </x-form.danger-button>
                </form>
            </x-official.account.message>
        @elseif ($user->two_factor_secret)
            <x-official.account.message icon="2fa-off" :title="__('Finish setting up two-factor authentication')">
                <p class="m-0 leading-[1.4]">
                    {{ __('Scan this QR code with your authenticator app. Then enter the code that the app shows.') }}
                </p>

                <div class="flex flex-wrap items-start gap-6">
                    <div class="w-[200px] max-w-full rounded-[3px] bg-white p-3 [&_svg]:block [&_svg]:h-auto [&_svg]:w-full">
                        {!! $user->twoFactorQrCodeSvg() !!}
                    </div>

                    <div class="min-w-0">
                        <h3 class="font-ubuntu-condensed m-0 text-xl leading-[1.2] font-normal text-white uppercase">
                            {{ __('Recovery codes') }}
                        </h3>

                        <ul class="m-0 mt-2 list-none p-0 font-mono text-white">
                            @foreach ($user->recoveryCodes() as $code)
                                <li class="leading-[1.6]">{{ $code }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <p class="m-0 leading-[1.4] text-[#ffea00]">
                    {{ __('Save your recovery codes somewhere safe. If you lose your phone, you need one of these codes to get back into your account.') }}
                </p>

                <form action="{{ route('two-factor.verify') }}" method="POST" class="m-0 mt-3 block max-w-[339px]">
                    @csrf

                    <x-official.account.field
                        name="code"
                        error-bag="confirmTwoFactorAuthentication"
                        :label="__('Code')"
                        :placeholder="__('Code')"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        required
                    />

                    @if (setting('google_recaptcha_enabled'))
                        <div class="g-recaptcha mt-3" data-sitekey="{{ config('habbo.site.recaptcha_site_key') }}"></div>
                    @endif

                    @if (setting('cloudflare_turnstile_enabled'))
                        <div class="mt-3">
                            <x-turnstile />
                        </div>
                    @endif

                    <x-form.primary-button classes="mt-3">
                        {{ __('Verify 2FA') }}
                    </x-form.primary-button>
                </form>
            </x-official.account.message>
        @else
            <x-official.account.message icon="2fa-off" :title="__('Two-factor authentication is off')">
                <p class="m-0 leading-[1.4]">
                    {{ __('Turn it on with an authenticator app such as Google Authenticator. Confirm your password to start.') }}
                </p>

                <form action="{{ route('user.two-factor.enable') }}" method="POST" class="m-0 mt-3 block max-w-[339px]">
                    @csrf

                    <x-official.account.field name="current_password" type="password" :label="__('Current password')" autocomplete="current-password" required />

                    <x-form.primary-button classes="mt-3">
                        {{ __('Authenticator app') }}
                    </x-form.primary-button>
                </form>
            </x-official.account.message>
        @endif
    </x-official.account.settings-page>
</x-app-layout>
