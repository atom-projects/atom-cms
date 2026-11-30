<x-app-layout>
    @push('title', __('Two-factor authentication'))

    <x-official.front.auth
        :title="__('Two-factor authentication')"
        :intro="__('Your account is protected with two-factor authentication. Enter the code from your authenticator app to finish logging in.')"
        :action="route('two-factor.login')"
        :button="__('Verify')"
    >
        @if (session('error'))
            <p role="alert" class="m-0 my-3 rounded-[3px] bg-[#b00049] p-3 text-white">{{ session('error') }}</p>
        @endif

        <div class="my-3 px-3 [&>*+*]:mt-3">
            <x-official.front.field
                name="code"
                inputmode="numeric"
                autocomplete="one-time-code"
                :label="__('Code')"
                :description="__('Enter the two-factor authentication code from your authenticator app.')"
                autofocus
            />
        </div>

        <div class="my-3 rounded-[3px] bg-[#103960] p-3 [&>*+*]:mt-3">
            <x-official.front.field
                name="recovery_code"
                autocomplete="off"
                :label="__('Recovery code')"
                :description="__('Enter one of your recovery codes if you cannot access your authenticator app.')"
            />
        </div>

        @if (setting('google_recaptcha_enabled') || setting('cloudflare_turnstile_enabled'))
            <div class="my-3 px-3">
                <x-site-captchas classes="mt-0!" />
            </div>
        @endif
    </x-official.front.auth>
</x-app-layout>
