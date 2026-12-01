<?php

use App\Models\Miscellaneous\WebsiteLanguage;
use App\Models\Miscellaneous\WebsitePermission;
use App\Models\User;
use App\Services\PermissionsService;

function officialDocument(string $html): DOMXPath
{
    $document = new DOMDocument;
    $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);

    return new DOMXPath($document);
}

/** @return array<string, string> */
function officialLinks(DOMXPath $document, string $query): array
{
    $links = [];

    foreach ($document->query($query) as $link) {
        $links[trim(preg_replace('/\s+/', ' ', $link->textContent))] = $link->getAttribute('href');
    }

    return $links;
}

beforeEach(function () {
    installHotel();
    setSetting('theme', 'official');
    setSetting('enable_caching', '0');
});

test('the official theme gives guests the main menu and a login popup', function () {
    $response = $this->get(route('article.index'))->assertOk();
    $document = officialDocument($response->getContent());

    expect(officialLinks($document, '//nav[@aria-label="Main menu"]/ul//a[not(contains(@href, "/language/"))]'))->toBe([
        'Home' => route('welcome'),
        'Community' => route('article.index'),
        'Shop' => route('shop.index'),
        'Help center' => route('help-center.index'),
        'Leaderboard' => route('leaderboard.index'),
    ]);

    $login = $document->query('//*[@role="dialog" and @aria-label="Login"]//form[@action="' . route('login') . '"]');

    expect($login)->toHaveCount(1)
        ->and($login->item(0)->getAttribute('method'))->toBe('POST')
        ->and($document->query('//*[@role="dialog" and @aria-label="Login"]//form//input[@name="_token" and @value="' . csrf_token() . '"]'))->toHaveCount(1)
        ->and($document->query('//*[@role="dialog" and @aria-label="Login"]//form//input[@name="username"]'))->toHaveCount(1)
        ->and($document->query('//*[@role="dialog" and @aria-label="Login"]//form//input[@name="password" and @type="password"]'))->toHaveCount(1)
        ->and($document->query('//form[@action="' . route('logout') . '"]'))->toHaveCount(0)
        ->and($document->query('//a[@href="' . route('nitro-client') . '"]'))->toHaveCount(0);
});

test('the official theme gives members a personal menu and one protected logout form', function () {
    $user = User::factory()->create(['rank' => 1]);

    $response = $this->actingAs($user)->get(route('article.index'))->assertOk();
    $document = officialDocument($response->getContent());

    expect(officialLinks($document, '//nav[@aria-label="Main menu"]/ul//a[not(contains(@href, "/language/"))]'))->toBe([
        'Home' => route('me.show'),
        'Community' => route('article.index'),
        'Shop' => route('shop.index'),
        'Help center' => route('help-center.index'),
        'Leaderboard' => route('leaderboard.index'),
        'Play in browser' => route('nitro-client'),
    ]);

    expect(officialLinks($document, '//ul[@aria-label="Account menu"]//a'))->toBe([
        'View my public profile' => route('home.show', $user->username),
        'Settings' => route('settings.account.show'),
        'Badge drawer' => route('draw-badge'),
        'Help' => route('help-center.index'),
    ]);

    $logout = $document->query('//form[@action="' . route('logout') . '"]');

    expect($logout)->toHaveCount(1)
        ->and($logout->item(0)->getAttribute('method'))->toBe('POST')
        ->and($document->query('//form[@action="' . route('logout') . '"]//input[@name="_token" and @value="' . csrf_token() . '"]'))->toHaveCount(1)
        ->and($document->query('//*[@role="dialog" and @aria-label="Login"]'))->toHaveCount(0);
});

test('the official theme shows the app button only when the AIR client is enabled', function (bool $enabled) {
    config(['habbo.client.air_enabled' => $enabled]);

    $response = $this->actingAs(User::factory()->create())->get(route('article.index'))->assertOk();
    $document = officialDocument($response->getContent());

    expect($document->query('//nav[@aria-label="Main menu"]/ul//a[@href="' . route('air-client') . '"]'))->toHaveCount($enabled ? 1 : 0);
})->with([
    'enabled' => [true],
    'disabled' => [false],
]);

test('the official theme marks the menu entry that owns the page', function (string $route, string $label) {
    $response = $this->actingAs(User::factory()->create())->get(route($route))->assertOk();
    $document = officialDocument($response->getContent());
    $current = $document->query('//nav[@aria-label="Main menu"]/ul//a[@aria-current="page"]');

    expect($current)->toHaveCount(1)
        ->and(trim($current->item(0)->textContent))->toBe($label);
})->with([
    'news' => ['article.index', 'Community'],
    'staff' => ['staff.index', 'Community'],
    'shop' => ['shop.index', 'Shop'],
    'help center' => ['help-center.index', 'Help center'],
    'leaderboard' => ['leaderboard.index', 'Leaderboard'],
    'me' => ['me.show', 'Home'],
    'badge drawer' => ['draw-badge', 'Home'],
]);

test('the official theme lists the community pages in the section bar', function () {
    $response = $this->actingAs(User::factory()->create())->get(route('staff.index'))->assertOk();
    $document = officialDocument($response->getContent());

    expect(officialLinks($document, '//nav[@aria-label="Section menu"]//a'))->toMatchArray([
        'News' => route('article.index'),
        'Staff' => route('staff.index'),
        'Teams' => route('teams.index'),
        'Team applications' => route('team-applications.index'),
        'Staff applications' => route('staff-applications.index'),
    ])
        ->and($document->query('//nav[@aria-label="Section menu"]//a[@aria-current="page"]')->item(0)?->getAttribute('href'))->toBe(route('staff.index'));
});

test('the official theme only links the ticket list for ticket managers', function (bool $allowed) {
    WebsitePermission::query()->where('permission', 'manage_website_tickets')->update(['min_rank' => $allowed ? 1 : 7]);
    app(PermissionsService::class)->refresh();

    $response = $this->actingAs(User::factory()->create(['rank' => 1]))->get(route('help-center.index'))->assertOk();
    $document = officialDocument($response->getContent());
    $tabs = officialLinks($document, '//nav[@aria-label="Section menu"]//a');

    expect($tabs['Submit a ticket'] ?? null)->toBe(route('help-center.ticket.create'))
        ->and(in_array(route('help-center.ticket.index'), $tabs, true))->toBe($allowed);
})->with([
    'ticket manager' => [true],
    'member' => [false],
]);

test('the official theme marks its pages and loads its own fonts', function () {
    $response = $this->get(route('article.index'))->assertOk();

    expect($response->getContent())
        ->toContain('data-theme="official"')
        ->toContain('assets/official/fonts/UbuntuRegular-latin.woff2');
});

test('the official theme gives phones a sidebar with the menu, the client and the languages', function () {
    $user = User::factory()->create(['rank' => 1]);

    $response = $this->actingAs($user)->get(route('article.index'))->assertOk();
    $document = officialDocument($response->getContent());
    $sidebar = '//*[@id="official-mobile-menu"]';

    expect($document->query('//nav[@aria-label="Main menu"]//button[@aria-controls="official-mobile-menu"]'))->toHaveCount(1)
        ->and(officialLinks($document, $sidebar . '/ul//a'))->toBe([
            'Home' => route('me.show'),
            'Community' => route('article.index'),
            'Shop' => route('shop.index'),
            'Help center' => route('help-center.index'),
            'Leaderboard' => route('leaderboard.index'),
        ])
        ->and($document->query($sidebar . '//a[@href="' . route('nitro-client') . '"]'))->toHaveCount(1)
        ->and($document->query($sidebar . '//ul[@aria-label="Language"]//a[contains(@href, "/language/")]')->length)->toBeGreaterThan(1);
});

test('the official theme lets visitors pick one of the enabled languages in the menu bar', function () {
    WebsiteLanguage::query()->whereNotIn('country_code', ['en', 'fr'])->delete();

    $response = $this->withSession(['locale' => 'fr'])->get(route('article.index'))->assertOk();
    $document = officialDocument($response->getContent());

    expect(officialLinks($document, '//nav[@aria-label="Main menu"]/ul//ul[@id="official-language-menu"]//a'))->toBe([
        'English' => route('language.select', 'en'),
        'Français' => route('language.select', 'fr'),
    ])
        ->and($document->query('//ul[@id="official-language-menu"]//a[@aria-current="true"]')->item(0)?->textContent)->toContain('Français')
        ->and($document->query('//footer//a[contains(@href, "/language/")]'))->toHaveCount(0);
});

test('the official theme gives guests a forgot password popup', function () {
    $response = $this->get(route('article.index'))->assertOk();
    $document = officialDocument($response->getContent());

    $form = $document->query('//*[@role="dialog" and @aria-label="Forgot your password?"]//form[@action="' . route('forgot.password.post') . '"]');

    expect($form)->toHaveCount(1)
        ->and($form->item(0)->getAttribute('method'))->toBe('POST')
        ->and($document->query('//*[@aria-label="Forgot your password?"]//form//input[@name="_token" and @value="' . csrf_token() . '"]'))->toHaveCount(1)
        ->and($document->query('//*[@aria-label="Forgot your password?"]//form//input[@name="mail" and @type="email"]'))->toHaveCount(1)
        ->and($document->query('//*[@aria-label="Login"]//a[@href="' . route('forgot.password.get') . '"]'))->toHaveCount(1);
});

test('the official forgot password page is the popup over a blurred page', function () {
    $response = $this->get(route('forgot.password.get'))->assertOk();
    $document = officialDocument($response->getContent());

    expect($document->query('//*[@role="dialog" and @aria-label="Forgot your password?"]//input[@name="mail"]'))->toHaveCount(1)
        ->and($document->query('//main//form'))->toHaveCount(0)
        ->and($document->query('//main//*[@aria-hidden="true" and contains(@class, "blur-[3px]")]'))->toHaveCount(1);
});

test('the official theme reopens the forgot password popup after a failed send', function () {
    $response = $this->from(route('article.index'))
        ->followingRedirects()
        ->post(route('forgot.password.post'), ['official_form' => 'forgot', 'mail' => 'not-an-email']);

    expect($response->getContent())->toContain("\$dispatch('open-modal', 'official-forgot')");
});

test('the official theme keeps guests on a members page behind the login popup', function () {
    $response = $this->get(route('me.show'))->assertUnauthorized();
    $document = officialDocument($response->getContent());

    expect($document->query('//*[@role="dialog" and @aria-label="Login"]//form[@action="' . route('login') . '"]'))->toHaveCount(1)
        ->and($document->query('//main//*[@aria-hidden="true" and contains(@class, "blur-[3px]")]'))->toHaveCount(1)
        ->and(session('url.intended'))->toBe(route('me.show'));
});

test('other themes still send guests on a members page to the login route', function () {
    setSetting('theme', 'dusk');

    $this->get(route('me.show'))->assertRedirect(route('login'));
});

test('members pages still answer JSON requests from guests with a plain 401', function () {
    $this->getJson(route('me.show'))->assertUnauthorized()->assertJson(['message' => 'Unauthenticated.']);
});

test('logging in from the official login popup returns the guest to the members page', function () {
    $user = User::factory()->create(['rank' => 1]);

    $this->get(route('me.show'))->assertUnauthorized();

    $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password'])
        ->assertRedirect(route('me.show'));
});
