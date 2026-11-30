@php
    $widgetId = (string) setting('discord_widget_id');
    $widgetId = preg_match('/^\d+$/', $widgetId) ? $widgetId : '';
    $invite = (string) setting('discord_invitation_link');
    $invite = preg_match('#^https://#i', $invite) ? $invite : '';
@endphp

@if ($widgetId !== '' || $invite !== '')
    <div
        class="mb-6 last:mb-0"
        x-data="{
            guild: null,
            invite: @js($invite),
            colors: { online: 'bg-[#8eda55]', idle: 'bg-[#ffb900]', dnd: 'bg-[#c0174e]' },
            safe(url) {
                return /^https:\/\//i.test(url || '') ? url : '';
            },
            async load(id) {
                if (! id) {
                    return;
                }

                try {
                    const response = await fetch(`https://discord.com/api/guilds/${id}/widget.json`, { signal: AbortSignal.timeout(10000) });

                    if (! response.ok) {
                        return;
                    }

                    this.guild = await response.json();
                    this.invite = this.safe(this.guild.instant_invite) || this.invite;
                } catch {
                    this.guild = null;
                }
            },
        }"
        x-init="load(@js($widgetId))"
    >
        <x-official.box :title="__('Discord')">
            <p x-show="guild" x-cloak x-text="@js(__(':count members online in :name.')).replace(':count', guild?.presence_count ?? guild?.members?.length ?? 0).replace(':name', guild?.name ?? '')"></p>

            <p x-show="! guild">{{ __('Chat with other players and staff outside the hotel.') }}</p>

            <ul x-show="guild?.members?.length" x-cloak class="m-0 grid list-none grid-cols-6 gap-1.5 p-0">
                <template x-for="member in (guild?.members ?? []).slice(0, 18)" :key="member.id">
                    <li class="relative" :title="member.username">
                        <img class="block aspect-square w-full bg-[#0e3955]" :src="safe(member.avatar_url)" :alt="member.username" loading="lazy">
                        <span
                            class="absolute -right-0.5 -bottom-0.5 block size-2.5 border-2 border-solid border-[#0b6395]"
                            :class="colors[member.status] || 'bg-[#8a9aa6]'"
                            aria-hidden="true"
                        ></span>
                    </li>
                </template>
            </ul>

            <a
                x-show="invite"
                :href="invite"
                href="{{ $invite }}"
                target="_blank"
                rel="noopener"
                class="block w-full rounded-[5px] border-2 border-solid border-[#2a9cde] bg-[#0f7dbc] px-6 py-3 text-center text-base leading-[1.2] font-normal text-white! uppercase no-underline shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] hover:border-[#53bdf9] hover:bg-[#2a9cde] active:translate-y-0.5 active:border-[#1e7b9e] active:bg-[#084d74] active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)]"
            >
                {{ __('Join our Discord') }}
            </a>
        </x-official.box>
    </div>
@endif
