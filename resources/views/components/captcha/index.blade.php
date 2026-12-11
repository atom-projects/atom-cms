{{-- Each widget calls atomCaptchaChanged, so the form can keep its submit button locked until every widget is solved. --}}
@if (\App\Support\Captcha::recaptchaEnabled())
    <div
        {{ $attributes->class(['g-recaptcha']) }}
        data-sitekey="{{ config('habbo.site.recaptcha_site_key') }}"
        data-callback="atomCaptchaChanged"
        data-expired-callback="atomCaptchaChanged"
        data-error-callback="atomCaptchaChanged"
    ></div>
@endif

@if (\App\Support\Captcha::turnstileEnabled())
    <div
        {{ $attributes->class(['cf-turnstile']) }}
        data-sitekey="{{ config('services.turnstile.key') }}"
        data-callback="atomCaptchaChanged"
        data-expired-callback="atomCaptchaChanged"
        data-error-callback="atomCaptchaChanged"
        data-timeout-callback="atomCaptchaChanged"
    ></div>
@endif
