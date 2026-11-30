<div class="flex flex-col gap-1 p-2">
    @if ($user->friends->isNotEmpty())
        <div class="grid grid-cols-2 gap-1.5">
            @foreach ($user->friends as $friend)
                <div class="flex items-center gap-2 border border-solid border-[#2685bc] bg-[#0e3955] p-1">
                    <img
                        class="h-14 w-8 object-cover [image-rendering:pixelated]"
                        style="object-position: -7px -7px"
                        src="{{ setting('avatar_imager') }}{{ $friend->user->look }}&direction=4&head_direction=4&action=sml&size=s"
                        alt="{{ $friend->user->username }}"
                    >

                    <div class="overflow-hidden">
                        <a class="block truncate text-xs font-semibold text-white hover:underline" href="{{ route('home.show', $friend->user) }}">
                            {{ $friend->user->username }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($user->friends instanceof \Illuminate\Pagination\LengthAwarePaginator && $user->friends->hasPages())
            <div class="mt-2 text-xs">
                {!! $user->friends->withQueryString()->links() !!}
            </div>
        @endif
    @else
        <p class="m-0 text-center text-xs text-[#7ecaee]">
            {{ __(':username does not have any friends yet.', ['username' => $user->username]) }}
        </p>
    @endif
</div>
