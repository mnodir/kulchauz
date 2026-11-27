<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CourierMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('courier.login');
        }

        if (!auth()->user()->is_courier) {
            if (auth()->user()->is_admin) {
                return redirect()->route('dashboard');
            }

            return redirect()->route('home');
        }

        return $next($request);
    }
}