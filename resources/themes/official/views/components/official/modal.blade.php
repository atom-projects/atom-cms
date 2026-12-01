@props(['name', 'title', 'locked' => false, 'closeUrl' => null])

{{--
    Open with $dispatch('open-modal', '{{ $name }}'); close with the button, ESC or the backdrop.
    A locked popup guards a members-only page, so closing it leaves the page.
--}}
<div
    x-data="{
        open: @js($locked),
        close() {
            @if ($locked)
                window.location.href = @js($closeUrl ?? route('welcome'));
            @else
                this.open = false;
            @endif
        },
    }"
    x-init="$watch('open', (value) => document.documentElement.style.overflow = value ? 'hidden' : '')"
    x-on:open-modal.window="if ($event.detail === @js($name)) open = true"
    x-on:close-modal.window="if ($event.detail === @js($name)) close()"
    x-on:keydown.escape.window="open && close()"
>
    <template x-teleport="body">
        <div
            x-show="open"
            @if (! $locked) x-cloak @endif
            class="official-page font-ubuntu fixed inset-0 z-[1050] overflow-auto text-base leading-[1.4] text-[#7ecaee]"
        >
            <div class="fixed inset-0 z-[1040] bg-[#0c3a65]/60 backdrop-blur-[3px]" x-on:click="close()"></div>

            <div
                role="dialog"
                aria-modal="true"
                aria-label="{{ $title }}"
                class="relative z-[1050] h-full w-full min-[767px]:mx-auto min-[767px]:my-[30px] min-[767px]:h-auto min-[767px]:max-w-[500px]"
            >
                <div class="relative mx-auto rounded-[10px] border-[3px] border-solid border-[#2685bc] bg-[#006392] pb-1.5 shadow-[0_1px_2px_rgba(0,0,0,0.3)]">
                    <button
                        type="button"
                        class="official-sprite absolute top-[11px] right-3 z-10 block size-5 cursor-pointer border-0 bg-transparent p-0 [--sprite:-762px_-588px] [--sprite-2x:-152px_-508px]"
                        aria-label="{{ __('Close') }}"
                        x-on:click="close()"
                    ></button>

                    <h3 class="font-ubuntu-condensed m-0 rounded-[8px] bg-[#0e3955] px-10 text-center text-2xl leading-[42px] font-normal text-white [text-shadow:0_1px_#000]">
                        {{ $title }}
                    </h3>

                    <div class="mx-auto mt-6 mb-1.5 w-full px-3 py-1.5">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
