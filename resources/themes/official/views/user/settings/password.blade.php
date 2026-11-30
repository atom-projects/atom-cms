<x-app-layout>
    @push('title', __('Change password'))

    <x-official.account.settings-page :heading="__('Change password')">
        <form action="{{ route('settings.password.update') }}" method="POST" class="m-0 block max-w-[400px]">
            @method('PUT')
            @csrf

            <x-official.account.fieldset>
                <x-official.account.field
                    name="current_password"
                    type="password"
                    :label="__('Current password')"
                    autocomplete="current-password"
                    autofocus
                    required
                />
            </x-official.account.fieldset>

            <x-official.account.fieldset box>
                <x-official.account.field
                    name="password"
                    type="password"
                    :label="__('New password')"
                    :description="__('Choose a strong password you do not use anywhere else, and keep it somewhere safe.')"
                    autocomplete="new-password"
                    required
                />

                <x-official.account.field
                    name="password_confirmation"
                    type="password"
                    :label="__('Repeat password')"
                    autocomplete="new-password"
                    required
                />
            </x-official.account.fieldset>

            @if (setting('google_recaptcha_enabled') || setting('cloudflare_turnstile_enabled') === '1')
                <div class="my-3 px-3 [&>div]:mt-0">
                    <x-site-captchas />
                </div>
            @endif

            <x-form.primary-button classes="mt-9 ml-auto w-auto!">
                {{ __('Change') }}
            </x-form.primary-button>
        </form>
    </x-official.account.settings-page>
</x-app-layout>
