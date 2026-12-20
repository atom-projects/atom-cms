<?php

namespace App\Services;

use App\Enums\VoteSite;
use App\Support\OutboundHttp;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/* Credits to Kani for this */

class VoteService
{
    public const VOTED_CACHE_KEY = 'voted.%s.%s';

    public function __construct(private readonly SettingsService $settings) {}

    /**
     * Check the user has voted.
     */
    public function hasVoted(Request $request): bool
    {
        if (! config('habbo.vote_site.enabled')) {
            return true;
        }

        $ip = $request->ip();
        $site = $this->site();
        $cacheKey = sprintf(self::VOTED_CACHE_KEY, $site->value, $ip);

        if ($ip === '127.0.0.1') {
            return true;
        }

        if ($request->has('novote')) {
            return true;
        }

        if (Cache::has($cacheKey)) {
            return true;
        }

        try {
            $response = OutboundHttp::request()
                ->accept('text/plain')
                ->get($site->checkUrl(), [
                    'user' => config('habbo.vote_site.name'),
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
        return VoteSite::tryFrom((string) $this->settings->getOrDefault('vote_site', '')) ?? VoteSite::FindRetros;
    }
}
