<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use App\Support\Visitor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisit
{
    /**
     * Record page views of the public site for the admin statistics.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200 || Visitor::isBot($request)) {
            return;
        }

        if (auth('web')->check()) {
            return;
        }

        $referrerHost = parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);

        Visit::query()->create([
            'visitor_hash' => Visitor::hash($request),
            'path' => '/'.ltrim($request->path(), '/'),
            'route_name' => $request->route()?->getName(),
            'product_id' => $request->attributes->get('visit_product_id'),
            'referrer_host' => $referrerHost && $referrerHost !== $request->getHost() ? $referrerHost : null,
            'device' => Visitor::device($request),
            'country' => $request->headers->get('CF-IPCountry'),
            'locale' => app()->getLocale(),
            'created_at' => now(),
        ]);
    }
}
