<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED_LOCALES = ['en', 'bn'];

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = null;

        if ($request->segment(1) === 'bn') {
            $locale = 'bn';
        } elseif ($request->hasSession() && in_array($request->session()->get('locale'), self::SUPPORTED_LOCALES, true)) {
            $locale = $request->session()->get('locale');
        } elseif (in_array($request->cookie('app_locale'), self::SUPPORTED_LOCALES, true)) {
            $locale = $request->cookie('app_locale');
        }

        App::setLocale($locale ?? config('app.locale', 'en'));

        return $next($request);
    }
}
