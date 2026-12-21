<?php

use App\Http\Middleware\RequireVote;
use App\Models\User;
use App\Services\SettingsService;
use Database\Seeders\WebsiteSettingsSeeder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Testing\TestResponse;

beforeEach(function () {
    installHotel();
    Cache::flush();
    config(['habbo.vote_site.enabled' => true, 'habbo.vote_site.name' => 'Atom Hotel']);
    $this->member = User::factory()->create(['rank' => 1]);
});

function launchClient(): TestResponse
{
    return test()->actingAs(test()->member)
        ->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
        ->postJson('/api/v1/client/launch', ['client' => 'nitro']);
}

test('a new install votes on FindRetros', function () {
    expect(DB::table('website_settings')->where('key', 'vote_site')->value('value'))->toBe('findretros');
});

test('players who have not voted are sent to the selected vote site', function (?string $site, string $checkUrl, string $voteUrl) {
    if ($site === null) {
        DB::table('website_settings')->where('key', 'vote_site')->delete();
    } else {
        setSetting('vote_site', $site);
    }
    Http::fake(['*' => Http::response('3')]);

    launchClient()->assertForbidden()->assertExactJson([
        'code' => 'vote_required',
        'message' => 'Please vote before entering the hotel.',
        'vote_url' => $voteUrl,
    ]);

    Http::assertSent(fn ($outbound) => $outbound->url() === $checkUrl && $outbound->hasHeader('Accept', 'text/plain'));
    expect($this->member->fresh()->auth_ticket)->toBeEmpty();
})->with([
    'no setting' => [null, 'https://findretros.com/legacy/validate?user=Atom%20Hotel&ip=203.0.113.10', 'https://findretros.com/servers/Atom%20Hotel/vote?minimal=1&return=1'],
    'findretros' => ['findretros', 'https://findretros.com/legacy/validate?user=Atom%20Hotel&ip=203.0.113.10', 'https://findretros.com/servers/Atom%20Hotel/vote?minimal=1&return=1'],
    'habboretros' => ['habboretros', 'https://habboretros.com/legacy/validate?user=Atom%20Hotel&ip=203.0.113.10', 'https://habboretros.com/servers/Atom%20Hotel/vote?minimal=1&return=1'],
]);

test('an unknown stored vote site falls back to FindRetros', function () {
    DB::table('website_settings')->where('key', 'vote_site')->update(['value' => 'otherretros']);
    Http::fake(['*' => Http::response('3')]);

    launchClient()->assertForbidden()->assertJsonPath('vote_url', 'https://findretros.com/servers/Atom%20Hotel/vote?minimal=1&return=1');
});

test('players who voted enter the hotel and the vote is remembered', function (string $site) {
    setSetting('vote_site', $site);
    Http::fake(['*' => Http::response(" 2\n")]);

    launchClient()->assertOk();
    launchClient()->assertOk();

    Http::assertSentCount(1);
})->with(['findretros', 'habboretros']);

test('players enter the hotel when the vote site is down', function (string $site) {
    setSetting('vote_site', $site);
    Http::fake(['*' => Http::response('service unavailable', 503)]);

    launchClient()->assertOk();
})->with(['findretros', 'habboretros']);

test('the vote check is skipped when it is turned off', function () {
    config(['habbo.vote_site.enabled' => false]);
    Http::fake();

    launchClient()->assertOk();

    Http::assertNothingSent();
});

test('a vote on one site does not count after the hotel switches to the other', function () {
    setSetting('vote_site', 'findretros');
    Http::fake([
        'findretros.com/*' => Http::response('2'),
        'habboretros.com/*' => Http::response('3'),
    ]);

    launchClient()->assertOk();

    setSetting('vote_site', 'habboretros');

    launchClient()->assertForbidden();
});

test('players enter but are checked again when the vote site gives an unknown answer', function (string $answer) {
    Http::fake(['*' => Http::response($answer)]);

    launchClient()->assertOk();
    launchClient()->assertOk();

    Http::assertSentCount(2);
})->with(['1', '<html>maintenance</html>']);

test('a browser request to the game is sent to the vote site', function () {
    Http::fake(['*' => Http::response('3')]);

    $this->actingAs($this->member)
        ->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
        ->get('/game/nitro')
        ->assertRedirect('https://findretros.com/servers/Atom%20Hotel/vote?minimal=1&return=1');
});

test('players enter the hotel when the vote site cannot be reached', function () {
    Http::fake(fn () => throw new ConnectionException('Connection refused'));

    launchClient()->assertOk();
});

test('the old vote middleware name still works', function () {
    expect(app('router')->getMiddleware())->toHaveKeys(['vote.redirect', 'findretros.redirect'])
        ->and(app('router')->getMiddleware()['findretros.redirect'])->toBe(RequireVote::class);
});

test('a server name with a space is encoded as %20', function () {
    Http::fake(['*' => Http::response('3')]);

    launchClient()->assertForbidden()->assertJsonPath('vote_url', 'https://findretros.com/servers/Atom%20Hotel/vote?minimal=1&return=1');

    Http::assertSent(fn ($outbound) => str_contains($outbound->url(), 'user=Atom%20Hotel&'));
});

test('an IPv6 player address is passed to the check unchanged', function () {
    Http::fake(['*' => Http::response('3')]);

    $this->actingAs($this->member)
        ->withServerVariables(['REMOTE_ADDR' => '2001:db8::7'])
        ->postJson('/api/v1/client/launch', ['client' => 'nitro'])
        ->assertForbidden();

    Http::assertSent(fn ($outbound) => ($outbound->data()['ip'] ?? null) === '2001:db8::7' || str_contains(urldecode($outbound->url()), 'ip=2001:db8::7'));
});

test('local addresses and novote skip the check', function (string $ip, string $query) {
    Http::fake();

    $this->actingAs($this->member)
        ->withServerVariables(['REMOTE_ADDR' => $ip])
        ->postJson('/api/v1/client/launch' . $query, ['client' => 'nitro'])
        ->assertOk();

    Http::assertNothingSent();
})->with([
    'ipv4 loopback' => ['127.0.0.1', ''],
    'ipv6 loopback' => ['::1', ''],
    'novote' => ['203.0.113.10', '?novote=1'],
]);

test('a stored vote site is trimmed and lowercased', function () {
    DB::table('website_settings')->where('key', 'vote_site')->update(['value' => ' HabboRetros ']);
    app(SettingsService::class)->refresh();
    Http::fake(['*' => Http::response('3')]);

    launchClient()->assertForbidden()->assertJsonPath('vote_url', 'https://habboretros.com/servers/Atom%20Hotel/vote?minimal=1&return=1');
});

test('an unknown stored vote site is logged', function () {
    DB::table('website_settings')->where('key', 'vote_site')->update(['value' => 'otherretros']);
    app(SettingsService::class)->refresh();
    Http::fake(['*' => Http::response('3')]);
    Log::spy();

    launchClient()->assertForbidden();

    Log::shouldHaveReceived('error')->withArgs(fn (string $message) => str_contains($message, 'vote_site') && str_contains($message, 'otherretros'))->once();
    expect(Cache::has('website-setting-refused:vote_site'))->toBeTrue();
});

test('the vote settings use the new env names and fall back to the old ones', function (array $env, bool $enabled, string $name) {
    $keys = ['VOTE_SITE_ENABLED', 'VOTE_SITE_NAME', 'FINDRETROS_ENABLED', 'FINDRETROS_NAME'];
    $before = array_map(fn ($key) => $_ENV[$key] ?? null, $keys);

    foreach ($keys as $key) {
        unset($_ENV[$key], $_SERVER[$key]);
        putenv($key);
    }
    foreach ($env as $key => $value) {
        $_ENV[$key] = $_SERVER[$key] = $value;
        putenv("$key=$value");
    }

    try {
        $config = require config_path('habbo.php');
    } finally {
        foreach ($keys as $i => $key) {
            unset($_ENV[$key], $_SERVER[$key]);
            putenv($key);
            if ($before[$i] !== null) {
                $_ENV[$key] = $_SERVER[$key] = $before[$i];
                putenv("$key={$before[$i]}");
            }
        }
    }

    expect($config['vote_site'])->toBe(['enabled' => $enabled, 'name' => $name]);
})->with([
    'nothing set' => [[], false, 'Example'],
    'new names' => [['VOTE_SITE_ENABLED' => 'true', 'VOTE_SITE_NAME' => 'new-name'], true, 'new-name'],
    'old names' => [['FINDRETROS_ENABLED' => 'true', 'FINDRETROS_NAME' => 'old-name'], true, 'old-name'],
    'new names win' => [['VOTE_SITE_NAME' => 'new-name', 'FINDRETROS_NAME' => 'old-name'], false, 'new-name'],
]);

test('the settings seeder adds the missing vote site and keeps the chosen one', function () {
    DB::table('website_settings')->where('key', 'vote_site')->delete();
    (new WebsiteSettingsSeeder)->run();
    expect(DB::table('website_settings')->where('key', 'vote_site')->value('value'))->toBe('findretros');

    DB::table('website_settings')->where('key', 'vote_site')->update(['value' => 'habboretros']);
    (new WebsiteSettingsSeeder)->run();
    expect(DB::table('website_settings')->where('key', 'vote_site')->value('value'))->toBe('habboretros');
});

test('the check follows a redirect to another host', function () {
    setSetting('vote_site', 'findretros');
    Http::fake([
        'findretros.com/*' => Http::response('', 301, ['Location' => 'https://habboretros.com/legacy/validate?user=Atom%20Hotel&ip=203.0.113.10']),
        'habboretros.com/*' => Http::response('2'),
    ]);

    launchClient()->assertOk();
});
