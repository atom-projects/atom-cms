<?php

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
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
    'habboretros' => ['habboretros', 'https://www.habboretros.com/legacy/validate?user=Atom%20Hotel&ip=203.0.113.10', 'https://www.habboretros.com/servers/Atom%20Hotel/vote?minimal=1&return=1'],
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
        'www.habboretros.com/*' => Http::response('3'),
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
