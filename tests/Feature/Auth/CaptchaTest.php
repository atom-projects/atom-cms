<?php

use App\Mail\ResetPasswordMail;
use App\Models\PasswordResetToken;
use App\Models\User;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

const TURNSTILE_VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

const RECAPTCHA_VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

function enableTurnstile(): void
{
    setSetting('cloudflare_turnstile_enabled', '1');
    config([
        'services.turnstile.key' => 'turnstile-site-key',
        'services.turnstile.secret' => 'turnstile-secret',
    ]);
}

function enableRecaptcha(): void
{
    setSetting('google_recaptcha_enabled', '1');
    config([
        'habbo.site.recaptcha_site_key' => 'recaptcha-site-key',
        'habbo.site.recaptcha_secret_key' => 'recaptcha-secret',
    ]);
}

/** Fakes both providers so that only the token "solved-token" passes. */
function fakeCaptchaProviders(): void
{
    Http::fake(fn (HttpRequest $request) => Http::response(['success' => $request['response'] === 'solved-token']));
}

beforeEach(function () {
    installHotel();
    Mail::fake();
    Http::preventStrayRequests();
});

test('login is refused until the turnstile check passes', function () {
    enableTurnstile();
    fakeCaptchaProviders();
    $user = User::factory()->create();

    $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password'])
        ->assertSessionHasErrors('cf-turnstile-response');
    $this->assertGuest();

    $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password', 'cf-turnstile-response' => 'failed-token'])
        ->assertSessionHasErrors('cf-turnstile-response');
    $this->assertGuest();

    $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password', 'cf-turnstile-response' => 'solved-token'])
        ->assertRedirect(route('me.show'));
    $this->assertAuthenticatedAs($user);
});

test('login is refused until the recaptcha check passes', function () {
    enableRecaptcha();
    fakeCaptchaProviders();
    $user = User::factory()->create();

    $this->postJson(route('login.store'), ['username' => $user->username, 'password' => 'password', 'g-recaptcha-response' => 'failed-token'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('g-recaptcha-response');
    $this->assertGuest();

    $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password', 'g-recaptcha-response' => 'solved-token'])
        ->assertRedirect(route('me.show'));
    $this->assertAuthenticatedAs($user);
});

test('turnstile sends the secret, token and visitor address to cloudflare', function () {
    enableTurnstile();
    fakeCaptchaProviders();
    $user = User::factory()->create();

    $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password', 'cf-turnstile-response' => 'solved-token']);

    Http::assertSent(fn (HttpRequest $request) => $request->url() === TURNSTILE_VERIFY_URL
        && $request['secret'] === 'turnstile-secret'
        && $request['response'] === 'solved-token'
        && $request['remoteip'] === '127.0.0.1');
});

test('turnstile refuses a verdict that is not exactly success', function (array $verdict) {
    enableTurnstile();
    Http::fake([TURNSTILE_VERIFY_URL => Http::response($verdict)]);
    $user = User::factory()->create();

    $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password', 'cf-turnstile-response' => 'token'])
        ->assertSessionHasErrors('cf-turnstile-response');
    $this->assertGuest();
})->with([
    'no error codes' => [['success' => false]],
    'string success' => [['success' => 'true']],
    'empty body' => [[]],
]);

test('turnstile refuses a token longer than cloudflare allows without asking cloudflare', function () {
    enableTurnstile();
    $user = User::factory()->create();

    $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password', 'cf-turnstile-response' => str_repeat('a', 2049)])
        ->assertSessionHasErrors('cf-turnstile-response');

    Http::assertNothingSent();
});

test('turnstile refuses the form when cloudflare cannot be reached', function () {
    enableTurnstile();
    Http::fake([TURNSTILE_VERIFY_URL => Http::response('', 500)]);
    $user = User::factory()->create();

    $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password', 'cf-turnstile-response' => 'token'])
        ->assertSessionHasErrors('cf-turnstile-response');
    $this->assertGuest();
});

test('a captcha that is switched on without keys stays off everywhere', function () {
    setSetting('cloudflare_turnstile_enabled', '1');
    setSetting('google_recaptcha_enabled', '1');
    config([
        'services.turnstile.key' => null,
        'services.turnstile.secret' => null,
        'habbo.site.recaptcha_site_key' => null,
        'habbo.site.recaptcha_secret_key' => null,
    ]);
    $user = User::factory()->create();

    $this->get(route('register'))
        ->assertOk()
        ->assertDontSee('cf-turnstile', escape: false)
        ->assertDontSee('g-recaptcha', escape: false);

    $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password'])
        ->assertRedirect(route('me.show'));
    $this->assertAuthenticatedAs($user);
});

test('a forgot password request is refused until the captcha check passes', function () {
    enableTurnstile();
    fakeCaptchaProviders();
    $user = User::factory()->create();

    $this->post(route('forgot.password.post'), ['mail' => $user->mail])
        ->assertSessionHasErrors('cf-turnstile-response');
    Mail::assertNothingQueued();

    $this->post(route('forgot.password.post'), ['mail' => $user->mail, 'cf-turnstile-response' => 'solved-token'])
        ->assertSessionHas('success');
    Mail::assertQueued(ResetPasswordMail::class);
});

test('refused forgot password requests do not use up the reset link budget of an address', function () {
    enableTurnstile();
    fakeCaptchaProviders();
    $user = User::factory()->create();

    foreach (range(1, 4) as $attempt) {
        $this->withServerVariables(['REMOTE_ADDR' => "203.0.113.{$attempt}"])
            ->post(route('forgot.password.post'), ['mail' => $user->mail])
            ->assertSessionHasErrors('cf-turnstile-response');
    }

    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.99'])
        ->post(route('forgot.password.post'), ['mail' => $user->mail, 'cf-turnstile-response' => 'solved-token'])
        ->assertSessionHas('success');
    Mail::assertQueued(ResetPasswordMail::class);
});

test('a password reset is refused until the captcha check passes', function () {
    $user = User::factory()->create();
    fakeCaptchaProviders();
    $token = 'reset-token';
    PasswordResetToken::create(['email' => $user->mail, 'token' => PasswordResetToken::hashToken($token), 'created_at' => now()]);
    enableTurnstile();
    $form = ['password' => 'N3wPassword!', 'password_confirmation' => 'N3wPassword!'];

    $this->post(route('reset.password.post', $token), $form)
        ->assertSessionHasErrors('cf-turnstile-response');

    $this->post(route('reset.password.post', $token), [...$form, 'cf-turnstile-response' => 'solved-token'])
        ->assertRedirect(route('login'));
});

test('confirming two-factor authentication is refused until the captcha check passes', function () {
    enableTurnstile();
    fakeCaptchaProviders();
    $this->actingAs(User::factory()->create());

    $this->post(route('two-factor.verify'), ['code' => '123456'])
        ->assertSessionHasErrors('cf-turnstile-response');
});

test('a rare value search is refused until the captcha check passes', function () {
    enableTurnstile();
    fakeCaptchaProviders();
    $this->actingAs(User::factory()->create());

    $this->post(route('values.search'), ['search' => 'throne'])
        ->assertSessionHasErrors('cf-turnstile-response');

    $this->post(route('values.search'), ['search' => 'throne', 'cf-turnstile-response' => 'solved-token'])
        ->assertSessionDoesntHaveErrors('cf-turnstile-response');
});

test('every captcha widget reports its state so the form can wait for it', function (string $theme, string $route) {
    setSetting('theme', $theme);
    enableTurnstile();
    enableRecaptcha();

    $response = $this->get(route($route))->assertOk();

    expect(substr_count($response->getContent(), 'data-callback="atomCaptchaChanged"'))
        ->toBeGreaterThanOrEqual(2)
        ->toBe(substr_count($response->getContent(), 'data-sitekey='));
    $response->assertSee('window.atomCaptchaChanged', escape: false);
})->with(['atom', 'dusk', 'official'])->with(['welcome', 'register', 'forgot.password.get']);
