<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->is_admin) {
            if (auth()->user()->is_courier) {
                return redirect()->route('courier.dashboard');
            }

            return redirect()->route('home');
        }

        return $next($request);
    }
}
