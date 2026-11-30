@props(['users', 'empty'])

@if (count($users))
    <ul class="m-0 grid list-none grid-cols-1 gap-3 p-0 min-[532px]:grid-cols-2 min-[1199px]:grid-cols-3">
        @foreach ($users as $user)
            <li class="min-w-0">
                <a
                    href="{{ route('home.show', $user->username) }}"
                    class="group flex items-center gap-3 rounded-[3px] border border-solid border-[#2685bc]/40 bg-[#0b6395] px-3 py-2.5 text-white transition-colors duration-150 hover:border-[#53bdf9]/60 hover:bg-[#0d6ea6] hover:text-white motion-reduce:transition-none"
                >
                    <x-official.community.person :user="$user" />

                    <span class="min-w-0">
                        <strong class="font-ubuntu-condensed block truncate text-xl leading-[1.2] font-normal [text-shadow:0_1px_rgba(0,0,0,0.3)]">
                            {{ $user->username }}
                        </strong>
                        <span class="block truncate text-sm leading-[1.4] text-[#7ecaee]">
                            {{ $user->motto ?: __('No motto') }}
                        </span>
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
@else
    <p class="m-0 leading-[1.4] text-[#7ecaee] italic">{{ $empty }}</p>
@endif
