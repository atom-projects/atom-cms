@props(['heading', 'small' => false])

<x-user.settings.settings-navigation />

<div class="min-[959px]:grid min-[959px]:grid-cols-[minmax(0,1fr)_353px] min-[959px]:items-start min-[959px]:gap-6">
    <section class="mb-6 min-w-0">
        <h2 @class([
            'font-ubuntu-condensed m-0 mb-3 leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]',
            'text-2xl' => $small,
            'text-4xl' => ! $small,
        ])>
            {{ $heading }}
        </h2>

        {{ $slot }}
    </section>

    <x-official.account.aside class="min-[959px]:mt-[65px]" />
</div>
