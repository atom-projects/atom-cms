<?php

namespace Database\Seeders;

use App\Models\Articles\WebsiteArticle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WebsiteArticleSeeder extends Seeder
{
    private const STORY = <<<'HTML'
        <p><strong>Welcome to %s!</strong> Atom CMS is installed and your website works. Thank you for choosing Atom CMS.</p>
        <p>We posted this article so your news page is not empty. When you post your own news, you can edit or delete it in Housekeeping.</p>
        <h3>Your first steps</h3>
        <ol>
        <li>Log in with your staff account and open <a href="/housekeeping">Housekeeping</a>. There you manage your settings, users, news, shop and more.</li>
        <li>Choose a theme and the languages your players can use. Read <a href="https://github.com/atom-projects/atom-cms/blob/main/docs/wiki/3.-Theme-system.md">Theme system</a> and <a href="https://github.com/atom-projects/atom-cms/blob/main/docs/wiki/2.-Language-%%26-translations.md">Language and translations</a>.</li>
        <li>Connect your game client. Read <a href="https://github.com/atom-projects/atom-cms/blob/main/docs/wiki/8.-Nitro-setup.md">Nitro, Flash and AIR clients</a>.</li>
        <li>If you want to sell items, set up the shop. Read <a href="https://github.com/atom-projects/atom-cms/blob/main/docs/wiki/9.-Shop-setup.md">Shop and PayPal</a>.</li>
        </ol>
        <h3>Protect your hotel</h3>
        <ul>
        <li><a href="https://github.com/atom-projects/atom-cms/blob/main/docs/wiki/4.-Bot-protection.md">Bot protection</a> stops bots from creating accounts.</li>
        <li><a href="https://github.com/atom-projects/atom-cms/blob/main/docs/wiki/5.-VPN-Prevention.md">VPN and IP restrictions</a> block VPNs and the IP addresses you choose.</li>
        <li><a href="https://github.com/atom-projects/atom-cms/blob/main/docs/wiki/Two%%E2%%80%%90factor-authentication.md">Two-factor authentication</a> asks for a code from an app when someone logs in.</li>
        </ul>
        <h3>Need help?</h3>
        <p>Every guide is in the <a href="https://github.com/atom-projects/atom-cms/blob/main/docs/wiki/README.md">Atom CMS documentation</a>. If you still have a question, ask in our <a href="https://discord.gg/pP6HyZedAj">Discord</a>.</p>
        <p>Good luck with your hotel!</p>
        HTML;

    public function run(): void
    {
        if (User::count() === 0) {
            User::factory()->create();
        }

        $title = 'Atom CMS has been installed';
        $slug = Str::slug($title);

        WebsiteArticle::firstOrCreate(['slug' => $slug], [
            'slug' => $slug,
            'title' => $title,
            'short_story' => 'Atom CMS is installed and your hotel is ready. Here are your first steps.',
            'full_story' => sprintf(self::STORY, e(setting('hotel_name'))),
            'user_id' => User::first()->id,
            'image' => 'website_news_images/default.png',
        ]);
    }
}
