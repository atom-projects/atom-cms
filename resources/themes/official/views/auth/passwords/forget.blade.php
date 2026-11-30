<x-app-layout>
    @push('title', __('Forgot password'))

    <x-official.front.auth
        :title="__('Forgot your password?')"
        :intro="__('Enter the e-mail address of your account. We will send you a link to choose a new password.')"
        :action="route('forgot.password.post')"
        :button="__('Send link')"
        back
    >
        <div class="my-3 rounded-[3px] bg-[#103960] p-3 [&>*+*]:mt-3">
            <x-official.front.field
                name="mail"
                type="email"
                :label="__('E-mail')"
                :value="old('mail')"
                autocomplete="email"
                required
                autofocus
            />
        </div>
    </x-official.front.auth>
</x-app-layout>
