<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Mail\ResetPasswordMail;
use App\Models\PasswordResetToken;
use App\Models\User;
use App\Support\FrontendUrls;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;
use LogicException;

class ForgotPasswordController extends Controller
{
    public function __invoke(): View
    {
        return view('auth.passwords.forget');
    }

    public function submitForgetPassword(ForgotPasswordRequest $request): RedirectResponse|JsonResponse
    {
        $this->throttleResetLinks($request);

        $user = $this->accountFor($request->string('mail')->value());

        // Do not reveal whether the email exists, to prevent account enumeration.
        // Equal spellings all reach one account, so a silent cap per account limits its mails
        // and keeps its pending link when the cap is used up.
        if ($user !== null) {
            RateLimiter::attempt(
                'password-reset-mails:' . $user->id,
                3,
                fn () => $this->mailResetLink($user),
                max(1, (int) config('habbo.password_reset_token_time')) * 60,
            );
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => __('We have e-mailed your password reset link!')]);
        }

        return back()->with('success', __('We have e-mailed your password reset link!'));
    }

    public function showResetPassword(string $token): View|RedirectResponse
    {
        if (! $this->validToken($token)) {
            return $this->expired();
        }

        return view('auth.passwords.reset', ['token' => $token]);
    }

    public function submitResetPassword(ResetPasswordRequest $request, string $token): RedirectResponse|JsonResponse
    {
        $prt = $this->validToken($token);
        $owner = $prt?->owner();

        if ($prt === null || $owner === null) {
            $prt?->delete();

            if ($request->expectsJson()) {
                return response()->json(['code' => 'invalid_reset_token', 'message' => __('This token has expired!')], 422);
            }

            return $this->expired();
        }

        $owner->changePassword($request->password);
        $prt->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => __('Your password has been successfully reset!')]);
        }

        return redirect(app(FrontendUrls::class)->route('login'))->with('success', __('Your password has been successfully reset!'));
    }

    /**
     * The mail column's collation may ignore case and accents, so the account with
     * the exact address wins, and several loose matches without one find nobody.
     */
    private function accountFor(string $mail): ?User
    {
        $matches = User::where('mail', $mail)->get();

        return $matches->first(fn (User $user): bool => $user->mail === $mail)
            ?? ($matches->containsOneItem() ? $matches->first() : null);
    }

    private function mailResetLink(User $user): void
    {
        $token = Str::uuid()->toString();

        PasswordResetToken::where('email', $user->mail)->get()
            ->filter(fn (PasswordResetToken $row): bool => $row->email === $user->mail)
            ->each->delete();
        PasswordResetToken::create([
            'email' => $user->mail,
            'token' => PasswordResetToken::hashToken($token),
        ]);

        Mail::to($user->mail)->queue(new ResetPasswordMail($token));
    }

    private function validToken(string $token): ?PasswordResetToken
    {
        $prt = PasswordResetToken::where('token', PasswordResetToken::hashToken($token))->first();

        if ($prt !== null && $prt->hasExpired()) {
            $prt->delete();

            return null;
        }

        return $prt;
    }

    private function expired(): RedirectResponse
    {
        return to_route('forgot.password.get')->withErrors(['message' => __('This token has expired!')]);
    }

    /**
     * Runs after the captcha check, so a visitor without a solved captcha cannot use up the budget of an address.
     */
    private function throttleResetLinks(ForgotPasswordRequest $request): void
    {
        $limiter = RateLimiter::limiter('password-reset-links') ?? throw new LogicException('The password-reset-links rate limiter is not defined.');
        $limit = $limiter($request);
        $key = md5('password-reset-links' . $limit->key);

        if (RateLimiter::tooManyAttempts($key, $limit->maxAttempts)) {
            throw new ThrottleRequestsException(headers: ['Retry-After' => RateLimiter::availableIn($key)]);
        }

        RateLimiter::hit($key, $limit->decaySeconds);
    }
}
