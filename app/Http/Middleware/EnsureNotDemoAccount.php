<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keeps demo accounts out of account settings. Changing the email would send mail
 * to any address a visitor types, and the rest (password, two-factor, passkeys,
 * deleting the account) means nothing for an account that's deleted anyway.
 */
class EnsureNotDemoAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isDemo()) {
            return to_route('dashboard')->with('status', __('Account settings aren’t part of the demo.'));
        }

        return $next($request);
    }
}
