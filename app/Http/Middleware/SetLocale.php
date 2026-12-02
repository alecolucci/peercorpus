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
        $locale = config('app.locale', 'pt_BR');

        // 1. Preferência persistida do usuário autenticado
        if ($request->user() && !empty($request->user()->locale)) {
            $locale = $request->user()->locale;
        }

        // 2. Escolha ativa na sessão (sobrescreve ao alternar no seletor)
        if ($request->hasSession() && $request->session()->has('locale')) {
            $locale = $request->session()->get('locale');
        }

        // Garante fallback seguro caso receba um valor inválido
        if (!in_array($locale, self::SUPPORTED, true)) {
            $locale = 'pt_BR';
        }

        App::setLocale($locale);

        return $next($request);
    }
}