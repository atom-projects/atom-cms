<?php

namespace App\Actions\Fortify;

use App\Support\Captcha;
use Closure;
use Illuminate\Http\Request;

class EnsureCaptchaIsSolved
{
    public function handle(Request $request, Closure $next): mixed
    {
        Captcha::validate($request);

        return $next($request);
    }
}
