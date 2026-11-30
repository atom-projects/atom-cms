<div class="p-2">
    <div class="grid grid-cols-4 gap-1">
        @forelse ($user->badges as $badge)
            <div class="size-10 bg-center bg-no-repeat" style="background-image: url('{{ setting('badges_path') }}/{{ $badge->badge_code }}.gif')" title="{{ $badge->badge_code }}"></div>
        @empty
            <p class="col-span-4 m-0 text-center text-xs text-[#7ecaee]">
                {{ __(':username does not have any badges yet.', ['username' => $user->username]) }}
            </p>
        @endforelse
    </div>

    @if ($user->badges instanceof \Illuminate\Pagination\LengthAwarePaginator && $user->badges->hasPages())
        <div class="mt-2 text-xs">
            {!! $user->badges->withQueryString()->links() !!}
        </div>
    @endif
</div>
