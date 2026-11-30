<x-app-layout>
    @push('title', __('Confirm your password'))

    <x-user.settings.settings-navigation />

    <x-official.front.auth
        :title="__('Confirm your password')"
        :intro="__('You must confirm your password to continue.')"
        action="/user/confirm-password"
        :button="__('Confirm password')"
    >
        <div class="my-3 rounded-[3px] bg-[#103960] p-3 [&>*+*]:mt-3">
            <x-official.front.field
                name="password"
                type="password"
                :label="__('Current password')"
                :description="__('You must confirm your current password before being able to toggle 2FA.')"
                autocomplete="current-password"
                required
                autofocus
            />
        </div>

        @if (setting('google_recaptcha_enabled') || setting('cloudflare_turnstile_enabled'))
            <div class="my-3 px-3">
                <x-site-captchas classes="mt-0!" />
            </div>
        @endif
    </x-official.front.auth>
</x-app-layout>
