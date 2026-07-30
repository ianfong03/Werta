<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && (is_null($user->role) || is_null($user->pdpa_consent_at)) && !$request->routeIs('profile.complete', 'profile.complete.post', 'logout')) {
            return redirect()->route('profile.complete');
        }

        return $next($request);
    }
}
