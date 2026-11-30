<x-app-layout :title="__('Staff applications')">
    @push('title', __('Staff'))

    <x-official.community.applications
        :positions="$positions->filter(fn ($position) => $position->permission)"
        relation="permission"
        section="staff"
    />
</x-app-layout>
