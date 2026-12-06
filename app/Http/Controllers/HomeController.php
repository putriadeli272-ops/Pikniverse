<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Item;
use App\Models\Package;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('items')->get();
        $packages = Package::where('is_active', true)->with('items')->take(6)->get();
        $featuredItems = Item::where('is_active', true)->with('category')->take(12)->get();

        $pricelists = [
            [
                'title' => 'Price List Paket A - D',
                'badge' => '28K - 75K',
                'image' => '/images/pricelists/pricelist_paket_a_b_c_d.jpg',
                'desc' => 'Paket komplit tikar, rak susun, keranjang rotan, meja lipat & tripod',
            ],
            [
                'title' => 'Birthday Piknik (A, B, C)',
                'badge' => '70K - 98K',
                'image' => '/images/pricelists/pricelist_birthday.jpg',
                'desc' => 'Set dekorasi ulang tahun lengkap dengan balon angka, standing & banner',
            ],
            [
                'title' => 'Paket Picnic Kursi & Meja',
                'badge' => '20K - 55K',
                'image' => '/images/pricelists/pricelist_paket_kursi_meja.jpg',
                'desc' => 'Set kursi lipat Speeds & meja camping (Sendiri, Berdua, Bertiga, Berempat)',
            ],
            [
                'title' => 'Price List Satuan (Hal 1)',
                'badge' => '2K - 15K',
                'image' => '/images/pricelists/pricelist_satuan_1.jpg',
                'desc' => 'Meja lipat, kursi, tripod, tikar, rak 3 susun, cermin vintage, keranjang',
            ],
            [
                'title' => 'Price List Satuan (Hal 2)',
                'badge' => '2K - 15K',
                'image' => '/images/pricelists/pricelist_satuan_2.jpg',
                'desc' => 'Bunga matahari, vas, tenda teepee, topi pantai, balon, letter board',
            ],
        ];

        return view('home', compact('categories', 'packages', 'featuredItems', 'pricelists'));
    }
}
