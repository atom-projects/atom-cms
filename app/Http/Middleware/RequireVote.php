<?php

namespace App\Http\Middleware;

use App\Services\VoteService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* Credits to Kani for this */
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
