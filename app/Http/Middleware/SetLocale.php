<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // User yang login pakai pilihan di database, tamu pakai session.
        $locale = $request->user()?->locale ?? $request->session()->get('locale');

        if (! in_array($locale, ['id', 'en'], true)) {
            $locale = config('app.locale');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}