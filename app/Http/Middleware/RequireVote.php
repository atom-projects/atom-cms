<?php

namespace App\Http\Middleware;

use App\Services\VoteService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends players who have not voted to the vote site: JSON with a 403 status for API and JSON requests, a redirect otherwise.
 */
class RequireVote
{
    public function __construct(private readonly VoteService $votes) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (config('habbo.vote_site.enabled') && ! $this->votes->hasVoted($request)) {
            if ($request->is('api/v1/*') || $request->expectsJson()) {
                return response()->json(['code' => 'vote_required', 'message' => __('Please vote before entering the hotel.'), 'vote_url' => $this->votes->voteUrl()], 403);
            }

            return redirect($this->votes->voteUrl());
        }

        return $next($request);
    }
}
