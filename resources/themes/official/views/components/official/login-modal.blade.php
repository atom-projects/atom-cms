@props(['locked' => false])

<x-official.modal name="official-login" :title="__('Login')" :locked="$locked">
    <div class="mx-auto max-w-[280px] pb-1.5">
        <x-official.login-fields />

        <a
            href="{{ route('forgot.password.get') }}"
            @unless ($locked)
                x-data
                x-on:click.prevent="$dispatch('close-modal', 'official-login'); $dispatch('open-modal', 'official-forgot')"
            @endunless
            class="mx-auto my-[5px] block text-center text-sm text-white"
        >
            {{ __("I've forgotten my password") }}
        </a>

        <div class="relative mt-3 pt-2.5 text-center before:absolute before:top-0 before:right-3 before:left-3 before:border-t before:border-solid before:border-[#2a9cde] before:content-['']">
            <a href="{{ route('register') }}" class="text-sm text-white">
                {{ __("Don't have an account? Join for free!") }}
            </a>
        </div>
    </div>
</x-official.modal>
