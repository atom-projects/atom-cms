@props(['locked' => false])

<x-official.modal name="official-forgot" :title="__('Forgot your password?')" :locked="$locked">
    <div class="mx-auto max-w-[280px] pb-1.5">
        <p class="m-0 mb-3 text-center text-sm leading-[1.4] text-white">
            {{ __('Enter the e-mail address of your account. We will send you a link to choose a new password.') }}
        </p>

        <form class="m-0 flex flex-col" action="{{ route('forgot.password.post') }}" method="POST">
            @csrf
            <input type="hidden" name="official_form" value="forgot">

            <input
                name="mail"
                type="email"
                value="{{ old('official_form') === 'forgot' ? old('mail') : '' }}"
                autocomplete="email"
                placeholder="{{ __('E-mail') }}"
                aria-label="{{ __('E-mail') }}"
                class="mb-1.5 block min-h-0 w-full rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-[5px] text-base leading-[1.2] text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] placeholder:text-[#888] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none"
                required
            >

            <x-site-captchas classes="mb-1.5 mt-0!" />

            <x-form.primary-button classes="my-[5px]">
                {{ __('Send link') }}
            </x-form.primary-button>
        </form>

        <a
            href="{{ route('login') }}"
            @unless ($locked)
                x-data
                x-on:click.prevent="$dispatch('close-modal', 'official-forgot'); @js(! request()->routeIs('welcome')) && $dispatch('open-modal', 'official-login')"
            @endunless
            class="mx-auto my-[5px] block text-center text-sm text-white"
        >
            {{ __('Back to login') }}
        </a>
    </div>
</x-official.modal>

@if (! $locked && old('official_form') === 'forgot' && $errors->any())
    <div x-data x-init="$nextTick(() => $dispatch('open-modal', 'official-forgot'))"></div>
@endif
