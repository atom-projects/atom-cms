<x-official.modal name="official-shop-terms" :title="__('Shop Terms & Conditions')">
    <div class="px-3 leading-[1.4] [&_p]:m-0 [&_p]:mt-3 [&_p]:leading-[1.4]">
        <p class="mt-0!">
            {{ __('Here at :hotel Hotel we are accepting donations to keep the hotel up & running and as a thank you, you will in return receive in-game goods.', ['hotel' => setting('hotel_name')]) }}
        </p>

        <h3 class="font-ubuntu-condensed m-0 mt-6 text-xl leading-[1.2] font-normal text-white uppercase">{{ __('Why are donations important?') }}</h3>

        <p>{{ __('Donations are important, as it will help to pay our monthly bills needed to keep the hotel up & running, as well as adding new and exciting features for you and others to enjoy!') }}</p>

        <h3 class="font-ubuntu-condensed m-0 mt-6 text-xl leading-[1.2] font-normal text-white uppercase">{{ __('Our terms') }}</h3>

        <p>{{ __('Once a donation has been made and received by us, it is non-refundable under any circumstances. The donated amount which is converted into website balance cannot be converted back into cash or other forms of money. By making a donation, you acknowledge and accept these terms and agree not to initiate a chargeback or dispute with your bank or card issuer.') }}</p>

        <h3 class="font-ubuntu-condensed m-0 mt-6 text-xl leading-[1.2] font-normal text-white uppercase">{{ __('Notice') }}</h3>

        <p>{{ __('It is important to consider the consequences of our spending habits, especially when it comes to financial decisions. If you find yourself tempted to spend money you do not have, take a moment to reflect.') }}</p>

        <p>{{ __('Remember, your financial well-being is crucial, and making responsible choices is key. If you are facing difficulties in controlling your spending habits, do not hesitate to seek friendly and professional guidance. There are resources available that can provide valuable advice and support.') }}</p>

        <x-form.primary-button type="button" classes="mt-6 mb-3" x-on:click="$dispatch('close-modal', 'official-shop-terms')">
            {{ __('Close') }}
        </x-form.primary-button>
    </div>
</x-official.modal>
