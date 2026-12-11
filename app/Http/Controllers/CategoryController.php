<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Place;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories', [
            'categories' => Category::withCount('places')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedCategory($request);

        if ($request->hasFile('category_image')) {
            $data['image_path'] = $request->file('category_image')->store('categories', 'public');
            $data['image_url'] = null;
        }

        Category::create($data);

        return to_route('admin.categories')->with('status', 'Category added.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validatedCategory($request, $category);
        $oldSlug = $category->slug;
        $oldImagePath = $category->image_path;

        if ($request->hasFile('category_image')) {
            $data['image_path'] = $request->file('category_image')->store('categories', 'public');
            $data['image_url'] = null;
        } elseif (filled($data['image_url'] ?? null)) {
            $data['image_path'] = null;
        } elseif ($oldImagePath) {
            unset($data['image_url']);
        }

        $category->update($data);

        if ($oldImagePath && $oldImagePath !== $category->image_path) {
            Storage::disk('public')->delete($oldImagePath);
        }

        if ($oldSlug !== $category->slug) {
            Place::where('category', $oldSlug)->update(['category' => $category->slug]);
        }

        return to_route('admin.categories')->with('status', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->places()->exists()) {
            return to_route('admin.categories')->with('status', 'This category is assigned to places. Reassign or delete those places before removing it.');
        }

        if ($category->image_path) {
            Storage::disk('public')->delete($category->image_path);
        }

        $category->delete();

        return to_route('admin.categories')->with('status', 'Category removed.');
    }

    private function validatedCategory(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('categories', 'slug')->ignore($category?->id),
            ],
            'description' => 'nullable|string|max:255',
            'image_url' => 'nullable|url|max:2048',
            'category_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'required|integer|min:0|max:65535',
        ]);

        unset($data['category_image']);

        return $data;
    }
}
