<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Item;
use App\Models\Package;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Payment;

class BookingController extends Controller
{
    /**
     * Tampilkan halaman keranjang sewa
     */
    public function cart()
    {
        $cart = session()->get('pikniverse_cart', []);
        $rentalDates = session()->get('pikniverse_rental_dates', [
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
        ]);

        $startDate = Carbon::parse($rentalDates['start_date']);
        $endDate = Carbon::parse($rentalDates['end_date']);
        $durationDays = max(1, $startDate->diffInDays($endDate));

        $subtotalRent = 0;

        foreach ($cart as $key => $item) {
            $subtotalRent += $item['price_per_day'] * $item['quantity'] * $durationDays;
        }

        // Deposit adalah pembayaran setengah (50%) dari total harga sewa (bukan biaya tambahan)
        $totalDeposit = round($subtotalRent * 0.5);
        $remainingBalance = $subtotalRent - $totalDeposit;
        $grandTotal = $subtotalRent; // Nilai total sewa murni

        return view('booking.cart', compact('cart', 'rentalDates', 'durationDays', 'subtotalRent', 'totalDeposit', 'remainingBalance', 'grandTotal'));
    }

    /**
     * Tambah barang satuan atau paket ke keranjang
     */
    public function addToCart(Request $request)
    {
        $type = $request->input('type', 'item'); // item or package
        $id = $request->input('id');
        $qty = max(1, (int)$request->input('quantity', 1));

        if ($request->has('start_date') && $request->has('end_date')) {
            session()->put('pikniverse_rental_dates', [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);
        }

        $cart = session()->get('pikniverse_cart', []);
        $cartKey = "{$type}_{$id}";

        if ($type === 'package') {
            $package = Package::findOrFail($id);
            if (isset($cart[$cartKey])) {
                $cart[$cartKey]['quantity'] += $qty;
                $cart[$cartKey]['slug'] = $package->slug;
            } else {
                $cart[$cartKey] = [
                    'id' => $package->id,
                    'type' => 'package',
                    'name' => $package->name,
                    'slug' => $package->slug,
                    'price_per_day' => (float)$package->price_per_day,
                    'deposit_price' => (float)$package->deposit_price,
                    'quantity' => $qty,
                    'image_url' => $package->image_url,
                ];
            }
        } else {
            $item = Item::findOrFail($id);
            if (isset($cart[$cartKey])) {
                $cart[$cartKey]['quantity'] += $qty;
            } else {
                $cart[$cartKey] = [
                    'id' => $item->id,
                    'type' => 'item',
                    'name' => $item->name,
                    'price_per_day' => (float)$item->rent_price_per_day,
                    'deposit_price' => (float)$item->deposit_price,
                    'quantity' => $qty,
                    'image_url' => $item->image_url,
                ];
            }
        }

        session()->put('pikniverse_cart', $cart);

        return redirect()->route('cart')->with('success', 'Barang berhasil ditambahkan ke keranjang sewa!');
    }

    /**
     * Update kuantitas barang atau tanggal sewa di keranjang
     */
    public function updateCart(Request $request)
    {
        if ($request->has('start_date') && $request->has('end_date')) {
            $start = Carbon::parse($request->start_date);
            $end = Carbon::parse($request->end_date);

            if ($end->lessThan($start)) {
                return back()->with('error', 'Tanggal selesai sewa harus sama atau setelah tanggal mulai.');
            }

            session()->put('pikniverse_rental_dates', [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);
        }

        if ($request->has('quantities')) {
            $cart = session()->get('pikniverse_cart', []);
            foreach ($request->quantities as $key => $qty) {
                if (isset($cart[$key])) {
                    if ((int)$qty > 0) {
                        $cart[$key]['quantity'] = (int)$qty;
                    } else {
                        unset($cart[$key]);
                    }
                }
            }
            session()->put('pikniverse_cart', $cart);
        }

        return redirect()->route('cart')->with('success', 'Keranjang sewa berhasil diperbarui.');
    }

    /**
     * Hapus barang dari keranjang
     */
    public function removeFromCart($key)
    {
        $cart = session()->get('pikniverse_cart', []);
        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('pikniverse_cart', $cart);
        }

        return redirect()->route('cart')->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    /**
     * Tampilkan formulir checkout & unggah jaminan
     */
    public function checkout()
    {
        $cart = session()->get('pikniverse_cart', []);
        if (empty($cart)) {
            return redirect()->route('catalog')->with('error', 'Keranjang sewa Anda masih kosong. Silakan pilih perlengkapan terlebih dahulu.');
        }

        $rentalDates = session()->get('pikniverse_rental_dates', [
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
        ]);

        $startDate = Carbon::parse($rentalDates['start_date']);
        $endDate = Carbon::parse($rentalDates['end_date']);
        $durationDays = max(1, $startDate->diffInDays($endDate));

        $subtotalRent = 0;

        foreach ($cart as $item) {
            $subtotalRent += $item['price_per_day'] * $item['quantity'] * $durationDays;
        }

        // Deposit adalah pembayaran 50% dari harga sewa
        $totalDeposit = round($subtotalRent * 0.5);
        $remainingBalance = $subtotalRent - $totalDeposit;
        $grandTotal = $subtotalRent;
        $user = Auth::user();
        $userPoints = $user ? (int) $user->points : 0;

        $packageA = Package::where('slug', 'paket-a')->first();
        $packageB = Package::where('slug', 'paket-b')->first();

        $hasPackageA = false;
        $hasPackageB = false;
        foreach ($cart as $c) {
            if ($c['type'] === 'package') {
                if (($c['slug'] ?? '') === 'paket-a' || (isset($packageA) && $c['id'] == $packageA->id)) $hasPackageA = true;
                if (($c['slug'] ?? '') === 'paket-b' || (isset($packageB) && $c['id'] == $packageB->id)) $hasPackageB = true;
            }
        }

        $pendingReward = session()->get('pending_reward_redemption', 'none');

        return view('booking.checkout', compact(
            'cart', 'rentalDates', 'durationDays', 'subtotalRent', 
            'totalDeposit', 'remainingBalance', 'grandTotal', 'user',
            'userPoints', 'packageA', 'packageB', 'hasPackageA', 'hasPackageB',
            'pendingReward'
        ));
    }

    /**
     * Klaim Reward Paket A / Paket B menggunakan Poin
     */
    public function claimReward(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Silakan masuk atau buat akun terlebih dahulu untuk menukarkan poin reward.');
        }

        $user = Auth::user();
        $target = $request->input('target', 'paket-a');

        if ($target === 'paket-a') {
            if ($user->points < 20) {
                return back()->with('error', 'Poin Anda belum mencukupi untuk menukarkan Paket A (Dibutuhkan 20 Poin, Poin Anda: ' . $user->points . ').');
            }
            $pkg = Package::where('slug', 'paket-a')->firstOrFail();
            session()->put('pending_reward_redemption', 'paket-a');
        } elseif ($target === 'paket-b') {
            if ($user->points < 60) {
                return back()->with('error', 'Poin Anda belum mencukupi untuk menukarkan Paket B (Dibutuhkan 60 Poin, Poin Anda: ' . $user->points . ').');
            }
            $pkg = Package::where('slug', 'paket-b')->firstOrFail();
            session()->put('pending_reward_redemption', 'paket-b');
        } else {
            return back()->with('error', 'Pilihan reward tidak valid.');
        }

        // Masukkan paket tersebut ke keranjang jika belum ada
        $cart = session()->get('pikniverse_cart', []);
        $cartKey = "package_{$pkg->id}";
        if (!isset($cart[$cartKey])) {
            $cart[$cartKey] = [
                'id' => $pkg->id,
                'type' => 'package',
                'name' => $pkg->name,
                'slug' => $pkg->slug,
                'price_per_day' => (float)$pkg->price_per_day,
                'deposit_price' => (float)$pkg->deposit_price,
                'quantity' => 1,
                'image_url' => $pkg->image_url,
            ];
            session()->put('pikniverse_cart', $cart);
        }

        return redirect()->route('checkout')->with('success', 'Reward ' . $pkg->name . ' berhasil dipilih! Poin Anda akan ditukarkan saat menyelesaikan pemesanan.');
    }

    /**
     * Proses penyimpanan booking ke database dan validasi stok anti double-booking
     */
    public function processCheckout(Request $request)
    {
        $cart = session()->get('pikniverse_cart', []);
        if (empty($cart)) {
            return redirect()->route('catalog')->with('error', 'Keranjang belanja kosong.');
        }

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:30',
            'pickup_method' => 'required|in:self_pickup,delivery',
            'delivery_distance' => 'required_if:pickup_method,delivery|nullable|numeric|min:0.01',
            'delivery_address' => 'required_if:pickup_method,delivery|nullable|string|max:1000',
            'id_card_file' => 'required|image|mimes:jpg,jpeg,png|max:3072',
            'notes' => 'nullable|string|max:1000',
        ], [
            'customer_name.required' => 'Nama lengkap sesuai KTP wajib diisi.',
            'customer_email.required' => 'Email aktif wajib diisi.',
            'customer_email.email' => 'Format email tidak valid.',
            'customer_phone.required' => 'No. WhatsApp / HP aktif wajib diisi.',
            'pickup_method.required' => 'Metode pengambilan wajib dipilih.',
            'delivery_distance.required_if' => 'Perkiraan jarak pengantaran wajib diisi jika memilih pengantaran.',
            'delivery_distance.numeric' => 'Jarak pengantaran harus berupa angka.',
            'delivery_distance.min' => 'Jarak pengantaran harus lebih dari 0 km.',
            'delivery_address.required_if' => 'Alamat lengkap pengantaran wajib diisi jika memilih pengantaran.',
            'id_card_file.required' => 'Foto identitas jaminan (KTP / KTM / SIM) wajib diunggah.',
            'id_card_file.image' => 'File identitas harus berupa gambar (JPG, JPEG, PNG).',
            'id_card_file.mimes' => 'Format foto identitas harus JPG, JPEG, atau PNG.',
            'id_card_file.max' => 'Ukuran foto identitas maksimal 3MB.',
        ]);

        $rentalDates = session()->get('pikniverse_rental_dates', [
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
        ]);

        $startDate = $rentalDates['start_date'];
        $endDate = $rentalDates['end_date'];
        $durationDays = max(1, Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)));

        // Validasi ketersediaan stok untuk masing-masing item (mencegah double-booking)
        foreach ($cart as $cItem) {
            if ($cItem['type'] === 'item') {
                $dbItem = Item::find($cItem['id']);
                if ($dbItem) {
                    $available = $dbItem->getAvailableStockForDates($startDate, $endDate);
                    if ($cItem['quantity'] > $available) {
                        return back()->with('error', "Maaf, stok perlengkapan '{$dbItem->name}' tidak mencukupi untuk tanggal tersebut (Sisa: {$available} unit). Silakan kurangi kuantitas atau pilih tanggal lain.");
                    }
                }
            }
        }

        // Upload foto KTP jika ada
        $idCardPath = null;
        if ($request->hasFile('id_card_file')) {
            $file = $request->file('id_card_file');
            $filename = 'ktp_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/id_cards');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $idCardPath = 'uploads/id_cards/' . $filename;
        }

        // Penukaran Poin Loyalitas (Reward Redemption)
        $user = Auth::user();
        $redeemReward = $request->input('redeem_reward', 'none');
        $pointsRedeemed = 0;
        $pointsDiscount = 0;
        $redeemedRewardName = null;

        if ($user && $redeemReward === 'paket-a') {
            if ($user->points < 20) {
                return back()->with('error', 'Poin reward Anda tidak mencukupi untuk menukarkan Paket A (Dibutuhkan 20 Poin).');
            }
            $pkgA = Package::where('slug', 'paket-a')->first();
            if ($pkgA) {
                $pointsRedeemed = 20;
                $pointsDiscount = $pkgA->price_per_day * $durationDays;
                $redeemedRewardName = 'Gratis Paket A (Tukar 20 Poin)';

                // Pastikan Paket A tercatat dalam item pemesanan
                $foundA = false;
                foreach ($cart as &$cItem) {
                    if ($cItem['type'] === 'package' && ($cItem['slug'] ?? '') === 'paket-a') {
                        $foundA = true;
                        break;
                    }
                }
                unset($cItem);
                if (!$foundA) {
                    $cart['package_' . $pkgA->id] = [
                        'id' => $pkgA->id,
                        'type' => 'package',
                        'name' => $pkgA->name,
                        'slug' => $pkgA->slug,
                        'price_per_day' => (float)$pkgA->price_per_day,
                        'deposit_price' => (float)$pkgA->deposit_price,
                        'quantity' => 1,
                        'image_url' => $pkgA->image_url,
                    ];
                }
                $user->points -= 20;
            }
        } elseif ($user && $redeemReward === 'paket-b') {
            if ($user->points < 60) {
                return back()->with('error', 'Poin reward Anda tidak mencukupi untuk menukarkan Paket B (Dibutuhkan 60 Poin).');
            }
            $pkgB = Package::where('slug', 'paket-b')->first();
            if ($pkgB) {
                $pointsRedeemed = 60;
                $pointsDiscount = $pkgB->price_per_day * $durationDays;
                $redeemedRewardName = 'Gratis Paket B (Tukar 60 Poin)';

                $foundB = false;
                foreach ($cart as &$cItem) {
                    if ($cItem['type'] === 'package' && ($cItem['slug'] ?? '') === 'paket-b') {
                        $foundB = true;
                        break;
                    }
                }
                unset($cItem);
                if (!$foundB) {
                    $cart['package_' . $pkgB->id] = [
                        'id' => $pkgB->id,
                        'type' => 'package',
                        'name' => $pkgB->name,
                        'slug' => $pkgB->slug,
                        'price_per_day' => (float)$pkgB->price_per_day,
                        'deposit_price' => (float)$pkgB->deposit_price,
                        'quantity' => 1,
                        'image_url' => $pkgB->image_url,
                    ];
                }
                $user->points -= 60;
            }
        }

        // Perhitungan Biaya
        $rawSubtotalRent = 0;
        foreach ($cart as $item) {
            $rawSubtotalRent += $item['price_per_day'] * $item['quantity'] * $durationDays;
        }

        $subtotalRent = max(0, $rawSubtotalRent - $pointsDiscount);
        $totalDeposit = round($subtotalRent * 0.5);
        $deliveryDistance = null;
        $deliveryFee = 0;

        if ($request->input('pickup_method') === 'delivery') {
            $deliveryDistance = (float) $request->input('delivery_distance', 0);
            if ($deliveryDistance > 0) {
                // Tarif ongkir: Rp 1.800 / km (jarak <= 15 km), Rp 2.000 / km (jarak > 15 km), minimal Rp 10.000
                $ratePerKm = ($deliveryDistance > 15) ? 2000 : 1800;
                $minFee = 10000;
                $deliveryFee = max($minFee, round($deliveryDistance * $ratePerKm));
            }
        }

        $grandTotal = $subtotalRent + $deliveryFee;

        // Opsi pembayaran: 'deposit' (DP 50% untuk booking) atau 'full' (Lunas 100%)
        $paymentType = $request->input('payment_type', 'deposit');
        $amountToPay = ($paymentType === 'full') ? $grandTotal : ($totalDeposit + $deliveryFee);

        // Tambah +2 Poin Reward setiap kali akun member membuat pesanan
        $rewardPointsEarned = 0;
        if ($user) {
            $rewardPointsEarned = 2;
            $user->points += 2;
            $user->save();
        }

        // Generate Booking Code Unik: PKN-YYYYMMDD-XXXX
        $bookingCode = 'PKN-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        // Simpan Booking
        $booking = Booking::create([
            'booking_code' => $bookingCode,
            'user_id' => $user ? $user->id : null,
            'customer_name' => $request->input('customer_name'),
            'customer_email' => $request->input('customer_email'),
            'customer_phone' => $request->input('customer_phone'),
            'customer_id_card' => $idCardPath,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'duration_days' => $durationDays,
            'pickup_method' => $request->input('pickup_method'),
            'delivery_address' => $request->input('delivery_address'),
            'delivery_distance' => $deliveryDistance,
            'pickup_latitude' => $request->input('pickup_latitude'),
            'pickup_longitude' => $request->input('pickup_longitude'),
            'delivery_latitude' => $request->input('delivery_latitude'),
            'delivery_longitude' => $request->input('delivery_longitude'),
            'subtotal_rent' => $subtotalRent,
            'total_deposit' => $totalDeposit,
            'delivery_fee' => $deliveryFee,
            'grand_total' => $grandTotal,
            'reward_points_earned' => $rewardPointsEarned,
            'points_redeemed' => $pointsRedeemed,
            'points_discount' => $pointsDiscount,
            'redeemed_reward_name' => $redeemedRewardName,
            'status' => 'pending_payment',
            'notes' => $request->input('notes'),
        ]);

        // Simpan Booking Items
        foreach ($cart as $item) {
            $itemDeposit = round($item['price_per_day'] * 0.5);
            BookingItem::create([
                'booking_id' => $booking->id,
                'item_id' => ($item['type'] === 'item') ? $item['id'] : null,
                'package_id' => ($item['type'] === 'package') ? $item['id'] : null,
                'item_type' => $item['type'],
                'name' => $item['name'],
                'price_per_day' => $item['price_per_day'],
                'deposit_price' => $itemDeposit,
                'quantity' => $item['quantity'],
                'subtotal_rent' => $item['price_per_day'] * $item['quantity'] * $durationDays,
                'subtotal_deposit' => $itemDeposit * $item['quantity'],
            ]);
        }

        // Buat Catatan Pembayaran Awal
        Payment::create([
            'booking_id' => $booking->id,
            'payment_method' => 'qris',
            'payment_reference' => 'PAY-' . strtoupper(Str::random(8)),
            'amount' => $amountToPay,
            'status' => 'pending',
        ]);

        // Kosongkan keranjang & session pending reward setelah checkout sukses
        session()->forget('pending_reward_redemption');
        session()->forget('pikniverse_cart');

        $successMsg = 'Pemesanan berhasil dibuat!';
        if ($rewardPointsEarned > 0) {
            $successMsg .= " Selamat! Anda mendapatkan +{$rewardPointsEarned} Poin Reward.";
        }
        if ($pointsRedeemed > 0) {
            $successMsg .= " Anda telah menukarkan {$pointsRedeemed} Poin ({$redeemedRewardName}).";
        }

        return redirect()->route('payment.show', $booking->booking_code)->with('success', $successMsg);
    }
}

