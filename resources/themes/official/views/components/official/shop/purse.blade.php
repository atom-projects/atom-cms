@php
    $user = auth()->user();
    $balances = [
        ['credits', __('Credits'), $user->credits],
        ['duckets', __('Duckets'), $user->currency('duckets')],
        ['diamonds', __('Diamonds'), $user->currency('diamonds')],
    ];
@endphp

<x-official.shop.box :title="__('Your purse')" {{ $attributes }}>
    <p class="m-0 text-sm leading-[1.4]">{{ __('Shop balance') }}</p>

    <p class="font-ubuntu-condensed m-0 text-4xl leading-[1.2] text-white [text-shadow:0_1px_rgba(0,0,0,0.3)]">
        {{ \App\Support\StorefrontMoney::fromMinor((int) $user->website_balance)->formatToLocale(app()->getLocale()) }}
    </p>

    <ul class="m-0 mt-3 flex list-none flex-wrap gap-x-4 gap-y-1 p-0 text-sm leading-[1.4] text-white" aria-label="{{ __('Hotel balances') }}">
        @foreach ($balances as [$icon, $label, $amount])
            <li class="flex items-center gap-1.5">
                <img class="h-4 w-auto [image-rendering:pixelated]" src="{{ asset('assets/images/icons/currency/' . $icon . '.png') }}" alt="{{ $label }}" title="{{ $label }}">
                {{ number_format((int) $amount) }}
            </li>
        @endforeach
    </ul>

    <div class="-mx-3 mt-6 border-t-2 border-[#0e3955] px-3 pt-3 min-[532px]:-mx-6 min-[532px]:px-6">
        <h3 class="font-ubuntu-condensed m-0 text-xl leading-[1.2] font-normal text-white uppercase">
            {{ __('Top up account') }}
        </h3>

        <p class="m-0 mt-1.5 text-sm leading-[1.4]">
            {{ __('Donate to :hotel', ['hotel' => setting('hotel_name')]) }}
        </p>

        @if (\App\Support\PaypalConfiguration::isConfigured())
            <form action="{{ route('paypal.process-transaction') }}" method="POST" class="mt-3 flex flex-col gap-3">
                @csrf

                <x-form.input name="amount" type="number" value="5" min="1" :placeholder="__('amount')" aria-label="{{ __('amount') }}" />

                <x-form.primary-button>
                    {{ __('Donate') }}
                </x-form.primary-button>
            </form>
        @else
            <p class="m-0 mt-3 text-sm leading-[1.4] text-[#7ecaee]">
                {{ __('Please setup the paypal credentials to allow for top ups') }}
            </p>
        @endif
    </div>
</x-official.shop.box>
