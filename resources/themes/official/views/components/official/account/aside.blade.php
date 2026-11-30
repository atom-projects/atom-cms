<div {{ $attributes }}>
    <x-official.box :title="__('Safety tips')">
        {{ __('Protect yourself with awareness! Learn how to') }}
        <a href="{{ route('help-center.rules.index') }}">{{ __('stay safe in the hotel') }}</a>.
    </x-official.box>

    <x-official.box :title="__('Need help?')">
        {{ __('Learn how to help yourself or how to get help in our') }}
        <a href="{{ route('help-center.index') }}">{{ __('Help center') }}</a>.

        <span class="mt-3 block">
            {{ __("If you can't find an answer there, you can") }}
            <a href="{{ route('help-center.ticket.create') }}">{{ __('send a ticket to our staff') }}</a>.
        </span>
    </x-official.box>
</div>
