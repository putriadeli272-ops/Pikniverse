<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Package;

class ArScannerController extends Controller
{
    /**
     * Show the AR Spot Finder & Picnic Simulator camera view.
     */
    public function index()
    {
        // Items available to place in AR scene
        $arItems = Item::where('is_active', true)
            ->whereIn('slug', [
                'tikar-karpet',
                'tenda',
                'meja-lipat-kayu',
                'meja-lipat',
                'kursi-lipat',
                'keranjang-jumbo',
                'keranjang-mini',
                'rak-3-susun',
                'cermin-vintage',
                'standing-balon',
                'vas-dan-bunga',
                'payung-bening'
            ])
            ->get();

        // If specific items not found, fallback to any active items
        if ($arItems->isEmpty()) {
            $arItems = Item::where('is_active', true)->take(8)->get();
        }

        // Packages for spot recommendation
        $packages = Package::where('is_active', true)->with('items')->get();

        // Contact info
        $whatsappNumber = '6282196759292';

        return view('ar.scanner', compact('arItems', 'packages', 'whatsappNumber'));
    }
}

