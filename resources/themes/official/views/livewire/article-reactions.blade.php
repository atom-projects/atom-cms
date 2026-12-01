@php
    $chip = 'flex h-9 items-center gap-1.5 rounded-[6px] border-2 border-solid px-2 py-0 text-sm leading-[1.4] font-normal text-white shadow-[0_2px_0_0_rgba(0,0,0,0.3)]';
@endphp

<div wire:keydown.escape.window="closeModal">
    <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="{{ __('Reactions') }}">
        @if ($isAuthenticated)
            <button
                type="button"
                class="{{ $chip }} cursor-pointer border-[#ffea00] bg-[#ffb900] px-3 text-[#593b00] uppercase hover:border-[#fff57a] hover:bg-[#ffd200] hover:text-[#593b00] active:translate-y-0.5 active:shadow-none"
                wire:click="openModal"
            >
                {{ __('Add') }}
            </button>
        @endif

        @foreach ($articleReactions as $reaction)
            @php($mine = $myReactions->contains($reaction['name']))
            <span
                class="relative"
                wire:key="reaction-{{ $reaction['name'] }}"
                x-data="{ shown: false }"
                x-on:mouseenter="shown = true"
                x-on:mouseleave="shown = false"
                x-on:focusin="shown = true"
                x-on:focusout="shown = false"
                x-on:keydown.escape="shown = false"
            >
                <button
                    type="button"
                    @class([
                        $chip,
                        'border-[#2a9cde] bg-[#0b6395]' => $mine,
                        'border-[#0e3955] bg-[#103960]' => ! $mine,
                        'cursor-pointer hover:bg-[#0074a6]' => $isAuthenticated && ! $mine,
                        'cursor-pointer' => $isAuthenticated && $mine,
                        'cursor-default' => ! $isAuthenticated,
                    ])
                    aria-pressed="{{ $mine ? 'true' : 'false' }}"
                    wire:click="toggleReaction('{{ $reaction['name'] }}')"
                    wire:loading.attr="aria-disabled"
                >
                    <img src="/assets/images/icons/reactions/{{ $reaction['name'] }}.png" alt="{{ $reaction['name'] }}">
                    <span>{{ $reaction['count'] }}</span>
                </button>

                @if (count($reaction['users']))
                    <span
                        x-show="shown"
                        x-cloak
                        role="tooltip"
                        class="absolute bottom-full left-0 z-50 mb-2 block max-h-[200px] w-48 overflow-y-auto rounded-[6px] border-2 border-solid border-[#2685bc] bg-[#006392] px-3 py-2 text-center text-sm leading-[1.4] text-white shadow-[0_1px_2px_rgba(0,0,0,0.3)]"
                    >
                        <span class="mb-1 flex items-center justify-center gap-1 text-[#7ecaee]">
                            {{ __('Reactions with') }}
                            <img src="/assets/images/icons/reactions/{{ $reaction['name'] }}.png" alt="{{ $reaction['name'] }}">
                        </span>
                        @foreach ($reaction['users'] as $username)
                            <span class="block truncate">{{ $username }}</span>
                        @endforeach
                    </span>
                @endif
            </span>
        @endforeach
    </div>

    @if ($showModal)
        @teleport('body')
            <div class="official-page font-ubuntu fixed inset-0 z-[1050] flex items-center justify-center overflow-auto bg-[#0c3a65]/90 p-3 text-base leading-[1.4] text-[#7ecaee]" wire:click.self="closeModal">
                <div
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="reaction-dialog-title"
                    class="relative w-full max-w-[500px] rounded-[10px] border-[3px] border-solid border-[#2685bc] bg-[#006392] pb-1.5 shadow-[0_1px_2px_rgba(0,0,0,0.3)]"
                >
                    <h2 id="reaction-dialog-title" class="font-ubuntu-condensed m-0 rounded-[8px] bg-[#0e3955] px-10 text-center text-2xl leading-[42px] font-normal text-white [text-shadow:0_1px_#000]">
                        {{ __('Insert Reaction') }}
                    </h2>

                    <button
                        type="button"
                        class="official-sprite absolute top-[11px] right-3 block size-5 cursor-pointer border-0 bg-transparent p-0 [--sprite:-762px_-588px] [--sprite-2x:-152px_-508px]"
                        aria-label="{{ __('Close') }}"
                        wire:click="closeModal"
                    ></button>

                    <div class="flex flex-wrap justify-center gap-3 px-6 py-6">
                        @forelse ($availableReactions as $reaction)
                            <button
                                type="button"
                                class="flex size-12 cursor-pointer items-center justify-center rounded-[6px] border-2 border-solid border-[#2685bc] bg-[#0b6395] p-0 shadow-[0_2px_0_0_rgba(0,0,0,0.3)] hover:bg-[#2a9cde] active:translate-y-0.5 active:shadow-none disabled:opacity-40"
                                wire:click="toggleReaction('{{ $reaction }}')"
                                x-on:click="$wire.closeModal()"
                                wire:loading.attr="disabled"
                                wire:key="available-reaction-{{ $reaction }}"
                            >
                                <img src="/assets/images/icons/reactions/{{ $reaction }}.png" alt="{{ $reaction }}">
                            </button>
                        @empty
                            <p class="m-0 text-center">{{ __('You have used every reaction on this article.') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endteleport
    @endif
</div>
