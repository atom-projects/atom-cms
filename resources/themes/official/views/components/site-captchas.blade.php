@props(['placement' => 'left', 'classes' => ''])

<div
    @class([
        'w-full flex mt-3',
        'justify-start' => $placement === 'left',
        'justify-center' => $placement === 'center',
        'justify-end' => $placement === 'right',
    ])
    class="{{ $classes }}"
    {{-- Popups move into <body> after the captcha scripts may have scanned the page, so render any widget they missed. --}}
    x-data
    x-init="
        $el.querySelectorAll('.cf-turnstile:empty').forEach((widget) => window.turnstile?.render(widget));
        $el.querySelectorAll('.g-recaptcha:empty').forEach((widget) => window.grecaptcha?.render?.(widget));
    "
>
    @if (setting('google_recaptcha_enabled'))
        <div class="mt-4 g-recaptcha"
             data-sitekey="{{ config('habbo.site.recaptcha_site_key') }}"></div>
    @endif

    @if (setting('cloudflare_turnstile_enabled') === '1')
            <x-turnstile />
    @endif
</div>
