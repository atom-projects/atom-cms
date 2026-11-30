@props(['paginator'])

@php
    $link = 'font-ubuntu-condensed relative m-0 inline-block border-0 bg-transparent p-0 text-xl leading-7 font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)] hover:text-white';
@endphp

@if ($paginator->hasPages())
    <nav class="mt-6 flow-root" aria-label="{{ __('Pages') }}">
        @unless ($paginator->onFirstPage())
            <a href="{{ $paginator->previousPageUrl() }}" class="{{ $link }} float-left pl-[22px]" rel="prev">
                <x-official.sprite at="-378px -286px" retina="-590px -415px" class="absolute top-1/2 left-0 -mt-[11px] block h-[22px] w-4" />
                {{ __('Newer') }}
            </a>
        @endunless

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="{{ $link }} float-right pr-[22px] text-right" rel="next">
                {{ __('Older') }}
                <x-official.sprite at="-920px -878px" retina="-22px -553px" class="absolute top-1/2 right-0 -mt-[11px] block h-[22px] w-4" />
            </a>
        @endif
    </nav>
@endif
