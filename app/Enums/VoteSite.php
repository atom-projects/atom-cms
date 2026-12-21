<?php

namespace App\Enums;

/**
 * A vote site that answers the same keyless IP check at `/legacy/validate`.
 */
enum VoteSite: string
{
    case FindRetros = 'findretros';
    case HabboRetros = 'habboretros';

    public function baseUrl(): string
    {
        return match ($this) {
            self::FindRetros => 'https://findretros.com',
            self::HabboRetros => 'https://habboretros.com',
        };
    }

    public function checkUrl(): string
    {
        return $this->baseUrl() . '/legacy/validate';
    }

    public function voteUrl(string $serverName): string
    {
        return sprintf('%s/servers/%s/vote?minimal=1&return=1', $this->baseUrl(), rawurlencode($serverName));
    }
}
