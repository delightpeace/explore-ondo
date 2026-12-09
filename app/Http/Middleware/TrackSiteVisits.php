<?php

namespace App\Http\Middleware;

use App\Models\Place;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackSiteVisits
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200 || $request->expectsJson()) {
            return $response;
        }

        $adminEmails = config('app.admin_emails', []);
        if (in_array($request->user()?->email, $adminEmails, true)) {
            return $response;
        }

        $userAgent = (string) $request->userAgent();
        if (preg_match('/bot|crawler|spider|slurp|preview/i', $userAgent)) {
            return $response;
        }

        $routePlace = $request->route('place');
        $placeId = $routePlace instanceof Place ? $routePlace->getKey() : null;

        DB::table('site_visits')->insert([
            'visitor_key' => hash_hmac('sha256', $request->session()->getId(), (string) config('app.key')),
            'path' => '/'.$request->path(),
            'place_id' => $placeId,
            'created_at' => now(),
        ]);

        return $response;
    }
}
