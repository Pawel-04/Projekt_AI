<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Sprawdzamy, czy użytkownik jest zalogowany i ma rolę admin w bazie
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Zwykłego użytkownika blokujemy błędem 403 (Zabronione)
        abort(403, 'Odmowa dostępu. Ta strefa jest przeznaczona tylko dla administratorów systemu.');
    }
}
