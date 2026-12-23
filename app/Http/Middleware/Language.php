<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Language
{
    public const OPTIONS = ['en'=>'English','id'=>'Bahasa Indonesia','ms'=>'Bahasa Melayu','zh_CN'=>'简体中文 (Mandarin)'];

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $locale = $request->routeIs('reports.pdf','reports.year.pdf')
            ? $user?->report_locale : ($user?->ui_locale ?? $request->session()->get('ui_locale'));
        app()->setLocale(isset(self::OPTIONS[$locale]) ? $locale : 'en');
        return $next($request);
    }

    public static function date($date, string $format): string
    {
        if (app()->getLocale()==='en') return $date->format($format);
        $zh = app()->getLocale()==='zh_CN';
        $formats = $zh
            ? ['F Y'=>'Y年n月','j F Y'=>'Y年n月j日','F'=>'n月','M'=>'n月','D, j M'=>'n月j日 D','j M'=>'n月j日','j M Y'=>'Y年n月j日']
            : [];
        return $date->avoidMutation()->locale(app()->getLocale())->translatedFormat($formats[$format] ?? $format);
    }
}