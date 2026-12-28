<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user()) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        $userRole = $request->user()->role?->slug;

        // If user's account is suspended
        if ($request->user()->status === 'suspended') {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Your account has been suspended. Please contact support.');
        }

        // Check if user's role matches any allowed role
        if (!in_array($userRole, $roles, true)) {
            abort(403, 'Unauthorized access. Your role (' . ucfirst($userRole ?? 'Unknown') . ') cannot access this resource.');
        }

        return $next($request);
    }
}
