@props(['user' => null, 'size' => 'size-[50px]'])

<span {{ $attributes->merge(['class' => "relative block {$size} shrink-0 overflow-hidden rounded-full border-2 border-solid border-[#267b91] bg-[#02353c] shadow-[0_1px_0_2px_rgba(0,0,0,0.3)]"]) }}>
    @if ($user?->look)
        <x-official.figure
            :look="$user->look"
            :name="$user->username"
            query="headonly=1&direction=2&head_direction=3&gesture=sml&size=m"
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"
        />
    @endif
</span>
