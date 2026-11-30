<div
    x-data="{
        item: null,
        receiver: '',
        terms: false,
        recipients: [],
        timer: null,
        open(item) {
            this.item = item;
            this.receiver = '';
            this.recipients = [];
            this.terms = false;
            this.$dispatch('open-modal', 'official-shop-purchase');
        },
        search() {
            clearTimeout(this.timer);

            if (this.receiver.length < 2) {
                this.recipients = [];

                return;
            }

            this.timer = setTimeout(async () => {
                try {
                    const response = await fetch(`/api/users/search?q=${encodeURIComponent(this.receiver)}`);
                    this.recipients = response.ok ? await response.json() : [];
                } catch {
                    this.recipients = [];
                }
            }, 250);
        },
    }"
    x-on:official-shop-purchase.window="open($event.detail)"
>
    <x-official.modal name="official-shop-purchase" :title="__('Confirm purchase')">
        <div class="px-3 leading-[1.4]">
            <div class="flex items-center gap-4">
                <div class="flex size-[106px] shrink-0 items-center justify-center bg-[#0e3955] shadow-[3px_3px_0_rgba(0,0,0,0.3)]">
                    <template x-if="item?.image">
                        <img class="max-h-[90px] max-w-[90px] object-contain [image-rendering:pixelated]" :src="item.image" alt="">
                    </template>

                    <template x-if="item && ! item.image">
                        <span class="official-sprite block size-[98px] [image-rendering:pixelated]" :style="`--sprite: ${item.pile[0]}; --sprite-2x: ${item.pile[1]}`" aria-hidden="true"></span>
                    </template>
                </div>

                <div class="min-w-0">
                    <p class="m-0 font-bold text-white" x-text="item?.name"></p>

                    <p class="m-0 mt-1.5 text-sm leading-[1.4]">{{ __('Total:') }}</p>

                    <p class="font-ubuntu-condensed m-0 text-3xl leading-[1.2] text-white [text-shadow:0_1px_rgba(0,0,0,0.3)]" x-text="item?.price"></p>

                    <ul class="m-0 mt-1.5 list-none p-0 text-sm leading-[1.4] text-white">
                        <template x-for="product in item?.items ?? []" :key="product">
                            <li x-text="product"></li>
                        </template>
                    </ul>
                </div>
            </div>

            <form method="POST" :action="item?.action" class="mt-6 flex flex-col gap-4">
                @csrf

                <template x-if="item?.giftable">
                    <div class="rounded-[3px] bg-[#103960] p-3">
                        <label for="official-shop-receiver" class="m-0 block text-base leading-[1.4] font-normal text-white">
                            {{ __('Gift recipient (optional)') }}
                        </label>

                        <input
                            id="official-shop-receiver"
                            name="receiver"
                            maxlength="25"
                            list="official-shop-recipients"
                            autocomplete="off"
                            x-model="receiver"
                            x-on:input="search()"
                            class="mt-3 block min-h-0 w-full rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-[5px] text-base leading-[1.2] font-normal text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] placeholder:text-[#888] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none"
                            placeholder="{{ __('Leave empty to buy for yourself') }}"
                        >

                        <datalist id="official-shop-recipients">
                            <template x-for="recipient in recipients" :key="recipient.username">
                                <option :value="recipient.username"></option>
                            </template>
                        </datalist>
                    </div>
                </template>

                <p class="m-0 text-sm leading-[1.4]">
                    {{ __('This purchase is non-refundable.') }}
                </p>

                <label class="relative m-0 block gap-0 pr-[3px] pl-[27px] text-base leading-[1.4] font-normal text-[#7ecaee]">
                    <input x-model="terms" type="checkbox" class="absolute top-0 left-[3px] m-0 h-[1.4em] w-[13px] appearance-auto accent-auto" required>
                    {{ __('I have read and accept the shop terms.') }}
                </label>

                <button type="submit" class="flex min-h-0 w-full cursor-pointer items-center justify-center gap-2 rounded-[5px] border-2 border-solid border-[#8eda55] bg-[#00813e] px-6 py-3 text-base leading-[1.2] font-normal text-white uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] hover:border-[#b9f373] hover:bg-[#00ab54] active:translate-y-0.5 active:border-[#5abb37] active:bg-[#006743] active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)]">
                    {{ __('Confirm purchase') }}
                </button>

                <button type="button" class="mx-auto mb-3 cursor-pointer border-0 bg-transparent p-0 text-base font-normal text-white" x-on:click="$dispatch('close-modal', 'official-shop-purchase')">
                    {{ __('Cancel') }}
                </button>
            </form>
        </div>
    </x-official.modal>
</div>
