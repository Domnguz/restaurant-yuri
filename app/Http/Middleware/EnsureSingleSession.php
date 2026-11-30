<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSingleSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $currentSessionId = $request->session()->getId();

        if ($user->active_session_id !== null && $user->active_session_id !== $currentSessionId && $user->session_expires_at?->isFuture()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Tu sesión fue cerrada desde otro dispositivo o por el administrador.'], 401);
            }

            return redirect()->route('login')->with('status', 'Tu sesión fue cerrada porque la cuenta está activa en otro dispositivo o fue liberada por el administrador.');
        }

        if ($user->active_session_id === null && ! app()->runningUnitTests()) {
            $user->registerActiveSession($currentSessionId);
        } elseif ($user->active_session_id === $currentSessionId && ($user->session_expires_at === null || $user->session_expires_at->lt(now()->addMinutes(10)))) {
            $user->registerActiveSession($currentSessionId);
        }

        return $next($request);
    }
}
