<div class="flex flex-col gap-6 min-[959px]:flex-row min-[959px]:items-start">
    <div class="min-w-0 flex-1">
        {{ $slot }}
    </div>

    @isset($aside)
        <div class="flex w-full shrink-0 flex-col min-[959px]:w-[304px]">
            {{ $aside }}
        </div>
    @endisset
</div>
