<?php

use App\Models\Articles\WebsiteArticle;
use Database\Seeders\WebsiteArticleSeeder;

beforeEach(function () {
    installHotel();
    setSetting('hotel_name', 'Test & Hotel');
    WebsiteArticle::query()->where('slug', 'atom-cms-has-been-installed')->delete();
});

test('the welcome article names the hotel and links to housekeeping', function () {
    $this->seed(WebsiteArticleSeeder::class);

    $story = WebsiteArticle::query()->where('slug', 'atom-cms-has-been-installed')->sole()->full_story;

    expect($story)
        ->toContain('Welcome to Test &amp; Hotel!')
        ->toContain('href="/housekeeping"')
        ->not->toContain('retros.guide');
});

test('every guide the welcome article links to exists in the documentation', function () {
    $this->seed(WebsiteArticleSeeder::class);

    $story = WebsiteArticle::query()->where('slug', 'atom-cms-has-been-installed')->sole()->full_story;

    preg_match_all('#https://github\.com/atom-projects/atom-cms/blob/main/(docs/wiki/[^"]+)#', $story, $links);

    expect($links[1])->not->toBeEmpty();

    foreach ($links[1] as $path) {
        expect(base_path(rawurldecode($path)))->toBeFile();
    }
});

test('seeding twice keeps one welcome article', function () {
    $this->seed(WebsiteArticleSeeder::class);
    $this->seed(WebsiteArticleSeeder::class);

    expect(WebsiteArticle::query()->where('slug', 'atom-cms-has-been-installed')->count())->toBe(1);
});
