<?php

namespace App\Http\Middleware;

use App\Support\FrontendUrls;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Themes with an `auth.locked` view keep guests on the page and ask them to log in there.
     *
     * @param  array<int, string>  $guards
     */
    protected function unauthenticated($request, array $guards): void
    {
        if ($this->showsLockedPage($request)) {
            redirect()->setIntendedUrl($request->fullUrl());

            throw new HttpResponseException(response()->view('auth.locked', status: 401));
        }

        parent::unauthenticated($request, $guards);
    }

    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        return $request->is('api/v1', 'api/v1/*') || $request->expectsJson() ? null : app(FrontendUrls::class)->route('login');
    }

    private function showsLockedPage(Request $request): bool
    {
        return $request->isMethod('GET')
            && ! $request->expectsJson()
            && ! $request->is('api/*', 'housekeeping', 'housekeeping/*')
            // @phpstan-ignore method.impossibleType (theme views are unknown to static analysis)
            && view()->exists('auth.locked');
    }
}
