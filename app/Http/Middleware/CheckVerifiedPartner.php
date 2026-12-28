<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckVerifiedPartner
{
    /**
     * Ensure donors and NGOs are verified before participating in listings or claims.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Only enforce for donors and NGOs
        if (($user->isDonor() || $user->isNgo()) && !$user->is_verified) {
            return redirect()->route('verification.notice')
                ->with('warning', 'Your account verification is currently pending review by administrators. You cannot list or claim food until approved.');
        }

        return $next($request);
    }
}
