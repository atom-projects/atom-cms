<x-app-layout :title="__('Staff applications')">
    @push('title', __('Staff'))

    <x-official.community.apply-form
        :position="$position"
        :role="$position->permission"
        :action="route('staff-applications.store', $position)"
        section="staff"
    />
</x-app-layout>
