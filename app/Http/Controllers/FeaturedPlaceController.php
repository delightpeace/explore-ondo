<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Place;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FeaturedPlaceController extends Controller
{
    public function index(): View
    {
        return view('admin.featured-places', [
            'places' => Place::with('images')->orderBy('category')->orderBy('name')->get(),
            'categories' => Category::pluck('name', 'slug'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'place_ids' => ['nullable', 'array', 'max:6'],
            'place_ids.*' => ['required', 'integer', 'distinct', 'exists:places,id'],
        ]);

        $selectedIds = $validated['place_ids'] ?? [];

        DB::transaction(function () use ($selectedIds): void {
            Place::query()->update(['is_featured' => false, 'featured_order' => 0]);

            foreach ($selectedIds as $index => $placeId) {
                Place::whereKey($placeId)->update([
                    'is_featured' => true,
                    'featured_order' => $index + 1,
                ]);
            }
        });

        return to_route('admin.featured-places')->with('status', 'Popular places updated.');
    }
}
