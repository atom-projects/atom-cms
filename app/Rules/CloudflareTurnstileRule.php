<?php

namespace App\Rules;

use App\Support\Captcha;
use App\Support\OutboundHttp;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Log;

class CloudflareTurnstileRule implements ValidationRule
{
    private const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    private const MAX_TOKEN_LENGTH = 2048;

    /**
     * Runs even when the field is absent, so a submission that skipped the widget fails.
     *
     * @var bool
     */
    public $implicit = true;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! Captcha::turnstileEnabled()) {
            if (Captcha::switchedOn('cloudflare_turnstile_enabled')) {
                Log::warning('Cloudflare Turnstile is enabled in website_settings but TURNSTILE_SITE_KEY or TURNSTILE_SECRET_KEY is not configured; skipping captcha verification.');
            }

            return;
        }

        if (! is_string($value) || trim($value) === '' || strlen($value) > self::MAX_TOKEN_LENGTH) {
            $fail(__('Please verify that you are not a robot.'));

            return;
        }

        try {
            $response = OutboundHttp::request()
                ->asForm()
                ->post(self::VERIFY_URL, [
                    'secret' => config('services.turnstile.secret'),
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);
        } catch (ConnectionException) {
            $fail(__('The captcha could not be verified. Please try again.'));

            return;
        }

        if (! $response->successful() || $response->json('success') !== true) {
            $fail(__('The captcha failed, please try again.'));
        }
    }
}
