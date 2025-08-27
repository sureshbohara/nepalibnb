<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UpdateLastSeen
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Update last_seen only if null or > 60 seconds ago
            if (!$user->last_seen || $user->last_seen->diffInSeconds(now()) > 60) {
                $user->update(['last_seen' => now()]);
            }
        }

        return $next($request);
    }
}
