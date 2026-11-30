<x-app-layout :title="__('Team applications')">
    @push('title', __('Staff'))

    <x-official.community.apply-form
        :position="$position"
        :role="$position->team"
        :action="route('team-applications.store', $position)"
        section="team"
    />
</x-app-layout>
