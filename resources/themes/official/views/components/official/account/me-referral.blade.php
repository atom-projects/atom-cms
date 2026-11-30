@props(['user'])

@php
    $threshold = max((int) setting('referrals_needed'), 0);
    $total = (int) ($user->referrals?->referrals_total ?? 0);
    $done = min($total, $threshold);
    $link = sprintf('%s/register/%s', config('habbo.site.site_url'), $user->referral_code);
@endphp

<x-official.box :title="__('Invite friends')">
    <p>
        {{ __('Invite :count friends to :hotel with your link and get :amount as a thank you.', ['count' => $threshold, 'hotel' => setting('hotel_name'), 'amount' => setting('referral_reward_amount')]) }}
    </p>

    <div>
        <p class="m-0 mb-1.5 flex justify-between text-sm leading-[1.4]">
            <span>{{ __('Friends joined') }}</span>
            <span class="text-white">{{ $done }} / {{ $threshold }}</span>
        </p>

        <ol
            class="m-0 grid list-none gap-1.5 p-0"
            style="grid-template-columns: repeat({{ max($threshold, 1) }}, minmax(0, 1fr))"
            aria-label="{{ __('Friends joined') }}"
        >
            @for ($slot = 1; $slot <= max($threshold, 1); $slot++)
                <li @class(['h-2.5 rounded-[2px]', 'bg-[#ffb900]' => $slot <= $done, 'bg-[#0e3955]' => $slot > $done])></li>
            @endfor
        </ol>
    </div>

    <div
        x-data="{
            link: @js($link),
            copy() {
                const done = () => window.toast?.(@js(__('Your invite link is copied.')));

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(this.link).then(done);

                    return;
                }

                this.$refs.input.value = this.link;
                this.$refs.input.select();
                document.execCommand('copy');
                this.$refs.input.value = this.link.replace(/^https?:\/\//, '');
                done();
            },
        }"
    >
        <label for="referral" class="m-0 mb-1.5 block text-sm leading-[1.4] font-normal text-[#7ecaee]">
            {{ __('Your invite link') }}
        </label>

        <div class="flex items-stretch gap-2">
            <input
                id="referral"
                x-ref="input"
                value="{{ preg_replace('#^https?://#', '', $link) }}"
                class="block h-10 min-h-0 w-full min-w-0 flex-1 truncate rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-0 text-base leading-[1.2] font-normal text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none"
                readonly
                x-on:focus="$event.target.select()"
            >

            <button
                type="button"
                class="flex h-10 shrink-0 cursor-pointer items-center justify-center rounded-[5px] border-2 border-solid border-[#2a9cde] bg-[#0f7dbc] px-4 py-0 text-base leading-[1.2] font-normal text-white uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] hover:border-[#53bdf9] hover:bg-[#2a9cde] active:translate-y-0.5 active:border-[#1e7b9e] active:bg-[#084d74] active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)]"
                x-on:click="copy()"
            >
                {{ __('Copy') }}
            </button>
        </div>
    </div>

    <p class="text-sm text-[#7ecaee]">
        {{ __('Boosting referrals by making own accounts will lead to removal of all progress, currency, inventory and a potential ban') }}
    </p>

    @if ($total >= $threshold)
        <form method="POST" action="{{ route('claim.referral-reward') }}">
            @csrf

            <button
                type="submit"
                class="block min-h-0 w-full cursor-pointer rounded-[5px] border-2 border-solid border-[#8eda55] bg-[#00813e] px-6 py-3 text-base leading-[1.2] font-normal text-white uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] hover:border-[#b9f373] hover:bg-[#00ab54]"
            >
                {{ __('Claim your referrals reward!') }}
            </button>
        </form>
    @endif
</x-official.box>
