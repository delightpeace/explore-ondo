<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Place;
use App\Models\FeaturedProfile;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $startDate = now()->startOfDay()->subDays(6);
        $dailyVisits = DB::table('site_visits')
            ->selectRaw('DATE(created_at) as visit_date, COUNT(DISTINCT visitor_key) as visitors')
            ->where('created_at', '>=', $startDate)
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy('visit_date');

        $visitorTrend = collect(range(6, 0))->map(function (int $daysAgo) use ($dailyVisits): array {
            $date = now()->startOfDay()->subDays($daysAgo);
            $day = $dailyVisits->get($date->toDateString());

            return [
                'label' => $date->format('D'),
                'date' => $date->format('M j'),
                'visitors' => (int) ($day->visitors ?? 0),
            ];
        });
        $maxDailyVisitors = max(1, (int) $visitorTrend->max('visitors'));
        $visitorTrend = $visitorTrend->map(function (array $day) use ($maxDailyVisitors): array {
            $day['height'] = $day['visitors'] > 0 ? max(8, (int) round($day['visitors'] / $maxDailyVisitors * 100)) : 0;

            return $day;
        });

        $recentPlaces = Place::latest()->limit(4)->get(['id', 'name', 'created_at'])
            ->map(fn (Place $place): array => [
                'title' => 'New place added',
                'detail' => $place->name,
                'time' => $place->created_at,
                'url' => route('places.edit', $place),
            ]);
        $recentSignups = DB::table('newsletter_subscribers')->orderByDesc('subscribed_at')->limit(4)->get()
            ->map(fn (object $subscriber): array => [
                'title' => 'New newsletter signup',
                'detail' => $subscriber->email,
                'time' => Carbon::parse($subscriber->subscribed_at),
                'url' => route('newsletter.subscribers'),
            ]);
        $recentActivities = $recentPlaces->concat($recentSignups)
            ->sortByDesc(fn (array $activity): int => $activity['time']->timestamp)
            ->take(6)
            ->values();

        return view('admin.dashboard', [
            'placeCount' => Place::count(),
            'categoryCount' => Category::count(),
            'profileCount' => FeaturedProfile::count(),
            'subscriberCount' => DB::table('newsletter_subscribers')->count(),
            'visitorCount' => DB::table('site_visits')->distinct()->count('visitor_key'),
            'messageCount' => Schema::hasTable('assistance_messages') ? DB::table('assistance_messages')->count() : null,
            'adminCount' => User::whereIn('email', config('app.admin_emails', []))->count(),
            'featuredPlaceCount' => Place::where('is_featured', true)->count(),
            'placesWithPhotosCount' => Place::whereHas('images')->count(),
            'placesWithoutPhotosCount' => Place::whereDoesntHave('images')->count(),
            'uncategorizedPlacesCount' => Place::whereNull('category')->orWhere('category', '')->count(),
            'visitorTrend' => $visitorTrend,
            'popularPlaces' => DB::table('site_visits')
                ->join('places', 'places.id', '=', 'site_visits.place_id')
                ->select('places.id', 'places.name', DB::raw('COUNT(*) as views'))
                ->groupBy('places.id', 'places.name')
                ->orderByDesc('views')
                ->limit(5)
                ->get(),
            'recentActivities' => $recentActivities,
        ]);
    }
}
