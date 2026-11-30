@php
    $cell = 'border-0 px-[3px] py-1 text-left align-top text-base leading-[1.4] min-[767px]:border-b min-[767px]:border-solid min-[767px]:border-[#0e3955] min-[767px]:px-3 min-[767px]:py-3 max-[766px]:flex max-[766px]:justify-between max-[766px]:gap-3 max-[766px]:before:text-white max-[766px]:before:content-[attr(data-label)]';
    $columns = [__('IP address'), __('This device'), __('Desktop'), __('Platform'), __('Browser'), __('Last active')];
@endphp

<x-app-layout>
    @push('title', __('Session logs'))

    <x-official.account.settings-page :heading="__('Session logs')">
        <p class="m-0 mb-6 leading-[1.4]">
            {{ __('These are the devices that logged in to your account. If you do not know one of them, change your password.') }}
        </p>

        <table class="m-0 w-full border-collapse text-base max-[766px]:block">
            <thead class="max-[766px]:hidden">
                <tr>
                    @foreach ($columns as $heading)
                        <th class="border-0 border-b-2 border-solid border-[#0e3955] px-3 py-2 text-left text-base leading-[1.4] font-normal whitespace-nowrap text-white">
                            {{ $heading }}
                        </th>
                    @endforeach
                </tr>
            </thead>

            <tbody class="max-[766px]:block">
                @forelse ($logs as $log)
                    <tr class="max-[766px]:block max-[766px]:border-0 max-[766px]:border-b max-[766px]:border-solid max-[766px]:border-[#0e3955] max-[766px]:py-3 max-[766px]:last:border-b-0">
                        <td class="{{ $cell }} text-white" data-label="{{ $columns[0] }}">{{ $log->ipAddress }}</td>
                        <td class="{{ $cell }}" data-label="{{ $columns[1] }}">{{ $log->isCurrentDevice ? __('Yes') : __('No') }}</td>
                        <td class="{{ $cell }}" data-label="{{ $columns[2] }}">{{ $log->agent['is_desktop'] ? __('Yes') : __('No') }}</td>
                        <td class="{{ $cell }}" data-label="{{ $columns[3] }}">{{ $log->agent['platform'] }}</td>
                        <td class="{{ $cell }}" data-label="{{ $columns[4] }}">{{ $log->agent['browser'] }}</td>
                        <td class="{{ $cell }} whitespace-nowrap" data-label="{{ $columns[5] }}">{{ $log->lastActive }}</td>
                    </tr>
                @empty
                    <tr class="max-[766px]:block">
                        <td colspan="{{ count($columns) }}" class="border-0 px-3 py-3 text-center max-[766px]:block">
                            {{ __('No session logs found') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-official.account.settings-page>
</x-app-layout>
