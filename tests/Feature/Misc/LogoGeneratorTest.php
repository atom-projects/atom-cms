<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    installHotel();
});

test('staff can upload a generated logo', function () {
    $this->app->usePublicPath(Storage::fake('logo-uploads')->path(''));
    $staff = User::factory()->create(['rank' => 7]);

    $this->actingAs($staff)
        ->post(route('store.generated-logo'), [
            'logo' => UploadedFile::fake()->image('logo.png', 100, 40),
        ])
        ->assertOk()
        ->assertJson(['success' => true]);

    $logoPath = setting('cms_logo');
    $firstAbsolutePath = public_path(ltrim((string) $logoPath, '/'));

    try {
        expect($logoPath)->toContain('generated-logos')
            ->and(file_exists($firstAbsolutePath))->toBeTrue();

        $this->actingAs($staff)
            ->post(route('store.generated-logo'), [
                'logo' => UploadedFile::fake()->image('replacement.webp', 120, 50),
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $replacementPath = setting('cms_logo');

        expect($replacementPath)->not->toBe($logoPath)
            ->and(file_exists($firstAbsolutePath))->toBeFalse()
            ->and(file_exists(public_path(ltrim((string) $replacementPath, '/'))))->toBeTrue()
            ->and(File::files(public_path('assets/images/generated-logos')))->toHaveCount(1);
    } finally {
        File::deleteDirectory(public_path('assets/images/generated-logos'));
    }
});

test('users without the permission cannot replace the logo', function () {
    $user = User::factory()->create(['rank' => 1]);

    $this->actingAs($user)
        ->post(route('store.generated-logo'), [
            'logo' => UploadedFile::fake()->image('logo.png', 100, 40),
        ])
        ->assertForbidden();

    expect(setting('cms_logo'))->not->toContain('generated-logos');
});

test('the official logo font ships every letter', function () {
    foreach (range('a', 'z') as $letter) {
        expect(public_path("assets/images/logo-generator/official/{$letter}.png"))->toBeFile();
    }
});

test('every theme offers the official logo font', function (string $theme) {
    setSetting('theme', $theme);
    setSetting('enable_caching', '0');

    $this->actingAs(User::factory()->create(['rank' => 7]))
        ->get(route('logo-generator.index'))
        ->assertOk()
        ->assertSee("selectFont('official')", false)
        ->assertSee('/assets/images/logo-generator/official/a.png', false);
})->with(['atom', 'dusk', 'official']);

test('the official theme picks the official logo font first', function () {
    setSetting('theme', 'official');
    setSetting('enable_caching', '0');

    $this->actingAs(User::factory()->create(['rank' => 7]))
        ->get(route('logo-generator.index'))
        ->assertOk()
        ->assertSee("fontType: 'official'", false)
        ->assertSeeInOrder(['logo-generator/official/a.png', 'logo-generator/atom/a.png'], false);
});
