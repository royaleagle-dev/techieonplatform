<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Counts page views per visitor, per page, per day.
 * Tracking must never break a page, so every failure is swallowed and logged.
 */
class TrackPageVisit
{
    public const VISITOR_COOKIE = 'top_vid';

    /** Set by the frontend after login / application (see layouts/app.blade.php). */
    public const EMAIL_COOKIE = 'top_user_email';

    /** Paths that are not public pages. */
    private const IGNORED_PREFIXES = ['admin', 'livewire', 'filament', 'up', 'storage', 'assets', 'build'];

    private const BOT_PATTERN = '/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp|curl|wget|python|headless/i';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldTrack($request, $response)) {
            return $response;
        }

        $visitorId = $request->cookie(self::VISITOR_COOKIE);
        if (! is_string($visitorId) || ! Str::isUuid($visitorId)) {
            $visitorId = (string) Str::uuid();
            // 1 year, first-party, not readable by JavaScript
            $response->headers->setCookie(
                Cookie::create(self::VISITOR_COOKIE, $visitorId, now()->addYear(), '/', null, $request->isSecure(), true, false, 'lax')
            );
        }

        try {
            $this->record($request, $visitorId);
        } catch (\Throwable $e) {
            Log::warning('Page visit tracking failed: '.$e->getMessage());
        }

        return $response;
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $request->ajax() || $request->expectsJson()) {
            return false;
        }

        if (! $response->isSuccessful()) {
            return false;
        }

        $first = explode('/', trim($request->path(), '/'))[0];
        if (in_array($first, self::IGNORED_PREFIXES, true)) {
            return false;
        }

        return ! preg_match(self::BOT_PATTERN, (string) $request->userAgent());
    }

    private function record(Request $request, string $visitorId): void
    {
        $now = now();
        $email = $request->cookie(self::EMAIL_COOKIE);
        $email = is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL) ? strtolower($email) : null;

        $update = [
            'visits' => DB::raw('visits + 1'),
            'last_visited_at' => $now,
            'updated_at' => $now,
        ];
        if ($email) {
            $update['user_email'] = $email;
        }

        // Insert the day's first view, or add 1 to the existing count, in one query.
        PageVisit::query()->upsert(
            [[
                'visit_date' => $now->toDateString(),
                'path' => '/'.ltrim($request->path(), '/'),
                'route_name' => $request->route()?->getName(),
                'visitor_id' => $visitorId,
                'user_email' => $email,
                'visits' => 1,
                'first_visited_at' => $now,
                'last_visited_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]],
            ['visit_date', 'path', 'visitor_id'],
            $update
        );
    }
}
