@props(['classes' => '', 'type' => 'submit'])

<button type="{{ $type }}"
    {{ $attributes->class([$classes, 'block w-full cursor-pointer rounded-[5px] border-2 border-solid border-[#2a9cde] bg-[#0f7dbc] px-6 py-3 text-base leading-[1.2] font-normal text-white uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] hover:border-[#53bdf9] hover:bg-[#2a9cde] active:translate-y-0.5 active:border-[#1e7b9e] active:bg-[#084d74] active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)] disabled:cursor-default disabled:opacity-40']) }}>
    {{ $slot }}
</button>
