<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\FeaturedProfile;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExploreController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->pluck('name', 'slug')->all();
        $category = $request->query('category');
        $search = trim((string) $request->query('q', ''));
        $places = Place::query()
            ->with('images')
            ->when(is_string($category) && array_key_exists($category, $categories), function ($query) use ($category): void {
                $query->where('category', $category);
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($placeQuery) use ($search): void {
                    $placeQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString();

        $places->getCollection()->each(fn (Place $place) => $this->addFallbackImage($place));

        return view('explore.index', [
            'places' => $places,
            'categories' => $categories,
            'selectedCategory' => is_string($category) && array_key_exists($category, $categories) ? $category : null,
            'search' => $search,
        ]);
    }

    public function show(Place $place): View
    {
        $place->load('images');
        $this->addFallbackImage($place);

        return view('explore.show', [
            'place' => $place,
            'categoryName' => Category::where('slug', $place->category)->value('name'),
        ]);
    }

    public function aboutOndo(): View
    {
        return view('explore.about-ondo');
    }

    public function peopleAndBusinesses(): View
    {
        $businesses = Place::query()
            ->with('images')
            ->whereIn('category', ['food', 'stays', 'markets', 'services', 'health'])
            ->orderBy('name')
            ->limit(4)
            ->get();
        $businesses->each(fn (Place $place) => $this->addFallbackImage($place));
        $people = FeaturedProfile::where('type', 'person')->orderBy('sort_order')->orderBy('name')->get();
        $featuredBusinesses = FeaturedProfile::where('type', 'business')->orderBy('sort_order')->orderBy('name')->get();

        $people->each(function (FeaturedProfile $profile): void {
            $profile->image_url = $profile->image_url ?: config('explore_images.profiles.'.$profile->name);
        });
        $featuredBusinesses->each(function (FeaturedProfile $profile): void {
            $profile->image_url = $profile->image_url ?: config('explore_images.profiles.'.$profile->name);
        });

        return view('explore.people-businesses', [
            'businesses' => $businesses,
            'people' => $people,
            'featuredBusinesses' => $featuredBusinesses,
        ]);
    }

    private function addFallbackImage(Place $place): void
    {
        $image = config('explore_images.places.'.strtolower(trim($place->name)));
        $place->setAttribute('fallback_image_url', $image['url'] ?? null);
        $place->setAttribute('fallback_image_label', $image['label'] ?? $place->name);
    }
}
