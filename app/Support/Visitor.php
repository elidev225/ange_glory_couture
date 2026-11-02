<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Cookie-less visitor identification used by the built-in statistics.
 *
 * The hash changes every day and cannot be reversed to an IP address.
 */
class Visitor
{
    public static function hash(Request $request): string
    {
        return hash('sha256', implode('|', [
            $request->ip(),
            (string) $request->userAgent(),
            now()->toDateString(),
            config('app.key'),
        ]));
    }

    public static function device(Request $request): string
    {
        $agent = strtolower((string) $request->userAgent());

        return match (true) {
            str_contains($agent, 'ipad') || str_contains($agent, 'tablet') => 'tablet',
            str_contains($agent, 'mobi') || str_contains($agent, 'android') => 'mobile',
            default => 'desktop',
        };
    }

    public static function isBot(Request $request): bool
    {
        $agent = (string) $request->userAgent();

        return $agent === '' || preg_match('/bot|crawl|spider|slurp|preview|monitor|curl|wget|python|headless/i', $agent) === 1;
    }
}
