<x-app-layout :title="__('Team applications')">
    @push('title', __('Staff'))

    <x-official.community.applications
        :positions="$positions->filter(fn ($position) => $position->team)"
        relation="team"
        section="team"
        :statuses="$userAppStatuses"
    />
</x-app-layout>
