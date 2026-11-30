<x-official.shop.box :title="__('Voucher')" {{ $attributes }}>
    <p class="m-0 text-sm leading-[1.4]">{{ __('Use a voucher for free credit') }}</p>

    <form action="{{ route('shop.use-voucher') }}" method="POST" class="mt-3 flex flex-col gap-3">
        @csrf

        <x-form.input name="code" type="text" :placeholder="__('Voucher')" aria-label="{{ __('Voucher') }}" autocomplete="off" />

        @if (setting('google_recaptcha_enabled') || setting('cloudflare_turnstile_enabled') === '1')
            <x-site-captchas />
        @endif

        <x-form.primary-button>
            {{ __('Use voucher') }}
        </x-form.primary-button>
    </form>
</x-official.shop.box>
