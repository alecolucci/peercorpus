<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $locale = App::getLocale();

        // Carrega traduções JSON do idioma ativo (com fallback para pt_BR)
        $translations = $this->loadJsonTranslations($locale);

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            'locale' => $locale,
            'supportedLocales' => SetLocale::SUPPORTED,
            'translations' => $translations,
        ];
    }

    private function loadJsonTranslations(string $locale): array
    {
        $fallback = $this->readLocaleJsonFiles('pt_BR');
        $current = $locale === 'pt_BR' ? $fallback : $this->readLocaleJsonFiles($locale);

        return array_replace_recursive($fallback, $current);
    }

    private function readLocaleJsonFiles(string $locale): array
    {
        $path = lang_path($locale);
        if (!is_dir($path)) {
            return [];
        }

        $merged = [];
        foreach (glob($path . '/*.json') ?: [] as $file) {
            $domain = basename($file, '.json');
            $decoded = json_decode(file_get_contents($file), true);
            if (is_array($decoded)) {
                $merged[$domain] = $decoded;
            }
        }

        return $merged;
    }
}
