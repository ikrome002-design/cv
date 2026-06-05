<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    /**
     * Record anonymous page views as foundational analytics data.
     *
     * Only successful, GET, non-asset HTML responses are counted. The session
     * hash is a one-way digest of the IP + user agent + APP_KEY, providing
     * crude session uniqueness without storing PII.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            try {
                PageView::create([
                    'path' => $request->path(),
                    'session_hash' => hash(
                        'sha256',
                        ($request->ip() ?? '').'|'.(string) $request->userAgent().'|'.config('app.key'),
                    ),
                    'referrer' => substr((string) $request->headers->get('referer'), 0, 250) ?: null,
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $response;
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($response->getStatusCode() >= 400) {
            return false;
        }

        $ignored = ['_ignition', 'sanctum', 'up', 'robots.txt', 'sitemap.xml', 'cv'];
        $path = $request->path();
        foreach ($ignored as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                return false;
            }
        }

        return true;
    }
}
