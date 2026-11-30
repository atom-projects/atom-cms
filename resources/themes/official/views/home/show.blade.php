@php
    $button = 'inline-block min-h-0 cursor-pointer rounded-[5px] border-2 border-solid px-4 py-2 text-base leading-[1.2] font-normal uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] active:translate-y-0.5 active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)] disabled:cursor-default disabled:opacity-40';
    $tones = [
        'blue' => 'border-[#2a9cde] bg-[#0f7dbc] text-white hover:border-[#53bdf9] hover:bg-[#2a9cde] active:border-[#1e7b9e] active:bg-[#084d74]',
        'green' => 'border-[#8eda55] bg-[#00813e] text-white hover:border-[#b9f373] hover:bg-[#00ab54] active:border-[#5abb37] active:bg-[#006743]',
        'yellow' => 'border-[#ffea00] bg-[#ffb900] text-[#593b00] hover:border-[#fff57a] hover:bg-[#ffd200] active:border-[#e0a800] active:bg-[#e09d00]',
        'red' => 'border-[#f37387] bg-[#c0174e] text-white hover:border-[#ff9598] hover:bg-[#f9586d] active:border-[#b73e56] active:bg-[#820022]',
    ];
    $small = 'w-full cursor-pointer rounded-[5px] border-2 border-solid py-1.5 text-sm leading-[1.2] font-normal uppercase shadow-[0_2px_0_1px_rgba(0,0,0,0.3)] disabled:cursor-not-allowed disabled:opacity-50';
    $input = 'block min-h-0 rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-[5px] text-base leading-[1.2] font-normal text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none';
    $label = 'm-0 grid gap-1 text-sm leading-[1.4] font-normal text-[#7ecaee]';
    $tab = 'block w-full cursor-pointer px-3 py-1.5 text-left text-sm capitalize';
    $tile = 'relative flex size-16 cursor-pointer items-center justify-center border-2 border-solid';
    $joined = $user->account_created ? \Illuminate\Support\Carbon::createFromTimestamp($user->account_created)->translatedFormat('F j, Y') : null;
@endphp

<x-app-layout>
    @push('title', __('Home of :u', ['u' => $user->username]))

    <div x-data="homeManager(@js($user->username), @js($isMe))">
        <section
            class="relative left-1/2 -mt-6 w-screen -translate-x-1/2 bg-[#069] bg-[url(/assets/official/art/hotel.png)] bg-cover bg-[position:50%_60%] [image-rendering:pixelated] after:absolute after:-bottom-0.5 after:left-0 after:block after:h-0.5 after:w-full after:bg-[linear-gradient(rgba(0,0,0,0.3),transparent)] after:content-['']"
            :style="bg() ? { backgroundImage: `url('${bg()}')` } : {}"
        >
            <div class="mx-auto flex h-[142px] max-w-[1200px] items-center px-3 min-[767px]:pl-[102px] min-[959px]:pl-[142px]">
                <span class="relative z-10 block size-[92px] shrink-0 overflow-hidden rounded-full border-2 border-solid border-[#267b91] bg-[#02353c] shadow-[0_1px_0_2px_rgba(0,0,0,0.3)]">
                    <img
                        class="absolute top-0 left-1/2 max-w-none -translate-x-1/2"
                        src="{{ setting('avatar_imager') }}{{ $user->look }}&direction=4&head_direction=3"
                        alt="{{ $user->username }}"
                    >
                </span>

                <div class="relative -ml-6 min-w-0 flex-1 rounded-[3px] bg-black/50 py-1.5 pr-6 pl-9 min-[767px]:max-w-[500px]">
                    <h1 class="font-ubuntu-condensed m-0 truncate pr-24 text-4xl leading-[1.2] font-normal text-white normal-case [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                        {{ $user->username }}
                    </h1>

                    @if (filled($user->motto))
                        <p class="m-0 truncate text-sm leading-[1.4] [text-shadow:0_1px_rgba(0,0,0,0.3)]">{{ $user->motto }}</p>
                    @endif

                    @if ($joined)
                        <p class="m-0 truncate text-sm leading-[1.4] text-white [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                            {{ __('Joined :date', ['date' => $joined]) }}
                        </p>
                    @endif

                    <p class="absolute top-2 right-3 m-0 flex items-center gap-1.5 text-sm leading-[1.4] text-white [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                        <span @class(['block size-2.5 shrink-0 rounded-full shadow-[0_0_0_2px_rgba(0,0,0,0.3)]', 'bg-[#8eda55]' => $user->online, 'bg-[#c0174e]' => ! $user->online]) aria-hidden="true"></span>
                        {{ $user->online ? __('Online now') : __('Offline') }}
                    </p>
                </div>
            </div>
        </section>

        <div class="mx-auto mt-6 flex max-w-[928px] flex-col items-center gap-3">
            @if ($isMe)
                <div class="flex w-full flex-wrap items-center justify-end gap-3">
                    <template x-if="!editing">
                        <button type="button" class="{{ $button }} {{ $tones['blue'] }}" @click="editing = true">{{ __('Edit my home') }}</button>
                    </template>

                    <template x-if="editing">
                        <div class="flex w-full flex-wrap items-center gap-3">
                            <button type="button" class="{{ $button }} {{ $tones['blue'] }}" @click="openBag('inventory')" x-show="!saving">{{ __('Inventory') }}</button>
                            <button type="button" class="{{ $button }} {{ $tones['yellow'] }}" @click="openBag('shop')" x-show="!saving">{{ __('Shop') }}</button>

                            <span class="hidden grow min-[532px]:block" aria-hidden="true"></span>

                            <button type="button" class="{{ $button }} {{ $tones['red'] }}" @click="cancel()" x-show="!saving">{{ __('Cancel') }}</button>
                            <button type="button" class="{{ $button }} {{ $tones['green'] }}" @click="save()" :disabled="saving">
                                <span x-show="!saving">{{ __('Save') }}</span>
                                <span x-show="saving">{{ __('Saving...') }}</span>
                            </button>
                        </div>
                    </template>
                </div>
            @endif

            <template x-if="previewing">
                <div class="flex w-full flex-col gap-3 rounded-[3px] border-2 border-solid border-[#ffb900] bg-[#103960] p-3 leading-[1.4] text-white min-[532px]:flex-row min-[532px]:items-center min-[532px]:justify-between">
                    <span>{{ __('Preview mode - drag items to arrange, then purchase') }}</span>

                    <div class="flex shrink-0 items-center gap-3">
                        <button type="button" class="{{ $button }} {{ $tones['red'] }}" @click="endPreview()">{{ __('Cancel') }}</button>
                        <button type="button" class="{{ $button }} {{ $tones['green'] }}" @click="openConfirmModal()">{{ __('Buy & Save') }}</button>
                    </div>
                </div>
            </template>

            @if ($isMe)
                <template x-if="editing && selectedItem && !selectedItem._preview">
                    <section class="w-full bg-[#0b6395]">
                        <header class="flex items-center justify-between gap-3 bg-[#0e3955] px-4 py-2">
                            <h3 class="font-ubuntu-condensed m-0 truncate text-xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]" x-text="selectedItem.home_item?.name || @js(__('Selected item'))"></h3>

                            <button
                                type="button"
                                class="m-0 min-h-0 shrink-0 cursor-pointer rounded-[5px] border-2 border-solid border-[#f37387] bg-[#c0174e] px-3 py-1 text-xs leading-[1.4] font-normal text-white uppercase shadow-[0_2px_0_1px_rgba(0,0,0,0.3)] hover:border-[#ff9598] hover:bg-[#f9586d] active:translate-y-0.5 active:shadow-none"
                                @click="remove(selectedItem)"
                            >
                                {{ __('Return to inventory') }}
                            </button>
                        </header>

                        <div class="flex flex-wrap items-end gap-4 p-4">
                            @foreach ([['x', __('X position'), 2000], ['y', __('Y position'), 2000], ['z', __('Layer'), 1000]] as [$key, $text, $max])
                                <label class="{{ $label }}">
                                    {{ $text }}
                                    <input
                                        type="number"
                                        min="0"
                                        max="{{ $max }}"
                                        class="{{ $input }} w-28 tabular-nums"
                                        :value="selectedItem.{{ $key }} || 0"
                                        @input="selectedItem.{{ $key }} = Math.max(0, Math.min({{ $max }}, parseInt($event.target.value, 10) || 0))"
                                    >
                                </label>
                            @endforeach

                            <label class="m-0 flex h-[35px] cursor-pointer items-center gap-2 text-sm leading-[1.4] font-normal text-white">
                                <input type="checkbox" class="m-0 size-4 accent-[#00813e]" :checked="!!selectedItem.is_reversed" @change="selectedItem.is_reversed = $event.target.checked">
                                {{ __('Flip image') }}
                            </label>

                            <template x-if="selectedItem.home_item?.type === 'n'">
                                <label class="{{ $label }} basis-full">
                                    {{ __('Note text') }}
                                    <textarea
                                        maxlength="2000"
                                        class="{{ $input }} min-h-[96px] w-full resize-y"
                                        :value="selectedItem.extra_data || ''"
                                        @input="selectedItem.extra_data = $event.target.value"
                                    ></textarea>
                                </label>
                            </template>
                        </div>
                    </section>
                </template>
            @endif

            <div class="w-full overflow-x-auto shadow-[0_1px_2px_rgba(0,0,0,0.3)]">
                <div
                    x-ref="canvas"
                    class="home-canvas relative h-[1360px] w-[928px] overflow-hidden border-2 border-solid bg-[#0e3955] bg-cover bg-center bg-no-repeat"
                    :class="previewing ? 'border-[#ffb900]' : 'border-[#2685bc]'"
                    :style="{ backgroundImage: bg() ? `url(${bg()})` : 'none' }"
                >
                    <p x-show="!visible().length" x-cloak class="m-0 bg-[#103960] p-[25px] text-center text-[#7ecaee]">
                        {{ $isMe ? __('Make this space your own. Edit your home to place items.') : __('This home has not been decorated yet.') }}
                    </p>

                    <template x-for="item in visible()" :key="item.id">
                        <div
                            class="absolute select-none"
                            :class="{
                                'cursor-grab active:cursor-grabbing': editing && !item._preview,
                                'outline-2 outline-offset-2 outline-[#ffb900] outline-solid': selectedItem?.id === item.id,
                                'opacity-60 outline-2 outline-dashed outline-[#7ecaee] cursor-grab active:cursor-grabbing': item._preview,
                            }"
                            :style="{ left: (item.x || 0) + 'px', top: (item.y || 0) + 'px', zIndex: item.z || 0 }"
                            :data-home-item="item.id"
                            @click="select(item)"
                        >
                            <template x-if="item.home_item?.type === 's'">
                                <img :src="img(item.home_item?.image)" :alt="item.home_item?.name || ''" class="pointer-events-none max-w-none" :class="{ '-scale-x-100': item.is_reversed }" draggable="false">
                            </template>

                            <template x-if="item.home_item?.type === 'n'">
                                <div class="pointer-events-none min-h-20 min-w-[150px] max-w-[300px] border border-solid border-amber-200 bg-amber-50 p-3 text-xs whitespace-pre-wrap text-gray-800" x-text="item.extra_data || item.parsed_data || ''"></div>
                            </template>

                            <template x-if="item.home_item?.type === 'w'">
                                <div class="w-[280px] max-w-[300px] min-w-[270px] overflow-hidden border border-solid border-[#2685bc] bg-[#0b6395] text-white" :class="{ 'pointer-events-none': editing || previewing }">
                                    <h3 class="m-0 bg-[#0e3955] px-3 py-2 text-sm font-semibold text-white" x-text="item.home_item.name"></h3>
                                    <div class="text-sm" x-html="item.content || ''"></div>
                                </div>
                            </template>

                            <template x-if="editing && selectedItem?.id === item.id">
                                <button
                                    type="button"
                                    data-no-drag
                                    class="absolute -top-2.5 -right-2.5 z-50 flex size-6 cursor-pointer items-center justify-center rounded-full border-2 border-solid border-white bg-[#c0174e] p-0 text-sm leading-none text-white shadow-[0_2px_0_rgba(0,0,0,0.35)] hover:bg-[#e2407e]"
                                    aria-label="{{ __('Return to inventory') }}"
                                    @click.stop="remove(item)"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                </button>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Bag --}}
        <div
            x-show="showBag"
            style="display: none"
            x-on:keydown.escape.prevent.stop="showBag = false"
            role="dialog"
            aria-modal="true"
            x-id="['bag-modal']"
            :aria-labelledby="$id('bag-modal')"
            class="official-page font-ubuntu fixed inset-0 z-[1050] overflow-y-auto text-base leading-[1.4] text-[#7ecaee]"
        >
            <div x-show="showBag" x-transition.opacity class="fixed inset-0 bg-[#0c3a65]/60 backdrop-blur-[3px]"></div>

            <div x-show="showBag" x-transition x-on:click="showBag = false" class="relative flex min-h-screen items-center justify-center p-4">
                <div x-on:click.stop x-trap.noscroll.inert="showBag" class="relative flex w-full max-w-[820px] flex-col overflow-hidden rounded-[10px] border-[3px] border-solid border-[#2685bc] bg-[#0b6395] text-white shadow-[0_1px_2px_rgba(0,0,0,0.3)]" style="max-height: 75vh">
                    <div class="flex shrink-0 items-center gap-2 bg-[#0e3955] px-3 py-2" :id="$id('bag-modal')">
                        <button type="button" class="cursor-pointer rounded-[5px] border-2 border-solid px-4 py-1.5 text-sm uppercase" :class="bagTab === 'inventory' ? @js($tones['blue']) : 'border-transparent bg-transparent text-[#7ecaee] hover:text-white'" @click="bagTab = 'inventory'; fetchInv()">{{ __('Inventory') }}</button>
                        <button type="button" class="cursor-pointer rounded-[5px] border-2 border-solid px-4 py-1.5 text-sm uppercase" :class="bagTab === 'shop' ? @js($tones['yellow']) : 'border-transparent bg-transparent text-[#7ecaee] hover:text-white'" @click="bagTab = 'shop'; fetchShopCats(); fetchBalance()">{{ __('Shop') }}</button>

                        <button
                            type="button"
                            class="official-sprite ml-auto block size-5 shrink-0 cursor-pointer border-0 bg-transparent p-0 [--sprite:-762px_-588px] [--sprite-2x:-152px_-508px]"
                            aria-label="{{ __('Close') }}"
                            @click="showBag = false"
                        ></button>
                    </div>

                    <div class="flex min-h-0 flex-1">
                        <template x-if="bagTab === 'inventory'">
                            <div class="flex min-h-[300px] w-full min-w-0 flex-col min-[767px]:flex-row">
                                <div class="flex shrink-0 gap-0.5 overflow-x-auto border-b border-solid border-[#2685bc] p-2 min-[767px]:w-44 min-[767px]:flex-col min-[767px]:border-r min-[767px]:border-b-0">
                                    <template x-for="t in ['stickers', 'notes', 'widgets', 'backgrounds']" :key="t">
                                        <button type="button" class="{{ $tab }}" :class="invTab === t ? 'bg-[#0f7dbc] text-white' : 'text-[#cfe8f5] hover:bg-[#0e3955]'" @click="invTab = t; invActive = null; invSelected = []; placeQty = 1" x-text="t"></button>
                                    </template>
                                </div>

                                <div class="flex min-h-0 flex-1 flex-col">
                                    <div class="flex shrink-0 items-center justify-between px-3 pt-2 pb-1" x-show="invItems().length > 0">
                                        <button type="button" class="cursor-pointer text-[11px] text-[#7ecaee] hover:text-white" @click="invSelectAll()" x-text="invSelected.length === invItems().length ? @js(__('Deselect all')) : @js(__('Select all'))"></button>
                                        <span class="text-[11px] text-[#7ecaee]" x-show="invSelected.length > 1" x-text="invSelected.length + ' ' + @js(__('selected'))"></span>
                                    </div>

                                    <div class="flex-1 overflow-y-auto px-3 pb-3">
                                        <template x-if="invLoading"><p class="py-10 text-center text-sm text-[#7ecaee]">{{ __('Loading...') }}</p></template>
                                        <template x-if="!invLoading">
                                            <div class="flex flex-wrap gap-1.5">
                                                <template x-for="item in invItems()" :key="item.home_item_id">
                                                    <div
                                                        class="{{ $tile }}"
                                                        :class="invIsSelected(item) ? 'border-[#ffb900] bg-[#ffb900]/10' : 'border-[#2685bc] bg-[#0e3955] hover:border-[#7ecaee]'"
                                                        @click="invToggle(item)"
                                                        @dblclick="quickPlace(item)"
                                                    >
                                                        <img :src="img(item.home_item?.image)" alt="" class="max-h-[56px] max-w-[56px] object-contain" :style="invTab === 'backgrounds' ? 'image-rendering: pixelated' : ''">
                                                        <span x-show="item.item_ids?.length > 1" class="absolute -top-1 -right-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-[#0f7dbc] px-0.5 text-[9px] text-white" x-text="item.item_ids?.length"></span>
                                                        <div x-show="invIsSelected(item)" class="absolute top-0 left-0 flex size-4 items-center justify-center bg-[#ffb900]">
                                                            <svg class="size-2.5 text-[#593b00]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                        </div>
                                                    </div>
                                                </template>
                                                <template x-if="invItems().length === 0"><p class="w-full py-10 text-center text-sm text-[#7ecaee]">{{ __('No items here.') }}</p></template>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <div class="flex shrink-0 flex-col border-t border-solid border-[#2685bc] p-3 min-[767px]:w-44 min-[767px]:border-t-0 min-[767px]:border-l">
                                    <template x-if="invSelected.length > 1">
                                        <div class="flex flex-col items-center gap-2 text-center">
                                            <p class="text-sm font-semibold"><span x-text="invSelected.length"></span> {{ __('items selected') }}</p>
                                            <button type="button" class="{{ $small }} {{ $tones['green'] }}" @click="place()">{{ __('Place all') }}</button>
                                        </div>
                                    </template>
                                    <template x-if="invSelected.length === 1 && invActive">
                                        <div class="flex flex-col items-center gap-2 text-center">
                                            <p class="text-sm font-semibold" x-text="invActive.home_item?.name"></p>
                                            <img :src="img(invActive.home_item?.image)" alt="" class="max-h-[72px] max-w-[72px] object-contain">
                                            <p class="text-xs text-[#7ecaee]"><span x-text="invActive.item_ids?.length"></span> {{ __('available') }}</p>
                                            <template x-if="invActive.home_item?.type === 's' && invActive.item_ids?.length > 1">
                                                <input type="number" x-model.number="placeQty" min="1" :max="Math.min(15, invActive.item_ids?.length)" class="{{ $input }} w-20 text-center">
                                            </template>
                                            <button type="button" class="{{ $small }} {{ $tones['green'] }} mt-auto" @click="place()">{{ __('Place') }}</button>
                                        </div>
                                    </template>
                                    <template x-if="invSelected.length === 0"><p class="mt-8 text-center text-xs text-[#7ecaee]">{{ __('Click items to select, double-click to quick-place.') }}</p></template>
                                </div>
                            </div>
                        </template>

                        <template x-if="bagTab === 'shop'">
                            <div class="flex min-h-[300px] w-full min-w-0 flex-col min-[767px]:flex-row">
                                <div class="flex shrink-0 flex-col gap-0.5 overflow-y-auto border-b border-solid border-[#2685bc] p-2 max-[766px]:max-h-40 min-[767px]:w-44 min-[767px]:border-r min-[767px]:border-b-0">
                                    <button type="button" class="{{ $tab }}" :class="shopTab === 'notes' ? 'bg-[#ffb900] text-[#593b00]' : 'text-[#cfe8f5] hover:bg-[#0e3955]'" @click="setShopTab('notes')">{{ __('Notes') }}</button>
                                    <button type="button" class="{{ $tab }}" :class="shopTab === 'widgets' ? 'bg-[#ffb900] text-[#593b00]' : 'text-[#cfe8f5] hover:bg-[#0e3955]'" @click="setShopTab('widgets')">{{ __('Widgets') }}</button>
                                    <button type="button" class="{{ $tab }}" :class="shopTab === 'backgrounds' ? 'bg-[#ffb900] text-[#593b00]' : 'text-[#cfe8f5] hover:bg-[#0e3955]'" @click="setShopTab('backgrounds')">{{ __('Backgrounds') }}</button>

                                    <div class="mt-1 border-t border-solid border-[#2685bc] pt-1">
                                        <p class="mb-1 px-3 text-[10px] tracking-wider text-[#7ecaee] uppercase">{{ __('Stickers') }}</p>
                                        <template x-for="cat in shopCategories" :key="cat.id">
                                            <button type="button" class="flex w-full cursor-pointer items-center gap-1.5 truncate px-3 py-1 text-left text-sm" :class="shopTab === 'cat-' + cat.id ? 'bg-[#ffb900] text-[#593b00]' : 'text-[#cfe8f5] hover:bg-[#0e3955]'" @click="openCat(cat.id)">
                                                <img :src="img(cat.icon)" alt="" class="size-4 shrink-0 object-contain">
                                                <span x-text="cat.name" class="truncate"></span>
                                            </button>
                                        </template>
                                    </div>
                                </div>

                                <div class="flex min-h-0 flex-1 flex-col">
                                    <div class="flex shrink-0 items-center justify-between px-3 pt-2 pb-1" x-show="shopItems.length > 0 && shopTab !== 'home'">
                                        <button type="button" class="cursor-pointer text-[11px] text-[#7ecaee] hover:text-white" @click="shopSelectAll()" x-text="shopSelected.length === shopItems.length ? @js(__('Deselect all')) : @js(__('Select all'))"></button>
                                        <span class="text-[11px] text-[#7ecaee]" x-show="shopSelected.length > 1" x-text="shopSelected.length + ' ' + @js(__('selected'))"></span>
                                    </div>

                                    <div class="flex-1 overflow-y-auto px-3 pb-3">
                                        <template x-if="shopTab === 'home'"><p class="py-10 text-center text-sm text-[#7ecaee]">{{ __('Pick a category to browse items.') }}</p></template>
                                        <template x-if="shopTab !== 'home'">
                                            <div>
                                                <template x-if="shopLoading"><p class="py-10 text-center text-sm text-[#7ecaee]">{{ __('Loading...') }}</p></template>
                                                <template x-if="!shopLoading">
                                                    <div class="flex flex-wrap gap-1.5">
                                                        <template x-for="item in shopItems" :key="item.id">
                                                            <div
                                                                class="{{ $tile }}"
                                                                :class="shopIsSelected(item) ? 'border-[#ffb900] bg-[#ffb900]/10' : 'border-[#2685bc] bg-[#0e3955] hover:border-[#7ecaee]'"
                                                                @click="shopToggle(item)"
                                                            >
                                                                <img :src="img(item.image)" alt="" class="max-h-[56px] max-w-[56px] object-contain" :style="item.type === 'b' ? 'image-rendering: pixelated' : ''">
                                                                <span class="absolute right-0 bottom-0 bg-black/70 px-1 text-[9px] leading-tight text-white" x-text="item.price"></span>
                                                                <div x-show="shopIsSelected(item)" class="absolute top-0 left-0 flex size-4 items-center justify-center bg-[#ffb900]">
                                                                    <svg class="size-2.5 text-[#593b00]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <template x-if="shopItems.length === 0"><p class="w-full py-10 text-center text-sm text-[#7ecaee]">{{ __('No items.') }}</p></template>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <div class="flex shrink-0 flex-col border-t border-solid border-[#2685bc] p-3 min-[767px]:w-48 min-[767px]:border-t-0 min-[767px]:border-l">
                                    <div class="mb-3 border-b border-solid border-[#2685bc] pb-2" x-show="userBalance">
                                        <p class="mb-1.5 text-[10px] tracking-wider text-[#7ecaee] uppercase">{{ __('Your balance') }}</p>
                                        <div class="grid grid-cols-2 gap-x-2 gap-y-1">
                                            <template x-for="[key, label] in [['-1', @js(__('Credits'))], ['0', @js(__('Duckets'))], ['5', @js(__('Diamonds'))], ['101', @js(__('Points'))]]" :key="key">
                                                <div class="flex items-center gap-1" :title="label">
                                                    <img :src="currIcon(key)" alt="" class="size-3.5">
                                                    <span class="text-[11px] text-white" x-text="getBalance(key).toLocaleString()"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>

                                    <template x-if="shopSelected.length > 1">
                                        <div class="flex flex-col items-center gap-2 text-center">
                                            <p class="text-sm font-semibold"><span x-text="shopSelected.length"></span> {{ __('items selected') }}</p>
                                            <div class="w-full space-y-0.5">
                                                <template x-for="group in totalsByCurrency()" :key="group.currency_type">
                                                    <div class="flex items-center justify-between text-xs">
                                                        <div class="flex items-center gap-1">
                                                            <img :src="currIcon(group.currency_type)" alt="" class="size-3.5">
                                                            <span x-text="currName(group.currency_type)"></span>
                                                        </div>
                                                        <span class="font-semibold" :class="getBalance(group.currency_type) < group.total ? 'text-[#f37387]' : ''" x-text="group.total"></span>
                                                    </div>
                                                </template>
                                            </div>
                                            <button type="button" class="{{ $small }} {{ $tones['yellow'] }}" @click="buy()" :disabled="buying || !canAffordSelection()">
                                                <span x-show="!buying && canAffordSelection()">{{ __('Buy all') }}</span>
                                                <span x-show="!buying && !canAffordSelection()">{{ __('Insufficient funds') }}</span>
                                                <span x-show="buying">{{ __('Buying...') }}</span>
                                            </button>
                                            <button type="button" class="{{ $small }} {{ $tones['green'] }}" @click="buyAndPlace()" :disabled="buying || !canAffordSelection()">{{ __('Buy & place all') }}</button>
                                            <button type="button" class="{{ $small }} {{ $tones['blue'] }} mt-1" @click="previewSelected()">{{ __('Preview') }}</button>
                                        </div>
                                    </template>

                                    <template x-if="shopSelected.length === 1 && shopActive">
                                        <div class="flex flex-col items-center gap-2 text-center">
                                            <p class="text-sm font-semibold" x-text="shopActive.name"></p>
                                            <img :src="img(shopActive.image)" alt="" class="max-h-[72px] max-w-[72px] object-contain">
                                            <div class="flex items-center gap-1 text-sm">
                                                <img :src="currIcon(shopActive.currency_type)" alt="" class="size-4">
                                                <span class="font-semibold" x-text="shopActive.price * buyQty"></span>
                                            </div>
                                            <p class="text-[11px]" :class="canAffordItem(shopActive, buyQty) ? 'text-[#8eda55]' : 'font-semibold text-[#f37387]'" x-text="canAffordItem(shopActive, buyQty) ? `${currName(shopActive.currency_type)}: ${getBalance(shopActive.currency_type).toLocaleString()} available` : `Not enough ${currName(shopActive.currency_type)} (have ${getBalance(shopActive.currency_type).toLocaleString()})`"></p>
                                            <template x-if="shopActive.type !== 'b' && shopActive.type !== 'w'">
                                                <input type="number" x-model.number="buyQty" @input="clampBuyQty()" min="1" max="100" class="{{ $input }} w-20 text-center">
                                            </template>
                                            <button type="button" class="{{ $small }} {{ $tones['yellow'] }}" @click="buy()" :disabled="buying || !canAffordItem(shopActive, buyQty)">
                                                <span x-show="!buying && canAffordItem(shopActive, buyQty)">{{ __('Buy') }}</span>
                                                <span x-show="!buying && !canAffordItem(shopActive, buyQty)">{{ __('Insufficient funds') }}</span>
                                                <span x-show="buying">{{ __('Buying...') }}</span>
                                            </button>
                                            <button type="button" class="{{ $small }} {{ $tones['green'] }}" @click="buyAndPlace()" :disabled="buying || !canAffordItem(shopActive, buyQty)">{{ __('Buy & place') }}</button>
                                            <button type="button" class="{{ $small }} {{ $tones['blue'] }} mt-1" @click="preview(shopActive)">{{ __('Preview') }}</button>
                                        </div>
                                    </template>

                                    <template x-if="shopSelected.length === 0"><p class="mt-8 text-center text-xs text-[#7ecaee]">{{ __('Click items to select, or select all.') }}</p></template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        {{-- Confirm purchase --}}
        <div
            x-show="showConfirmModal"
            style="display: none"
            x-on:keydown.escape.prevent.stop="showConfirmModal = false"
            role="dialog"
            aria-modal="true"
            x-id="['confirm-modal']"
            :aria-labelledby="$id('confirm-modal')"
            class="official-page font-ubuntu fixed inset-0 z-[1050] overflow-y-auto text-base leading-[1.4] text-[#7ecaee]"
        >
            <div x-show="showConfirmModal" x-transition x-on:click="showConfirmModal = false" class="relative flex min-h-screen items-center justify-center overflow-hidden p-4">
                <div x-show="showConfirmModal" x-transition.opacity class="fixed inset-0 bg-[#0c3a65]/60 backdrop-blur-[3px]"></div>

                <div x-on:click.stop x-trap.noscroll.inert="showConfirmModal" class="relative flex max-h-[85vh] w-full max-w-[500px] flex-col rounded-[10px] border-[3px] border-solid border-[#2685bc] bg-[#006392] pb-4 shadow-[0_1px_2px_rgba(0,0,0,0.3)]">
                    <button
                        type="button"
                        class="official-sprite absolute top-[11px] right-3 z-10 block size-5 cursor-pointer border-0 bg-transparent p-0 [--sprite:-762px_-588px] [--sprite-2x:-152px_-508px]"
                        aria-label="{{ __('Close') }}"
                        x-on:click="showConfirmModal = false"
                    ></button>

                    <h3 class="font-ubuntu-condensed m-0 shrink-0 rounded-[8px] bg-[#0e3955] px-10 text-center text-2xl leading-[42px] font-normal text-white [text-shadow:0_1px_#000]" :id="$id('confirm-modal')" x-text="@js(__('Purchase :count item(s)')).replace(':count', confirmItems.length)"></h3>

                    <div class="mt-4 min-h-0 space-y-1 overflow-y-auto px-4">
                        <template x-for="item in confirmItems" :key="item.id">
                            <div class="flex items-center justify-between gap-2 border-b border-solid border-[#2685bc] py-1.5">
                                <div class="flex min-w-0 items-center gap-2">
                                    <img :src="img(item.image)" alt="" class="size-8 shrink-0 object-contain">
                                    <span class="truncate text-sm text-white" x-text="item.name"></span>
                                </div>
                                <div class="flex shrink-0 items-center gap-1 text-white">
                                    <span class="text-sm font-semibold" x-text="item.price"></span>
                                    <img :src="currIcon(item.currency_type)" alt="" class="size-4">
                                    <button x-show="confirmItems.length > 1" type="button" class="ml-1 cursor-pointer text-lg leading-none text-[#f37387] hover:text-white" aria-label="{{ __('Remove') }}" @click="confirmRemoveItem(item.id)">&times;</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="shrink-0 px-4">
                        <div class="mt-3 space-y-1 pt-3">
                            <template x-for="[curr, cost] in Object.entries(confirmCosts)" :key="curr">
                                <div class="flex justify-between text-xs" :class="getBalance(curr) < cost ? 'font-bold text-[#f37387]' : 'text-[#7ecaee]'">
                                    <span x-text="currName(curr)"></span>
                                    <span x-text="`${cost} / ${getBalance(curr)} ${getBalance(curr) < cost ? '(insufficient)' : ''}`"></span>
                                </div>
                            </template>
                        </div>

                        <template x-if="confirmUnaffordable.length > 0">
                            <p class="mt-2 text-xs text-[#f37387]" x-text="`{{ __('Not enough') }} ${confirmUnaffordable.join(', ')}. {{ __('Remove items to proceed.') }}`"></p>
                        </template>

                        <div class="mt-5 flex gap-3">
                            <button type="button" @click="showConfirmModal = false" class="{{ $button }} {{ $tones['red'] }} w-full">{{ __('Cancel') }}</button>
                            <button type="button" @click="confirmPurchase()" :disabled="confirmUnaffordable.length > 0" class="{{ $button }} {{ $tones['green'] }} w-full">
                                <span x-show="confirmUnaffordable.length > 0">{{ __('Cannot afford') }}</span>
                                <span x-show="confirmUnaffordable.length === 0">{{ __('Confirm purchase') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div
            x-show="toast"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed right-6 bottom-6 z-[1060] rounded-[3px] border-2 border-l-[6px] border-solid border-[#2685bc] bg-[#0b6395] px-4 py-2.5 text-sm text-white shadow-[3px_3px_0_rgba(0,0,0,0.3)]"
            :class="toast?.type === 'error' ? 'border-l-[#f37387]' : 'border-l-[#8eda55]'"
            role="status"
            x-text="toast?.msg"
        ></div>
    </div>
</x-app-layout>
