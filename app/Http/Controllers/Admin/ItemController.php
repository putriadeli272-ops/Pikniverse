<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Item;
use App\Models\Category;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category');

        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        if ($request->has('condition') && $request->condition != '') {
            $query->where('condition', $request->condition);
        }

        $items = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('admin.items.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'dimension' => 'nullable|string|max:100',
            'material' => 'nullable|string|max:100',
            'rent_price_per_day' => 'required|numeric|min:0',
            'deposit_price' => 'required|numeric|min:0',
            'total_stock' => 'required|integer|min:0',
            'condition' => 'required|in:good,maintenance,damaged',
            'image' => 'nullable|image|max:3072',
            'image_url_text' => 'nullable|url',
        ]);

        $imageUrl = $validated['image_url_text'] ?? null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'item_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/items'), $filename);
            $imageUrl = asset('uploads/items/' . $filename);
        }

        if (!$imageUrl) {
            $imageUrl = 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=800&q=80';
        }

        Item::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(4),
            'description' => $validated['description'],
            'dimension' => $validated['dimension'],
            'material' => $validated['material'],
            'rent_price_per_day' => $validated['rent_price_per_day'],
            'deposit_price' => $validated['deposit_price'],
            'total_stock' => $validated['total_stock'],
            'condition' => $validated['condition'],
            'image_url' => $imageUrl,
            'is_active' => true,
        ]);

        return redirect()->route('admin.items.index')->with('success', 'Perlengkapan baru berhasil ditambahkan.');
    }

    public function edit(Item $item)
    {
        $categories = Category::all();
        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'dimension' => 'nullable|string|max:100',
            'material' => 'nullable|string|max:100',
            'rent_price_per_day' => 'required|numeric|min:0',
            'deposit_price' => 'required|numeric|min:0',
            'total_stock' => 'required|integer|min:0',
            'condition' => 'required|in:good,maintenance,damaged',
            'image' => 'nullable|image|max:3072',
            'image_url_text' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $imageUrl = $item->image_url;

        if ($request->filled('image_url_text')) {
            $imageUrl = $request->image_url_text;
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'item_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/items'), $filename);
            $imageUrl = asset('uploads/items/' . $filename);
        }

        $item->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'dimension' => $validated['dimension'],
            'material' => $validated['material'],
            'rent_price_per_day' => $validated['rent_price_per_day'],
            'deposit_price' => $validated['deposit_price'],
            'total_stock' => $validated['total_stock'],
            'condition' => $validated['condition'],
            'image_url' => $imageUrl,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.items.index')->with('success', 'Data perlengkapan berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('admin.items.index')->with('success', 'Perlengkapan berhasil dihapus.');
    }
}

