<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Place;
use App\Models\FeaturedProfile;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'placeCount' => Place::count(),
            'categoryCount' => Category::count(),
            'profileCount' => FeaturedProfile::count(),
            'subscriberCount' => DB::table('newsletter_subscribers')->count(),
            'placesWithPhotosCount' => Place::whereHas('images')->count(),
            'placesWithoutPhotosCount' => Place::whereDoesntHave('images')->count(),
            'uncategorizedPlacesCount' => Place::whereNull('category')->orWhere('category', '')->count(),
            'recentPlaces' => Place::with('images')->latest()->take(5)->get(),
            'recentSubscribers' => DB::table('newsletter_subscribers')
                ->orderByDesc('subscribed_at')
                ->limit(5)
                ->get(),
        ]);
    }
}
