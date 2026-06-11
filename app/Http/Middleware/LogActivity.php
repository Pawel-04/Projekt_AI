<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        // Do terminala — ogólna informacja o żądaniu (bez danych użytkownika)
        Log::channel('stderr')->info(
            "Someone did {$request->method()} on '" . ($request->route()?->uri() ?? $request->getRequestUri()) . "'"
        );

        // Do pliku laravel.log — szczegółowa informacja z emailem użytkownika
        $email = $request->user() ? $request->user()->email : 'anonymous';
        Log::channel('single')->info(
            "'{$email}' did {$request->method()} on '{$request->getRequestUri()}'"
        );

        return $next($request);
    }
}
