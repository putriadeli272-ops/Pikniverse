<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Payment;
use App\Models\ReturnInspection;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Akun Pengguna
        $admin = User::create([
            'name' => 'Admin Pikniverse',
            'email' => 'admin@pikniverse.com',
            'phone' => '082196759292',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'address' => 'Workshop Pikniverse, Maros, Sulawesi Selatan',
        ]);

        $owner = User::create([
            'name' => 'Owner Pikniverse',
            'email' => 'owner@pikniverse.com',
            'phone' => '082196759292',
            'password' => Hash::make('owner123'),
            'role' => 'owner',
            'address' => 'Pikniverse HQ',
        ]);

        $customer1 = User::create([
            'name' => 'Dian Saraswati',
            'email' => 'dian@gmail.com',
            'phone' => '085712345678',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'points' => 22,
            'address' => 'Jl. Kaliurang KM 5, Sleman',
        ]);

        $customer2 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'phone' => '087812345678',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'points' => 64,
            'address' => 'Jl. Gejayan No. 44, Yogyakarta',
        ]);

        // 2. Kategori Perlengkapan
        $catMejaKursi = Category::create([
            'name' => 'Meja & Kursi Lipat',
            'slug' => 'meja-kursi-lipat',
            'description' => 'Meja camping hitam, kursi lipat speeds, meja lipat kayu lesehan.',
            'icon' => 'fa-chair',
        ]);

        $catTikar = Category::create([
            'name' => 'Tikar & Karpet',
            'slug' => 'tikar-karpet',
            'description' => 'Tikar/karpet lipat motif tartan estetis tahan air.',
            'icon' => 'fa-rug',
        ]);

        $catKeranjang = Category::create([
            'name' => 'Keranjang Piknik',
            'slug' => 'keranjang-piknik',
            'description' => 'Keranjang mini bunga, keranjang jumbo bertutup, keranjang buah & snack.',
            'icon' => 'fa-basket-shopping',
        ]);

        $catAlatMakan = Category::create([
            'name' => 'Alat Makan & Sajian',
            'slug' => 'alat-makan-sajian',
            'description' => 'Piring putih, piring kayu, gelas wine, tatakan bulat & kotak, rak susun kue.',
            'icon' => 'fa-utensils',
        ]);

        $catDekorasi = Category::create([
            'name' => 'Dekorasi & Properti Foto',
            'slug' => 'dekorasi-properti',
            'description' => 'Cermin vintage, bunga, vas bunga, taplak putih renda, topi pantai, bando.',
            'icon' => 'fa-camera-retro',
        ]);

        $catPesta = Category::create([
            'name' => 'Pesta & Ulang Tahun',
            'slug' => 'pesta-ulang-tahun',
            'description' => 'Letter board, standing balon, balon angka 80cm, balon warna, banner birthday.',
            'icon' => 'fa-cake-candles',
        ]);

        $catTenda = Category::create([
            'name' => 'Tenda & Payung',
            'slug' => 'tenda-payung',
            'description' => 'Tenda teepee estetis dan payung transparan pelindung cuaca.',
            'icon' => 'fa-campground',
        ]);

        // 3. Data Perlengkapan Satuan (Sesuai Price List Asli)
        $items = [
            // Sheet 1
            [
                'cat' => $catMejaKursi->id,
                'name' => 'Meja Lipat',
                'slug' => 'meja-lipat',
                'price' => 13000,
                'deposit' => 15000,
                'stock' => 10,
                'dimension' => '60 x 40 x 40 cm',
                'material' => 'Aluminium & Rangka Baja Ringan Hitam',
                'desc' => 'Meja lipat camping warna hitam, ringan, praktis dan kokoh.',
                'img' => '/images/products/meja-lipat.jpg',
            ],
            [
                'cat' => $catMejaKursi->id,
                'name' => 'Kursi Lipat',
                'slug' => 'kursi-lipat',
                'price' => 8000,
                'deposit' => 10000,
                'stock' => 20,
                'dimension' => 'Standar Speeds',
                'material' => 'Kain Oxford & Rangka Besi Kuat',
                'desc' => 'Kursi lipat outdoor merk Speeds warna hitam dengan sandaran nyaman.',
                'img' => '/images/products/kursi-lipat.jpg',
            ],
            [
                'cat' => $catDekorasi->id,
                'name' => 'Tripod Bluetooth',
                'slug' => 'tripod-bluetooth',
                'price' => 15000,
                'deposit' => 15000,
                'stock' => 8,
                'dimension' => 'Tinggi s/d 130 cm',
                'material' => 'Aluminium & Remote Bluetooth',
                'desc' => 'Tripod foto smartphone fleksibel dilengkapi tombol shutter bluetooth.',
                'img' => '/images/products/tripod-bluetooth.jpg',
            ],
            [
                'cat' => $catMejaKursi->id,
                'name' => 'Meja Lipat Kayu',
                'slug' => 'meja-lipat-kayu',
                'price' => 10000,
                'deposit' => 15000,
                'stock' => 12,
                'dimension' => '50 x 35 x 25 cm',
                'material' => 'Kayu Jati Belanda Natural',
                'desc' => 'Meja lesehan lipat dari kayu natural, sangat estetis untuk tema piknik.',
                'img' => '/images/products/meja-lipat-kayu.jpg',
            ],
            [
                'cat' => $catTikar->id,
                'name' => 'Tikar/Karpet',
                'slug' => 'tikar-karpet',
                'price' => 13000,
                'deposit' => 15000,
                'stock' => 15,
                'dimension' => '150 x 200 cm',
                'material' => 'Kain Fleece & Lapisan Bawah Anti-Air',
                'desc' => 'Tikar piknik lipat motif tartan kotak cokelat, anti-lembab rumput.',
                'img' => '/images/products/tikar-karpet.jpg',
            ],
            [
                'cat' => $catAlatMakan->id,
                'name' => 'Rak 3 Susun',
                'slug' => 'rak-3-susun',
                'price' => 5000,
                'deposit' => 10000,
                'stock' => 10,
                'dimension' => 'Tinggi 35 cm',
                'material' => 'Piring Keramik/Akrilik & Tiang Gold',
                'desc' => 'Tingkat saji kue/dessert 3 susun mewah ala afternoon tea.',
                'img' => '/images/products/rak-3-susun.jpg',
            ],
            [
                'cat' => $catDekorasi->id,
                'name' => 'Cermin Vintage',
                'slug' => 'cermin-vintage',
                'price' => 5000,
                'deposit' => 10000,
                'stock' => 10,
                'dimension' => 'Diameter 20 cm',
                'material' => 'Frame Ukir Putih Vintage Bentuk Hati',
                'desc' => 'Cermin duduk estetis bentuk hati warna putih gading.',
                'img' => '/images/products/cermin-vintage.jpg',
            ],
            [
                'cat' => $catKeranjang->id,
                'name' => 'Keranjang Mini',
                'slug' => 'keranjang-mini',
                'price' => 8000,
                'deposit' => 10000,
                'stock' => 12,
                'dimension' => '25 x 18 x 15 cm',
                'material' => 'Anyaman Rotan Putih dengan Gagang',
                'desc' => 'Keranjang rotan putih estetik dengan tutup ganda dan aksen bunga.',
                'img' => '/images/products/keranjang-mini.jpg',
            ],
            [
                'cat' => $catAlatMakan->id,
                'name' => 'Tatakan Kotak',
                'slug' => 'tatakan-kotak',
                'price' => 4000,
                'deposit' => 5000,
                'stock' => 15,
                'dimension' => '25 x 15 cm',
                'material' => 'Kayu Jati Alami',
                'desc' => 'Baki nampan saji kayu persegi panjang alami.',
                'img' => '/images/products/tatakan-kotak.jpg',
            ],
            [
                'cat' => $catAlatMakan->id,
                'name' => 'Piring Putih',
                'slug' => 'piring-putih',
                'price' => 4000,
                'deposit' => 5000,
                'stock' => 20,
                'dimension' => 'Diameter 20 cm',
                'material' => 'Keramik Putih Polos',
                'desc' => 'Piring makan putih bersih estetik untuk properti foto dan camilan.',
                'img' => '/images/products/piring-putih.jpg',
            ],
            [
                'cat' => $catAlatMakan->id,
                'name' => 'Tatakan Bulat',
                'slug' => 'tatakan-bulat',
                'price' => 2000,
                'deposit' => 3000,
                'stock' => 20,
                'dimension' => 'Diameter 10 cm',
                'material' => 'Kayu Alami',
                'desc' => 'Coaster alas gelas kayu bundar alami.',
                'img' => '/images/products/tatakan-bulat.jpg',
            ],
            [
                'cat' => $catKeranjang->id,
                'name' => 'Keranjang Jumbo',
                'slug' => 'keranjang-jumbo',
                'price' => 10000,
                'deposit' => 15000,
                'stock' => 8,
                'dimension' => '38 x 26 x 22 cm',
                'material' => 'Anyaman Rotan Cokelat Natural',
                'desc' => 'Keranjang piknik ukuran jumbo bertutup lengkap dengan hiasan bunga.',
                'img' => '/images/products/keranjang-jumbo.jpg',
            ],
            [
                'cat' => $catAlatMakan->id,
                'name' => 'Gelas Wine',
                'slug' => 'gelas-wine',
                'price' => 3000,
                'deposit' => 5000,
                'stock' => 16,
                'dimension' => 'Tinggi 18 cm',
                'material' => 'Kaca Bening Beralas Tinggi',
                'desc' => 'Gelas piala wine bening untuk dekorasi romantis atau photoshoot.',
                'img' => '/images/products/gelas-wine.jpg',
            ],
            [
                'cat' => $catKeranjang->id,
                'name' => 'Keranjang Buah',
                'slug' => 'keranjang-buah',
                'price' => 5000,
                'deposit' => 8000,
                'stock' => 10,
                'dimension' => 'Oval 28 x 20 cm',
                'material' => 'Anyaman Rotan Putih Terbuka',
                'desc' => 'Wadah saji buah-buahan segar anyaman rotan putih.',
                'img' => '/images/products/keranjang-buah.jpg',
            ],
            [
                'cat' => $catKeranjang->id,
                'name' => 'Keranjang Snack',
                'slug' => 'keranjang-snack',
                'price' => 5000,
                'deposit' => 8000,
                'stock' => 12,
                'dimension' => 'Oval 24 x 16 cm',
                'material' => 'Anyaman Rotan Cokelat Terbuka',
                'desc' => 'Keranjang tempat snack dan roti piknik.',
                'img' => '/images/products/keranjang-snack.jpg',
            ],
            [
                'cat' => $catAlatMakan->id,
                'name' => 'Placemat',
                'slug' => 'placemat',
                'price' => 4000,
                'deposit' => 5000,
                'stock' => 15,
                'dimension' => 'Diameter 30 cm',
                'material' => 'Anyaman Enceng Gondok / Seagrass',
                'desc' => 'Tatakan piring bundar anyaman etnik natural.',
                'img' => '/images/products/placemat.jpg',
            ],

            // Sheet 2
            [
                'cat' => $catDekorasi->id,
                'name' => 'Bunga',
                'slug' => 'bunga',
                'price' => 3000,
                'deposit' => 5000,
                'stock' => 20,
                'dimension' => 'Buket Bunga Matahari',
                'material' => 'Bunga Tiruan Artificial Premium',
                'desc' => 'Set tangkai bunga matahari kuning cerah untuk foto estetik.',
                'img' => '/images/products/bunga.jpg',
            ],
            [
                'cat' => $catDekorasi->id,
                'name' => 'Vas dan Bunga',
                'slug' => 'vas-dan-bunga',
                'price' => 5000,
                'deposit' => 8000,
                'stock' => 15,
                'dimension' => 'Tinggi 25 cm',
                'material' => 'Vas Bening & Rangkaian Bunga',
                'desc' => 'Vas bunga kaca bening lengkap dengan rangkaian bunga artificial warna-warni.',
                'img' => '/images/products/vas-dan-bunga.jpg',
            ],
            [
                'cat' => $catDekorasi->id,
                'name' => 'Taplak Meja Putih',
                'slug' => 'taplak-meja-putih',
                'price' => 7000,
                'deposit' => 10000,
                'stock' => 10,
                'dimension' => '100 x 100 cm',
                'material' => 'Kain Renda Brokat Putih',
                'desc' => 'Taplak meja renda putih transparan bermotif bunga vintage.',
                'img' => '/images/products/taplak-meja-putih.jpg',
            ],
            [
                'cat' => $catAlatMakan->id,
                'name' => 'Tatakan Ovale',
                'slug' => 'tatakan-ovale',
                'price' => 3000,
                'deposit' => 5000,
                'stock' => 12,
                'dimension' => '22 x 10 cm',
                'material' => 'Kayu Alami Halus',
                'desc' => 'Piring saji kayu bentuk lonjong / oval.',
                'img' => '/images/products/tatakan-ovale.jpg',
            ],
            [
                'cat' => $catTenda->id,
                'name' => 'Payung Bening',
                'slug' => 'payung-bening',
                'price' => 8000,
                'deposit' => 10000,
                'stock' => 8,
                'dimension' => 'Diameter 85 cm',
                'material' => 'Plastik PVC Transparan',
                'desc' => 'Payung transparan ala Jepang untuk properti foto hujan atau senja.',
                'img' => '/images/products/payung-bening.jpg',
            ],
            [
                'cat' => $catAlatMakan->id,
                'name' => 'Piring Kayu',
                'slug' => 'piring-kayu',
                'price' => 4000,
                'deposit' => 5000,
                'stock' => 15,
                'dimension' => 'Diameter 20 cm',
                'material' => 'Kayu Jati Food Grade',
                'desc' => 'Piring ceper kayu natural dengan corak serat kayu alami.',
                'img' => '/images/products/piring-kayu.jpg',
            ],
            [
                'cat' => $catDekorasi->id,
                'name' => 'Topi Pantai',
                'slug' => 'topi-pantai',
                'price' => 7000,
                'deposit' => 10000,
                'stock' => 6,
                'dimension' => 'Lebar Daun Topi 12 cm',
                'material' => 'Anyaman Jerami Halus & Pita Renda',
                'desc' => 'Topi pantai lebar warna krem dengan pita renda manis.',
                'img' => '/images/products/topi-pantai.jpg',
            ],
            [
                'cat' => $catDekorasi->id,
                'name' => 'Bando',
                'slug' => 'bando',
                'price' => 7000,
                'deposit' => 10000,
                'stock' => 8,
                'dimension' => 'Free Size',
                'material' => 'Kain Renda Putih Bordir',
                'desc' => 'Bando kain renda bandana ala cottagecore.',
                'img' => '/images/products/bando.jpg',
            ],
            [
                'cat' => $catPesta->id,
                'name' => 'Letter Board',
                'slug' => 'letter-board',
                'price' => 10000,
                'deposit' => 15000,
                'stock' => 6,
                'dimension' => '25 x 25 cm',
                'material' => 'Papan Flanel & Set Huruf Lengkap',
                'desc' => 'Papan surat kustom kata-kata untuk ucapan ulang tahun / anniversary.',
                'img' => '/images/products/letter-board.jpg',
            ],
            [
                'cat' => $catPesta->id,
                'name' => 'Standing + Balon',
                'slug' => 'standing-balon',
                'price' => 12000,
                'deposit' => 15000,
                'stock' => 6,
                'dimension' => 'Tinggi 70 cm',
                'material' => 'Tiang Bening Akrilik & Balon',
                'desc' => 'Tiang standing balon meja lengkap dengan balon warna pastel.',
                'img' => '/images/products/standing-balon.jpg',
            ],
            [
                'cat' => $catPesta->id,
                'name' => 'Balon Angka (80cm)',
                'slug' => 'balon-angka',
                'price' => 12000,
                'deposit' => 15000,
                'stock' => 10,
                'dimension' => 'Tinggi 80 cm',
                'material' => 'Foil Gold Mengkilap',
                'desc' => 'Balon foil angka ukuran besar warna emas elegan (0-9).',
                'img' => '/images/products/balon-angka.jpg',
            ],
            [
                'cat' => $catPesta->id,
                'name' => 'Balon',
                'slug' => 'balon',
                'price' => 2000,
                'deposit' => 2000,
                'stock' => 50,
                'dimension' => '12 Inch',
                'material' => 'Latex Berkualitas',
                'desc' => 'Balon tiup warna-warni untuk dekorasi piknik.',
                'img' => '/images/products/balon.jpg',
            ],
            [
                'cat' => $catTenda->id,
                'name' => 'Tenda',
                'slug' => 'tenda',
                'price' => 15000,
                'deposit' => 20000,
                'stock' => 6,
                'dimension' => '120 x 120 x 150 cm',
                'material' => 'Kanvas Katun & Rangka Kayu',
                'desc' => 'Tenda teepee estetis warna putih krem untuk dekorasi santai.',
                'img' => '/images/products/tenda.jpg',
            ],
            [
                'cat' => $catPesta->id,
                'name' => 'Banner',
                'slug' => 'banner',
                'price' => 4000,
                'deposit' => 5000,
                'stock' => 10,
                'dimension' => 'Panjang 1.5 meter',
                'material' => 'Karton Tebal Hitam Foil Gold',
                'desc' => 'Banner tulisan "Happy Birthday" gantung elegan.',
                'img' => '/images/products/banner.jpg',
            ],
        ];

        $createdItems = [];
        foreach ($items as $data) {
            $createdItems[$data['slug']] = Item::create([
                'category_id' => $data['cat'],
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['desc'],
                'dimension' => $data['dimension'],
                'material' => $data['material'],
                'rent_price_per_day' => $data['price'],
                'deposit_price' => round($data['price'] * 0.5),
                'total_stock' => $data['stock'],
                'condition' => 'good',
                'image_url' => $data['img'],
                'is_active' => true,
            ]);
        }

        // 4. Paket Bundling Sesuai Pricelist Asli

        // --- GROUP A: Price List Paket A, B, C, D ---
        $pkgA = Package::create([
            'name' => 'Paket A',
            'slug' => 'paket-a',
            'tagline' => 'Paket piknik simpel & manis: Tikar, vas bunga, keranjang snack, rak 3 susun',
            'description' => 'Paket ekonomis berisikan tikar/karpet piknik, vas dan bunga cantik, keranjang buah/snack, dan rak 3 susun kue.',
            'price_per_day' => 28000,
            'deposit_price' => 14000,
            'capacity' => '2 Orang',
            'image_url' => '/images/packages/paket-a.jpg',
            'is_active' => true,
        ]);
        PackageItem::create(['package_id' => $pkgA->id, 'item_id' => $createdItems['tikar-karpet']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgA->id, 'item_id' => $createdItems['vas-dan-bunga']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgA->id, 'item_id' => $createdItems['keranjang-buah']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgA->id, 'item_id' => $createdItems['rak-3-susun']->id, 'quantity' => 1]);

        $pkgB = Package::create([
            'name' => 'Paket B',
            'slug' => 'paket-b',
            'tagline' => 'Paket kencan elegan: Gelas wine, keranjang mini bunga, placemate & piring',
            'description' => 'Termasuk: Tikar, keranjang mini + bunga, vas dan bunga, keranjang buah/snack, piring putih, 2 gelas wine, placemate, dan 2 tatakan gelas bulat.',
            'price_per_day' => 45000,
            'deposit_price' => 22500,
            'capacity' => '2 Orang',
            'image_url' => '/images/packages/paket-b.jpg',
            'is_active' => true,
        ]);
        PackageItem::create(['package_id' => $pkgB->id, 'item_id' => $createdItems['tikar-karpet']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgB->id, 'item_id' => $createdItems['keranjang-mini']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgB->id, 'item_id' => $createdItems['vas-dan-bunga']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgB->id, 'item_id' => $createdItems['piring-putih']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgB->id, 'item_id' => $createdItems['gelas-wine']->id, 'quantity' => 2]);
        PackageItem::create(['package_id' => $pkgB->id, 'item_id' => $createdItems['placemat']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgB->id, 'item_id' => $createdItems['tatakan-bulat']->id, 'quantity' => 2]);

        $pkgC = Package::create([
            'name' => 'Paket C',
            'slug' => 'paket-c',
            'tagline' => 'Paket komplit dengan meja lipat kayu, cermin vintage & keranjang jumbo',
            'description' => 'Termasuk: Tikar, cermin vintage, 2 gelas wine, 2 tatakan gelas bulat, keranjang jumbo + bunga, vas dan bunga, keranjang snack, rak 3 susun, dan meja lipat.',
            'price_per_day' => 55000,
            'deposit_price' => 27500,
            'capacity' => '2 - 3 Orang',
            'image_url' => '/images/packages/paket-c.jpg',
            'is_active' => true,
        ]);
        PackageItem::create(['package_id' => $pkgC->id, 'item_id' => $createdItems['tikar-karpet']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgC->id, 'item_id' => $createdItems['cermin-vintage']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgC->id, 'item_id' => $createdItems['gelas-wine']->id, 'quantity' => 2]);
        PackageItem::create(['package_id' => $pkgC->id, 'item_id' => $createdItems['tatakan-bulat']->id, 'quantity' => 2]);
        PackageItem::create(['package_id' => $pkgC->id, 'item_id' => $createdItems['keranjang-jumbo']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgC->id, 'item_id' => $createdItems['vas-dan-bunga']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgC->id, 'item_id' => $createdItems['keranjang-snack']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgC->id, 'item_id' => $createdItems['rak-3-susun']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgC->id, 'item_id' => $createdItems['meja-lipat-kayu']->id, 'quantity' => 1]);

        $pkgD = Package::create([
            'name' => 'Paket D',
            'slug' => 'paket-d',
            'tagline' => 'Paket photoshoot lengkap dengan tripod bluetooth & meja lipat',
            'description' => 'Termasuk: Tikar, cermin vintage, 2 gelas wine, 2 tatakan gelas bulat, keranjang jumbo + bunga, vas dan bunga, piring putih, rak 3 tingkat, placemate, keranjang snack, meja lipat, dan tripod.',
            'price_per_day' => 75000,
            'deposit_price' => 37500,
            'capacity' => '2 - 4 Orang',
            'image_url' => '/images/packages/paket-d.jpg',
            'is_active' => true,
        ]);
        PackageItem::create(['package_id' => $pkgD->id, 'item_id' => $createdItems['tikar-karpet']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgD->id, 'item_id' => $createdItems['cermin-vintage']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgD->id, 'item_id' => $createdItems['gelas-wine']->id, 'quantity' => 2]);
        PackageItem::create(['package_id' => $pkgD->id, 'item_id' => $createdItems['tatakan-bulat']->id, 'quantity' => 2]);
        PackageItem::create(['package_id' => $pkgD->id, 'item_id' => $createdItems['keranjang-jumbo']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgD->id, 'item_id' => $createdItems['vas-dan-bunga']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgD->id, 'item_id' => $createdItems['piring-putih']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgD->id, 'item_id' => $createdItems['rak-3-susun']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgD->id, 'item_id' => $createdItems['placemat']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgD->id, 'item_id' => $createdItems['keranjang-snack']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgD->id, 'item_id' => $createdItems['meja-lipat-kayu']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgD->id, 'item_id' => $createdItems['tripod-bluetooth']->id, 'quantity' => 1]);

        // --- GROUP B: Birthday Piknik Packages ---
        $bdayA = Package::create([
            'name' => 'Birthday A',
            'slug' => 'birthday-a',
            'tagline' => 'Paket perayaan ulang tahun santai & estetik dengan standing balon',
            'description' => 'Termasuk: Tikar, meja lipat kayu + taplak, keranjang snack, rak 3 tingkat, piring kayu, placemate, vas dan bunga, standing + balon, balon angka.',
            'price_per_day' => 70000,
            'deposit_price' => 35000,
            'capacity' => '2 - 3 Orang',
            'image_url' => '/images/packages/birthday-a.jpg',
            'is_active' => true,
        ]);
        PackageItem::create(['package_id' => $bdayA->id, 'item_id' => $createdItems['tikar-karpet']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayA->id, 'item_id' => $createdItems['meja-lipat-kayu']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayA->id, 'item_id' => $createdItems['taplak-meja-putih']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayA->id, 'item_id' => $createdItems['keranjang-snack']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayA->id, 'item_id' => $createdItems['rak-3-susun']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayA->id, 'item_id' => $createdItems['piring-kayu']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayA->id, 'item_id' => $createdItems['placemat']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayA->id, 'item_id' => $createdItems['vas-dan-bunga']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayA->id, 'item_id' => $createdItems['standing-balon']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayA->id, 'item_id' => $createdItems['balon-angka']->id, 'quantity' => 1]);

        $bdayB = Package::create([
            'name' => 'Birthday B',
            'slug' => 'birthday-b',
            'tagline' => 'Paket ulang tahun dengan letter board pesan spesial & cermin vintage',
            'description' => 'Termasuk: Tikar, meja lipat kayu + taplak, keranjang jumbo + bunga, keranjang snack, rak 3 tingkat, cermin, placemate, vas dan bunga, standing + balon, balon angka, letter board.',
            'price_per_day' => 90000,
            'deposit_price' => 45000,
            'capacity' => '3 - 4 Orang',
            'image_url' => '/images/packages/birthday-b.jpg',
            'is_active' => true,
        ]);
        PackageItem::create(['package_id' => $bdayB->id, 'item_id' => $createdItems['tikar-karpet']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayB->id, 'item_id' => $createdItems['meja-lipat-kayu']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayB->id, 'item_id' => $createdItems['keranjang-jumbo']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayB->id, 'item_id' => $createdItems['cermin-vintage']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayB->id, 'item_id' => $createdItems['letter-board']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayB->id, 'item_id' => $createdItems['standing-balon']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayB->id, 'item_id' => $createdItems['balon-angka']->id, 'quantity' => 1]);

        $bdayC = Package::create([
            'name' => 'Birthday C',
            'slug' => 'birthday-c',
            'tagline' => 'Paket ultah paling lengkap dengan tenda teepee, daun rambat & banner',
            'description' => 'Termasuk: Tikar, meja lipat kayu + taplak, keranjang jumbo + bunga, keranjang snack, rak 3 tingkat, cermin, placemate, vas dan bunga, balon angka, 2 pcs balon, letter board, tenda + daun merambat, banner Happy Birthday.',
            'price_per_day' => 98000,
            'deposit_price' => 49000,
            'capacity' => '4 - 5 Orang',
            'image_url' => '/images/packages/birthday-c.jpg',
            'is_active' => true,
        ]);
        PackageItem::create(['package_id' => $bdayC->id, 'item_id' => $createdItems['tikar-karpet']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayC->id, 'item_id' => $createdItems['tenda']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayC->id, 'item_id' => $createdItems['meja-lipat-kayu']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayC->id, 'item_id' => $createdItems['banner']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayC->id, 'item_id' => $createdItems['letter-board']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayC->id, 'item_id' => $createdItems['keranjang-jumbo']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayC->id, 'item_id' => $createdItems['cermin-vintage']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $bdayC->id, 'item_id' => $createdItems['balon-angka']->id, 'quantity' => 1]);

        // --- GROUP C: Paket Picnic Kursi + Meja ---
        $pkgSendiri = Package::create([
            'name' => 'Paket Sendiri (1 Kursi + 1 Meja)',
            'slug' => 'paket-sendiri-1-kursi-1-meja',
            'tagline' => 'Me-time piknik santai di alam terbuka: 1 Kursi Lipat + 1 Meja Lipat',
            'description' => 'Paket santai praktis untuk 1 orang: 1 kursi lipat Speeds hitam + 1 meja lipat camping kokoh.',
            'price_per_day' => 20000,
            'deposit_price' => 10000,
            'capacity' => '1 Orang',
            'image_url' => '/images/packages/paket-kursi-meja.jpg',
            'is_active' => true,
        ]);
        PackageItem::create(['package_id' => $pkgSendiri->id, 'item_id' => $createdItems['kursi-lipat']->id, 'quantity' => 1]);
        PackageItem::create(['package_id' => $pkgSendiri->id, 'item_id' => $createdItems['meja-lipat']->id, 'quantity' => 1]);

        $pkgBerdua = Package::create([
            'name' => 'Paket Berdua (2 Kursi + 1 Meja)',
            'slug' => 'paket-berdua-2-kursi-1-meja',
            'tagline' => 'Santai berdua bersama pasangan atau teman: 2 Kursi Lipat + 1 Meja Lipat',
            'description' => 'Paket camping santai untuk 2 orang: 2 kursi lipat Speeds + 1 meja lipat camping hitam.',
            'price_per_day' => 27000,
            'deposit_price' => 13500,
            'capacity' => '2 Orang',
            'image_url' => '/images/packages/paket-kursi-meja.jpg',
            'is_active' => true,
        ]);
        PackageItem::create(['package_id' => $pkgBerdua->id, 'item_id' => $createdItems['kursi-lipat']->id, 'quantity' => 2]);
        PackageItem::create(['package_id' => $pkgBerdua->id, 'item_id' => $createdItems['meja-lipat']->id, 'quantity' => 1]);

        $pkgBertiga = Package::create([
            'name' => 'Paket Bertiga (3 Kursi + 1 Meja)',
            'slug' => 'paket-bertiga-3-kursi-1-meja',
            'tagline' => 'Piknik ceria trio: 3 Kursi Lipat + 1 Meja Lipat',
            'description' => 'Paket camping santai untuk 3 orang: 3 kursi lipat Speeds + 1 meja lipat camping hitam.',
            'price_per_day' => 34000,
            'deposit_price' => 17000,
            'capacity' => '3 Orang',
            'image_url' => '/images/packages/paket-kursi-meja.jpg',
            'is_active' => true,
        ]);
        PackageItem::create(['package_id' => $pkgBertiga->id, 'item_id' => $createdItems['kursi-lipat']->id, 'quantity' => 3]);
        PackageItem::create(['package_id' => $pkgBertiga->id, 'item_id' => $createdItems['meja-lipat']->id, 'quantity' => 1]);

        $pkgBerempat = Package::create([
            'name' => 'Paket Berempat (4 Kursi + 1 Meja)',
            'slug' => 'paket-berempat-4-kursi-1-meja',
            'tagline' => 'Piknik ramai seru 4 orang: 4 Kursi Lipat + 1 Meja Lipat',
            'description' => 'Paket camping santai untuk 4 orang: 4 kursi lipat Speeds + 1 meja lipat camping hitam.',
            'price_per_day' => 40000,
            'deposit_price' => 20000,
            'capacity' => '4 Orang',
            'image_url' => '/images/packages/paket-kursi-meja.jpg',
            'is_active' => true,
        ]);
        PackageItem::create(['package_id' => $pkgBerempat->id, 'item_id' => $createdItems['kursi-lipat']->id, 'quantity' => 4]);
        PackageItem::create(['package_id' => $pkgBerempat->id, 'item_id' => $createdItems['meja-lipat']->id, 'quantity' => 1]);

        // 5. Sample Booking untuk Uji Coba
        $sampleBooking = Booking::create([
            'booking_code' => 'PKN-20261013-001',
            'user_id' => $customer1->id,
            'customer_name' => $customer1->name,
            'customer_email' => $customer1->email,
            'customer_phone' => $customer1->phone,
            'start_date' => Carbon::today()->toDateString(),
            'end_date' => Carbon::tomorrow()->toDateString(),
            'duration_days' => 1,
            'pickup_method' => 'self_pickup',
            'subtotal_rent' => 55000,
            'total_deposit' => 27500,
            'delivery_fee' => 0,
            'grand_total' => 55000,
            'status' => 'paid',
            'notes' => 'Sewa Paket C untuk foto piknik di taman.',
        ]);

        BookingItem::create([
            'booking_id' => $sampleBooking->id,
            'package_id' => $pkgC->id,
            'item_type' => 'package',
            'name' => $pkgC->name,
            'price_per_day' => 55000,
            'deposit_price' => 27500,
            'quantity' => 1,
            'subtotal_rent' => 55000,
            'subtotal_deposit' => 27500,
        ]);

        Payment::create([
            'booking_id' => $sampleBooking->id,
            'payment_method' => 'qris',
            'payment_reference' => 'QRIS-' . time(),
            'amount' => 27500,
            'status' => 'success',
            'paid_at' => Carbon::now(),
        ]);
    }
}
