<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $foods = Food::with('category')->orderBy('name_uz')->paginate(10);
        return view('admin.foods.index', compact('foods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.foods.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_uz' => 'required|string|max:255',
            'name_ru' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'required|exists:categories,id',
            'sizes.*.size' => 'required|string',
            'sizes.*.price' => 'required|numeric|min:0'
        ]);

        // Process sizes and prices
        $sizesPrices = [];
        if ($request->has('sizes')) {
            foreach ($request->sizes as $size) {
                if (!empty($size['size']) && isset($size['price'])) {
                    $sizesPrices[] = [
                        'size' => $size['size'],
                        'price' => $size['price']
                    ];
                }
            }
        }
        $validated['sizes_prices'] = $sizesPrices;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('foods', 'public');
            $validated['image'] = $path;
        }

        Food::create($validated);

        return redirect()->route('admin.foods.index')
            ->with('success', 'Food created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Food $food)
    {
        return view('admin.foods.show', compact('food'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Food $food)
    {
        $categories = Category::all();
        return view('admin.foods.edit', compact('food', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Food $food)
    {
        $validated = $request->validate([
            'name_uz' => 'required|string|max:255',
            'name_ru' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'required|exists:categories,id',
            'sizes.*.size' => 'required|string',
            'sizes.*.price' => 'required|numeric|min:0'
        ]);

        // Process sizes and prices
        $sizesPrices = [];
        if ($request->has('sizes')) {
            foreach ($request->sizes as $size) {
                if (!empty($size['size']) && isset($size['price'])) {
                    $sizesPrices[] = [
                        'size' => $size['size'],
                        'price' => $size['price']
                    ];
                }
            }
        }
        $validated['sizes_prices'] = $sizesPrices;

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($food->image) {
                Storage::disk('public')->delete($food->image);
            }
            $path = $request->file('image')->store('foods', 'public');
            $validated['image'] = $path;
        }

        $food->update($validated);

        return redirect()->route('admin.foods.index')
            ->with('success', 'Food updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Food $food)
    {
        // Delete the image if it exists
        if ($food->image) {
            Storage::disk('public')->delete($food->image);
        }
        
        $food->delete();

        return redirect()->route('admin.foods.index')
            ->with('success', 'Food deleted successfully.');
    }
}
