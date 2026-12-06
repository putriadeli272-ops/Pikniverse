<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Package;
use App\Models\Item;
use App\Models\PackageItem;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('items')->latest()->paginate(10);
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        $items = Item::where('is_active', true)->get();
        return view('admin.packages.create', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'required|string',
            'price_per_day' => 'required|numeric|min:0',
            'deposit_price' => 'required|numeric|min:0',
            'capacity' => 'nullable|string|max:100',
            'image_url_text' => 'nullable|url',
            'items' => 'required|array|min:1',
            'quantities' => 'required|array',
        ]);

        $imageUrl = $validated['image_url_text'] ?? 'https://images.unsplash.com/photo-1596704017254-9b121068fb31?auto=format&fit=crop&w=800&q=80';

        $package = Package::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(4),
            'tagline' => $validated['tagline'],
            'description' => $validated['description'],
            'price_per_day' => $validated['price_per_day'],
            'deposit_price' => $validated['deposit_price'],
            'capacity' => $validated['capacity'],
            'image_url' => $imageUrl,
            'is_active' => true,
        ]);

        foreach ($request->items as $itemId) {
            $qty = $request->quantities[$itemId] ?? 1;
            PackageItem::create([
                'package_id' => $package->id,
                'item_id' => $itemId,
                'quantity' => max(1, (int)$qty),
            ]);
        }

        return redirect()->route('admin.packages.index')->with('success', 'Paket bundling baru berhasil dibuat.');
    }

    public function edit(Package $package)
    {
        $items = Item::where('is_active', true)->get();
        $selectedItems = $package->items->pluck('pivot.quantity', 'id')->toArray();

        return view('admin.packages.edit', compact('package', 'items', 'selectedItems'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'required|string',
            'price_per_day' => 'required|numeric|min:0',
            'deposit_price' => 'required|numeric|min:0',
            'capacity' => 'nullable|string|max:100',
            'image_url_text' => 'nullable|url',
            'items' => 'required|array|min:1',
            'quantities' => 'required|array',
        ]);

        $imageUrl = $request->filled('image_url_text') ? $request->image_url_text : $package->image_url;

        $package->update([
            'name' => $validated['name'],
            'tagline' => $validated['tagline'],
            'description' => $validated['description'],
            'price_per_day' => $validated['price_per_day'],
            'deposit_price' => $validated['deposit_price'],
            'capacity' => $validated['capacity'],
            'image_url' => $imageUrl,
            'is_active' => $request->has('is_active'),
        ]);

        PackageItem::where('package_id', $package->id)->delete();
        foreach ($request->items as $itemId) {
            $qty = $request->quantities[$itemId] ?? 1;
            PackageItem::create([
                'package_id' => $package->id,
                'item_id' => $itemId,
                'quantity' => max(1, (int)$qty),
            ]);
        }

        return redirect()->route('admin.packages.index')->with('success', 'Paket bundling berhasil diperbarui.');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('admin.packages.index')->with('success', 'Paket bundling berhasil dihapus.');
    }
}

