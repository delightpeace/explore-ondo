<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $places = Place::with('images')
            ->where('is_featured', true)
            ->orderBy('featured_order')
            ->orderBy('name')
            ->get();
        $categories = Category::withCount('places')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $categories->each(function (Category $category): void {
            $category->image_url = $category->image_url ?: config('explore_images.categories.'.$category->slug);
        });

        return view('home', [
            'places' => $places,
            'categories' => $categories,
        ]);
    }
}
