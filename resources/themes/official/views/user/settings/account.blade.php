<x-app-layout>
    @push('title', __('Account settings'))

    <x-official.account.settings-page :heading="__('Account settings')">
        <form action="{{ route('settings.account.update') }}" method="POST" class="m-0 block max-w-[400px]">
            @method('PUT')
            @csrf

            <x-official.account.fieldset>
                @if ($canChangeName)
                    <x-official.account.field
                        name="username"
                        :label="__('Username')"
                        :description="__('Your username is what you and others see in-game.')"
                        :value="old('username', $user->username)"
                        autocomplete="username"
                        required
                    />
                @endif

                <x-official.account.field
                    name="motto"
                    :label="__('Motto')"
                    :description="__('Spice up your profile with a nice motto.')"
                    :value="old('motto', $user->motto)"
                />
            </x-official.account.fieldset>

            <x-official.account.fieldset box>
                <x-official.account.field
                    name="mail"
                    type="email"
                    :label="__('E-mail')"
                    :description="__('Use an e-mail address you can always open. You need it if you ever lose your password.')"
                    :value="old('mail', $user->mail)"
                    autocomplete="email"
                    required
                />

                <x-official.account.field
                    name="current_password"
                    type="password"
                    :label="__('Current password')"
                    :description="__('Required to change your e-mail address.')"
                    autocomplete="current-password"
                />
            </x-official.account.fieldset>

            @if (setting('google_recaptcha_enabled') || setting('cloudflare_turnstile_enabled') === '1')
                <div class="my-3 px-3 [&>div]:mt-0">
                    <x-site-captchas />
                </div>
            @endif

            <x-form.primary-button classes="mt-9 ml-auto w-auto!">
                {{ __('Save') }}
            </x-form.primary-button>
        </form>
    </x-official.account.settings-page>
</x-app-layout>
