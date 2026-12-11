<x-app-layout>
    @push('title', __('Reset password'))

    <x-official.front.auth
        :title="__('Reset your password')"
        :action="route('reset.password.post', $token)"
        :button="__('Change')"
        back
    >
        <div class="my-3 rounded-[3px] bg-[#103960] p-3 [&>*+*]:mt-3">
            <x-official.front.field
                name="password"
                type="password"
                :label="__('New password')"
                :description="__('Use at least 12 characters with upper and lower case letters, a number and a symbol. Do not use this password anywhere else.')"
                autocomplete="new-password"
                required
                autofocus
            />

            <x-official.front.field
                name="password_confirmation"
                type="password"
                :label="__('Repeat password')"
                autocomplete="new-password"
                required
            />
        </div>

        @if (\App\Support\Captcha::anyEnabled())
            <div class="mt-6 px-3">
                <x-site-captchas classes="mt-0!" />
            </div>
        @endif
    </x-official.front.auth>
</x-app-layout>
