<div class="flex flex-col">
    @forelse ($user->rooms as $room)
        <div class="flex items-center gap-2 border-b border-solid border-[#2685bc] p-1">
            <div @class([
                'size-8 shrink-0',
                'bg-[#00813e]' => in_array($room->state, ['open', 'invisible']),
                'bg-[#ffb900]' => $room->state === 'locked',
                'bg-[#c0174e]' => $room->state === 'password',
            ]) title="{{ $room->state }}"></div>

            <div class="min-w-0">
                <strong class="block truncate text-xs text-white">{{ $room->name }}</strong>
                <p class="m-0 truncate text-[10px] text-[#7ecaee]">{{ $room->description }}</p>
            </div>
        </div>
    @empty
        <p class="m-0 p-2 text-center text-xs text-[#7ecaee]">
            {{ __(':username does not have any rooms yet.', ['username' => $user->username]) }}
        </p>
    @endforelse
</div>
