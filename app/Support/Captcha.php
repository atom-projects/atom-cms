<?php

namespace App\Support;

use App\Rules\CloudflareTurnstileRule;
use App\Rules\GoogleRecaptchaRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * A captcha counts as enabled only when its website setting is on and both of its keys are set,
 * so the widget is shown exactly when the server can verify it.
 */
final class Captcha
{
    public static function recaptchaEnabled(): bool
    {
        return self::switchedOn('google_recaptcha_enabled')
            && filled(config('habbo.site.recaptcha_site_key'))
            && filled(config('habbo.site.recaptcha_secret_key'));
    }

    public static function turnstileEnabled(): bool
    {
        return self::switchedOn('cloudflare_turnstile_enabled')
            && filled(config('services.turnstile.key'))
            && filled(config('services.turnstile.secret'));
    }

    public static function anyEnabled(): bool
    {
        return self::recaptchaEnabled() || self::turnstileEnabled();
    }

    public static function switchedOn(string $setting): bool
    {
        return (int) setting($setting) === 1;
    }

    /**
     * @return array<string, list<ValidationRule>>
     */
    public static function rules(): array
    {
        return [
            'g-recaptcha-response' => [new GoogleRecaptchaRule],
            'cf-turnstile-response' => [new CloudflareTurnstileRule],
        ];
    }

    /**
     * @throws ValidationException
     */
    public static function validate(Request $request): void
    {
        Validator::make($request->all(), self::rules())->validate();
    }
}
