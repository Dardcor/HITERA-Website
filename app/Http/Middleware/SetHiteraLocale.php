<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Padanan LanguageProvider + ThemeProvider: bahasa & tema dari settings user.
 * Untuk tamu, tema dibaca JS dari localStorage 'hitera-theme' (sama seperti sumber).
 */
class SetHiteraLocale
{
    public const LOCALES = ['id', 'en', 'ms', 'ja', 'zh'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = 'id';
        $theme = 'dark';
        $unreadCount = 0;

        if ($user = $request->user()) {
            $settings = $user->hiteraSettings();
            $locale = in_array($settings->bahasa, self::LOCALES, true) ? $settings->bahasa : 'id';
            $theme = $settings->tema === 'light' ? 'light' : 'dark';
            $unreadCount = $user->notifikasi()->where('is_read', false)->count();
        }

        app()->setLocale($locale);

        View::share('hiteraLocale', $locale);
        View::share('hiteraTheme', $theme);
        View::share('hiteraUnread', $unreadCount > 0);

        return $next($request);
    }
}
