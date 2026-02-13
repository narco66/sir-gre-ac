<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = config('app.locale');

        if ($request->hasSession()) {
            $locale = (string) $request->session()->get('locale', $locale);
        }
        $allowed = ['fr', 'en', 'pt', 'es'];

        if (! in_array($locale, $allowed, true)) {
            $locale = 'fr';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
