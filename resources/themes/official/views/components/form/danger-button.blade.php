@props(['classes' => '', 'type' => 'submit'])

<button type="{{ $type }}"
    {{ $attributes->class([$classes, 'block w-full cursor-pointer rounded-[5px] border-2 border-solid border-[#f37387] bg-[#c5283d] px-6 py-3 text-base leading-[1.2] font-normal text-white uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] hover:bg-[#de3a50] active:translate-y-0.5 active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)] disabled:cursor-default disabled:opacity-40']) }}>
    {{ $slot }}
</button>
