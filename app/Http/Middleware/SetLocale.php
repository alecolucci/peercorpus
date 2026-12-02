<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED = ['pt_BR', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = 'pt_BR';

        // 1. Cookie persistente (sobrevive ao logout e à limpeza de sessão)
        $cookieLocale = $request->cookie('locale');
        if (!empty($cookieLocale)) {
            $locale = $cookieLocale;
        }

        // 2. Sessão ativa
        if ($request->hasSession() && $request->session()->has('locale')) {
            $locale = $request->session()->get('locale');
        }

        // 3. Usuário autenticado (se tiver locale definido)
        if ($request->user() && !empty($request->user()->locale)) {
            $locale = $request->user()->locale;
        }

        // Fallback seguro
        if (!in_array($locale, self::SUPPORTED, true)) {
            $locale = 'pt_BR';
        }

        App::setLocale($locale);

        return $next($request);
    }
}