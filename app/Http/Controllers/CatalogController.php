<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Item;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $selectedCategory = $request->query('category');
        $search = $request->query('q');
        $sort = $request->query('sort', 'latest');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = Item::where('is_active', true)->with('category');

        if ($selectedCategory) {
            $query->whereHas('category', function ($q) use ($selectedCategory) {
                $q->where('slug', $selectedCategory);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('material', 'like', "%{$search}%");
            });
        }

        if ($sort === 'price_asc') {
            $query->orderBy('rent_price_per_day', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('rent_price_per_day', 'desc');
        } else {
            $query->latest();
        }

        $items = $query->paginate(12)->withQueryString();

        // Calculate available stock for dates if specified
        if ($startDate && $endDate) {
            foreach ($items as $item) {
                $item->computed_available_stock = $item->getAvailableStockForDates($startDate, $endDate);
            }
        }

        return view('catalog.index', compact('items', 'categories', 'selectedCategory', 'search', 'sort', 'startDate', 'endDate'));
    }

    public function show($slug)
    {
        $item = Item::where('slug', $slug)->with('category')->firstOrFail();
        $relatedItems = Item::where('category_id', $item->category_id)
            ->where('id', '!=', $item->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('catalog.detail', compact('item', 'relatedItems'));
    }
}

