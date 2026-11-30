<div class="flex flex-col gap-2 p-2">
    @auth
        @if (auth()->id() !== $user->id)
            <form data-home-message-form class="flex flex-col gap-1 border-b border-solid border-[#2685bc] pb-2">
                <textarea
                    name="content"
                    maxlength="500"
                    rows="2"
                    class="min-h-0 w-full border border-solid border-[#2685bc] bg-[#103960] p-2 text-xs text-white placeholder:text-[#7ecaee] focus:border-[#7ecaee] focus:ring-0 focus:outline-none"
                    placeholder="{{ __('Leave a message') }}"
                    aria-label="{{ __('Leave a message') }}"
                    data-no-drag
                    required
                ></textarea>

                <button type="submit" class="cursor-pointer self-end border-2 border-solid border-[#2a9cde] bg-[#0f7dbc] px-3 py-1 text-xs text-white uppercase hover:border-[#53bdf9] hover:bg-[#2a9cde] disabled:opacity-40" data-no-drag>
                    {{ __('Post') }}
                </button>
            </form>
        @endif
    @endauth

    @forelse ($user->receivedHomeMessages as $message)
        <div class="flex gap-2 border-b border-solid border-[#2685bc] pb-2">
            <img
                class="h-14 w-8 shrink-0 object-cover [image-rendering:pixelated]"
                style="object-position: -9px -7px"
                src="{{ setting('avatar_imager') }}{{ $message->user->look }}&direction=4&head_direction=4&action=sml&size=s"
                alt="{{ $message->user->username }}"
            >

            <div class="flex min-w-0 flex-col">
                <div class="flex items-center gap-1">
                    <span @class(['size-2 shrink-0 rounded-full', 'bg-[#8eda55]' => $message->user->online, 'bg-[#8a9aa6]' => ! $message->user->online])></span>

                    <a class="truncate text-xs font-semibold text-white hover:underline" href="{{ route('home.show', $message->user) }}">
                        {{ $message->user->username }}
                    </a>
                </div>

                <div class="mt-1 max-h-[100px] overflow-y-auto text-xs whitespace-pre-wrap text-[#cfe8f5]">{{ $message->renderedContent }}</div>

                <span class="mt-1 text-[10px] text-[#7ecaee]">
                    {{ $message->created_at->diffForHumans() }}
                </span>
            </div>
        </div>
    @empty
        <p class="m-0 text-center text-xs text-[#7ecaee]">
            {{ __(":username hasn't received any messages yet.", ['username' => $user->username]) }}
        </p>
    @endforelse
</div>
