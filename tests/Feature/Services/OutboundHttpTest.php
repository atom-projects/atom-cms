<?php

use App\Jobs\SendRegisteredUserWebhook;
use App\Rules\GoogleRecaptchaRule;
use App\Services\IpLookupService;
use App\Support\DiscordWebhookUrl;
use App\Support\PublicHttpUrlResolver;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

beforeEach(function () {
    installHotel();
    Cache::flush();
});

test('discord webhook URLs are restricted to official HTTPS endpoints', function () {
    expect(DiscordWebhookUrl::isValid('https://discord.com/api/webhooks/123/token_value'))
        ->toBeTrue()
        ->and(DiscordWebhookUrl::isValid('https://canary.discord.com/api/v10/webhooks/123/token-value'))
        ->toBeTrue()
        ->and(DiscordWebhookUrl::isValid('http://discord.com/api/webhooks/123/token'))
        ->toBeFalse()
        ->and(DiscordWebhookUrl::isValid('https://discord.com.evil.test/api/webhooks/123/token'))
        ->toBeFalse()
        ->and(DiscordWebhookUrl::isValid('https://discord.com@127.0.0.1/api/webhooks/123/token'))
        ->toBeFalse()
        ->and(DiscordWebhookUrl::isValid('https://user:pass@discord.com/api/webhooks/123/token'))
        ->toBeFalse()
        ->and(DiscordWebhookUrl::isValid('https://discord.com:8443/api/webhooks/123/token'))
        ->toBeFalse()
        ->and(DiscordWebhookUrl::isValid('https://discord.com/api/webhooks/123/token?wait=true'))
        ->toBeFalse()
        ->and(DiscordWebhookUrl::isValid('https://discord.com/api/webhooks/123/token#fragment'))
        ->toBeFalse();
});

test('badge image URLs resolve only to public HTTPS destinations', function () {
    $public = new PublicHttpUrlResolver(static fn (string $host): array => ['93.184.216.34']);
    $private = new PublicHttpUrlResolver(static fn (string $host): array => ['127.0.0.1']);
    $mixed = new PublicHttpUrlResolver(static fn (string $host): array => ['93.184.216.34', '10.0.0.1']);
    $carrierGradeNat = new PublicHttpUrlResolver(static fn (string $host): array => ['100.64.0.1']);
    $documentation = new PublicHttpUrlResolver(static fn (string $host): array => ['192.0.2.1']);
    $multicast = new PublicHttpUrlResolver(static fn (string $host): array => ['224.0.0.1']);

    expect($public->resolve('https://images.example.com/badge.gif'))
        ->not->toBeNull()
        ->and($public->resolve('https://8.8.8.8/badge.gif'))
        ->not->toBeNull()
        ->and($public->resolve('http://images.example.com/badge.gif'))
        ->toBeNull()
        ->and($public->resolve('https://images.example.com:8443/badge.gif'))
        ->toBeNull()
        ->and($public->resolve('https://user:pass@images.example.com/badge.gif'))
        ->toBeNull()
        ->and($private->resolve('https://internal.example.com/badge.gif'))
        ->toBeNull()
        ->and($mixed->resolve('https://mixed.example.com/badge.gif'))
        ->toBeNull()
        ->and($carrierGradeNat->resolve('https://carrier.example.com/badge.gif'))
        ->toBeNull()
        ->and($documentation->resolve('https://documentation.example.com/badge.gif'))
        ->toBeNull()
        ->and($multicast->resolve('https://multicast.example.com/badge.gif'))
        ->toBeNull();
});

test('recaptcha rejects unsuccessful verification responses', function () {
    setSetting('google_recaptcha_enabled', '1');
    config(['habbo.site.recaptcha_site_key' => 'test-site-key', 'habbo.site.recaptcha_secret_key' => 'test-secret']);
    Http::fake([
        'google.com/recaptcha/*' => Http::response(['success' => false]),
    ]);
    $failure = null;

    (new GoogleRecaptchaRule)->validate('g-recaptcha-response', 'invalid-token', function (string $message) use (&$failure): void {
        $failure = $message;
    });

    expect($failure)->not->toBeNull();
    Http::assertSent(fn ($request) => $request->method() === 'POST'
        && $request->url() === 'https://www.google.com/recaptcha/api/siteverify'
        && $request['response'] === 'invalid-token');
});

test('IP reputation lookups validate addresses and handle upstream failure', function () {
    Http::fake([
        'api.ipdata.co/*' => Http::response(['message' => 'rate limited'], 429),
    ]);
    $lookups = app(IpLookupService::class);

    expect($lookups->ipLookup('not-an-ip', 'secret'))
        ->toBe(['message' => 'Invalid IP address.', 'status' => 422])
        ->and($lookups->ipLookup('203.0.113.10', 'secret'))
        ->toBe(['message' => 'rate limited', 'status' => 429]);

    Http::assertSentCount(3);
});

test('discord failures log only status metadata and throw a retryable error', function () {
    setSetting('discord_webhook_url', 'https://discord.com/api/webhooks/123/token_value');
    Http::fake([
        'discord.com/*' => Http::response('sensitive response body', 500),
    ]);
    Log::spy();

    $job = new SendRegisteredUserWebhook('Tester', '203.0.113.10', 'tester@example.com');

    expect(fn () => $job->handle())
        ->toThrow(RuntimeException::class, 'Discord registration webhook delivery failed.');

    Log::shouldHaveReceived('warning')
        ->once()
        ->with('Discord registration webhook returned an error.', ['status' => 500]);
});
