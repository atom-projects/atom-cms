<?php

namespace App\Services;

use App\Enums\VoteSite;
use App\Support\OutboundHttp;
use App\Support\WebsiteSettingRules;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class VoteService
{
    public const VOTED_CACHE_KEY = 'voted.%s.%s.%s';

    public function __construct(private readonly SettingsService $settings) {}

    /**
     * Whether the player voted in the last 24 hours, or the check cannot be done.
     */
    public function hasVoted(Request $request): bool
    {
        if (! config('habbo.vote_site.enabled')) {
            return true;
        }

        $name = (string) config('habbo.vote_site.name');

        if ($name === '') {
            if (Cache::add('vote-site-name-missing', true, now()->addMinutes(10))) {
                Log::warning('The vote check is on, but VOTE_SITE_NAME is not set. Players enter without a vote.');
            }

            return true;
        }

        $ip = $request->ip();
        $site = $this->site();
        $cacheKey = sprintf(self::VOTED_CACHE_KEY, $site->value, hash('sha256', $name), $ip);

        if (in_array($ip, ['127.0.0.1', '::1'], true)) {
            return true;
        }

        if (Cache::has($cacheKey)) {
            return true;
        }

        try {
            $response = OutboundHttp::request()
                ->accept('text/plain')
                ->get($site->checkUrl(), [
                    'user' => $name,
                    'ip' => $ip,
                ]);
        } catch (ConnectionException $exception) {
            Log::warning('Vote site verification was unavailable.', [
                'exception_class' => $exception::class,
            ]);

            return true;
        }

        if (! $response->successful()) {
            Log::warning('Vote site verification returned an error.', [
                'status' => $response->status(),
            ]);

            return true;
        }

        $answer = trim($response->body());

        if ($answer === '2') {
            Cache::put($cacheKey, true, now()->addMinutes(30));

            return true;
        }

        if ($answer === '3') {
            return false;
        }

        Log::warning('Vote site verification gave an unknown answer.');

        return true;
    }

    /**
     * Retrieve the url where the player votes.
     */
    public function voteUrl(): string
    {
        return $this->site()->voteUrl((string) config('habbo.vote_site.name'));
    }

    private function site(): VoteSite
    {
        $value = (string) $this->settings->getOrDefault('vote_site', '');
        $site = VoteSite::tryFrom(strtolower(trim($value)));

        if ($site === null && trim($value) !== '') {
            WebsiteSettingRules::reportRefused('vote_site', $value);
        }

        return $site ?? VoteSite::FindRetros;
    }
}
