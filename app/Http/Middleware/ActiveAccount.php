<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ActiveAccount
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || !$request->user()->is_active) {
            return response()->json([
                'message' => 'Account is inactive'
            ], 403);
        }

        return $next($request);
    }
}