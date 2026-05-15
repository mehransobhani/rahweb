<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UserIsRegularMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->isAdmin()) {
            abort(403, 'این بخش فقط برای کاربران عادی است');
        }

        return $next($request);
    }
}
