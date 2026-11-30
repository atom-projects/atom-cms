@props(['user'])

{{-- The head sits in a ring with an online dot; shared by the staff, team and article author boxes. --}}
<span class="relative block size-[54px] shrink-0">
    <span class="absolute inset-0 overflow-hidden rounded-full border-2 border-solid border-[#267b91] bg-[#02353c] group-hover:border-[#53bdf9]">
        <x-official.figure
            :look="$user->look"
            :name="$user->username"
            query="headonly=1&direction=2&head_direction=2&gesture=sml&size=m"
            class="absolute -top-0.5 left-1/2 -translate-x-1/2"
        />
    </span>
    <span
        @class([
            'absolute right-0 bottom-0 block size-3 rounded-full border-2 border-solid border-[#0b6395]',
            'bg-[#8eda55]' => $user->online,
            'bg-[#8a9aa6]' => ! $user->online,
        ])
        role="img"
        aria-label="{{ $user->online ? __('Online') : __('Offline') }}"
    ></span>
</span>
