<div class="flex items-start justify-between gap-3 border-b border-solid border-[#2685bc] px-2 pt-2 pb-3">
    <div>
        <a class="text-white hover:underline" href="{{ route('home.show', $user) }}">
            <strong>{{ $user->username }}</strong>
        </a>

        @if ($user->online)
            <small class="block text-xs font-semibold text-[#8eda55]">{{ __('Online') }}</small>
        @else
            <small class="block text-xs text-[#9fc6dc]">{{ __('Offline') }}</small>
        @endif

        <small class="mt-1 block text-xs text-[#7ecaee]">
            {{ __('Member since') }}
            {{ date('Y-m-d', $user->account_created) }}
        </small>
    </div>

    <img
        class="h-auto w-16 [image-rendering:pixelated]"
        src="{{ setting('avatar_imager') }}{{ $user->look }}&direction=4&head_direction=4&size=m&gesture=sml"
        alt="{{ $user->username }}"
    >
</div>

<p class="m-0 p-2 text-xs italic">{{ $user->motto }}</p>
