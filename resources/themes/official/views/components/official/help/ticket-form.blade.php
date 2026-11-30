@props(['categories', 'ticket' => null])

<form action="{{ $ticket ? route('help-center.ticket.update', $ticket) : route('help-center.ticket.store') }}" method="POST" class="m-0 block">
    @if ($ticket)
        @method('PUT')
    @endif
    @csrf

    <div class="grid gap-4 rounded-[3px] bg-[#103960] p-3">
        <label for="category_id" class="m-0 block text-base leading-[1.4] font-normal text-white">
            {{ __('What is your question about?') }}
            <select
                name="category_id"
                id="category_id"
                required
                @class([
                    'mt-1.5 block h-[35.2px] min-h-0 w-full rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] py-0 pr-8 pl-3 text-base leading-[1.2] font-normal text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none',
                    'border-[#f37387]!' => $errors->has('category_id'),
                ])
            >
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $ticket?->category_id) === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>

        <div>
            <label for="title" class="m-0 mb-1.5 block text-base leading-[1.4] font-normal text-white">{{ __('Title') }}</label>

            <x-form.input name="title" type="text" :value="old('title', $ticket?->title)" :placeholder="__('Enter a title for your ticket')" maxlength="255" required />

            <small class="mt-1.5 block text-sm leading-[1.4] text-[#7ecaee]">
                {{ __('At least 10 characters. Say what happened in a few words.') }}
            </small>
        </div>

        <div>
            <p class="m-0 mb-1.5 text-base leading-[1.4] font-normal text-white">{{ __('Message') }}</p>

            <div class="overflow-hidden rounded-[5px] border-[3px] border-[#275d8e] [&>div]:mt-0">
                <x-form.wysiwyg-editor :content="old('content', $ticket?->content)" />
            </div>
        </div>
    </div>

    <div class="mt-6 flex flex-wrap justify-end gap-3">
        @if ($ticket)
            <x-official.help.button :href="route('help-center.ticket.show', $ticket)">
                {{ __('Cancel') }}
            </x-official.help.button>
        @endif

        <x-official.help.button color="green">
            {{ $ticket ? __('Update ticket') : __('Submit ticket') }}
        </x-official.help.button>
    </div>
</form>
