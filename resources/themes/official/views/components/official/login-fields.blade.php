{{-- Username, password, captcha and submit button shared by every login form. --}}
<form class="m-0 flex flex-col" action="{{ route('login') }}" method="POST">
    @csrf

    <input
        name="username"
        value="{{ old('username') }}"
        autocomplete="username"
        autocapitalize="none"
        spellcheck="false"
        placeholder="{{ __('Username') }}"
        aria-label="{{ __('Username') }}"
        class="mb-1.5 block min-h-0 w-full rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-[5px] text-base leading-[1.2] text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] placeholder:text-[#888] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none"
        required
    >

    <input
        name="password"
        type="password"
        autocomplete="current-password"
        placeholder="{{ __('Password') }}"
        aria-label="{{ __('Password') }}"
        class="mb-1.5 block min-h-0 w-full rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-[5px] text-base leading-[1.2] text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] placeholder:text-[#888] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none"
        required
    >

    <x-site-captchas classes="mb-1.5 mt-0!" />

    <x-form.primary-button classes="my-[5px]">
        {{ __("Let's go!") }}
    </x-form.primary-button>
</form>
