<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Package;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Http\Controllers\BookingController;

echo "=== STARTING VERIFICATION TEST FOR REWARD POINTS & CHECKOUT ===\n\n";

$pkgA = Package::where('slug', 'paket-a')->first();
$pkgB = Package::where('slug', 'paket-b')->first();

if (!$pkgA || !$pkgB) {
    echo "ERROR: Package A or Package B not found in database!\n";
    exit(1);
}

echo "Found Paket A: {$pkgA->name} (Rp {$pkgA->price_per_day})\n";
echo "Found Paket B: {$pkgB->name} (Rp {$pkgB->price_per_day})\n\n";

// TEST 1: GUEST CHECKOUT (Tanpa Akun)
echo "--- TEST 1: Guest Checkout (Tanpa Akun) ---\n";
Auth::logout();
session()->flush();
session()->put('pikniverse_cart', [
    'package_' . $pkgA->id => [
        'id' => $pkgA->id,
        'type' => 'package',
        'name' => $pkgA->name,
        'slug' => $pkgA->slug,
        'price_per_day' => (float)$pkgA->price_per_day,
        'deposit_price' => (float)$pkgA->deposit_price,
        'quantity' => 1,
        'image_url' => $pkgA->image_url,
    ]
]);
session()->put('pikniverse_rental_dates', [
    'start_date' => Carbon::tomorrow()->toDateString(),
    'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
]);

$controller = new BookingController();
$request = Request::create('/checkout', 'POST', [
    'customer_name' => 'Tamu Percobaan',
    'customer_email' => 'tamu@example.com',
    'customer_phone' => '089999888877',
    'pickup_method' => 'self_pickup',
    'redeem_reward' => 'none',
    'payment_type' => 'deposit',
]);

$response = $controller->processCheckout($request);
$guestBooking = Booking::latest('id')->first();

echo "Status Booking Tamu: " . ($guestBooking->user_id === null ? "PASS (user_id is null)" : "FAIL") . "\n";
echo "Poin Reward Didapat: {$guestBooking->reward_points_earned} (Expected: 0)\n";
echo "Poin Ditukar: {$guestBooking->points_redeemed} (Expected: 0)\n";
echo "Grand Total: Rp " . number_format($guestBooking->grand_total, 0, ',', '.') . "\n\n";

// TEST 2: MEMBER CHECKOUT (Dapat +2 Poin)
echo "--- TEST 2: Member Checkout (Dapat +2 Poin) ---\n";
$member = User::where('email', 'putriadeli272@gmail.com')->first();
if (!$member) {
    $member = User::create([
        'name' => 'Putri Adelia',
        'email' => 'putriadeli272@gmail.com',
        'phone' => '082196759292',
        'password' => bcrypt('password123'),
        'role' => 'customer',
        'points' => 0,
    ]);
}
$member->points = 0;
$member->save();

Auth::login($member);
session()->flush();
session()->put('pikniverse_cart', [
    'package_' . $pkgA->id => [
        'id' => $pkgA->id,
        'type' => 'package',
        'name' => $pkgA->name,
        'slug' => $pkgA->slug,
        'price_per_day' => (float)$pkgA->price_per_day,
        'deposit_price' => (float)$pkgA->deposit_price,
        'quantity' => 1,
        'image_url' => $pkgA->image_url,
    ]
]);
session()->put('pikniverse_rental_dates', [
    'start_date' => Carbon::tomorrow()->toDateString(),
    'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
]);

$request = Request::create('/checkout', 'POST', [
    'customer_name' => $member->name,
    'customer_email' => $member->email,
    'customer_phone' => $member->phone ?? '081234567890',
    'pickup_method' => 'self_pickup',
    'redeem_reward' => 'none',
    'payment_type' => 'deposit',
]);

$response = $controller->processCheckout($request);
$memberBooking = Booking::latest('id')->first();
$member->refresh();

echo "Member Booking User ID: " . ($memberBooking->user_id == $member->id ? "PASS (Booking user_id: {$memberBooking->user_id}, Member ID: {$member->id})" : "FAIL (Booking user_id: " . var_export($memberBooking->user_id, true) . ", Member ID: " . var_export($member->id, true) . ")") . "\n";
echo "Poin Reward Didapat: {$memberBooking->reward_points_earned} (Expected: 2)\n";
echo "Saldo Poin Member Sekarang: {$member->points} (Expected: 2)\n\n";

// TEST 3: TUKAR 20 POIN -> GRATIS PAKET A
echo "--- TEST 3: Tukar 20 Poin -> Gratis Paket A ---\n";
$dian = User::where('email', 'dian@gmail.com')->first();
$dian->points = 22;
$dian->save();

Auth::login($dian);
session()->flush();
session()->put('pikniverse_cart', [
    'package_' . $pkgA->id => [
        'id' => $pkgA->id,
        'type' => 'package',
        'name' => $pkgA->name,
        'slug' => $pkgA->slug,
        'price_per_day' => (float)$pkgA->price_per_day,
        'deposit_price' => (float)$pkgA->deposit_price,
        'quantity' => 1,
        'image_url' => $pkgA->image_url,
    ]
]);
session()->put('pikniverse_rental_dates', [
    'start_date' => Carbon::tomorrow()->toDateString(),
    'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
]);

$request = Request::create('/checkout', 'POST', [
    'customer_name' => $dian->name,
    'customer_email' => $dian->email,
    'customer_phone' => $dian->phone ?? '081234567891',
    'pickup_method' => 'self_pickup',
    'redeem_reward' => 'paket-a', // TUKAR 20 POIN
    'payment_type' => 'deposit',
]);

$response = $controller->processCheckout($request);
$dianBooking = Booking::latest('id')->first();
$dian->refresh();

echo "Poin Ditukar: {$dianBooking->points_redeemed} (Expected: 20)\n";
echo "Diskon Hadiah: Rp " . number_format($dianBooking->points_discount, 0, ',', '.') . " (Expected: Rp " . number_format($pkgA->price_per_day, 0, ',', '.') . ")\n";
echo "Nama Reward: {$dianBooking->redeemed_reward_name}\n";
echo "Subtotal Sewa Bersih: Rp " . number_format($dianBooking->subtotal_rent, 0, ',', '.') . " (Expected: Rp 0 / Gratis)\n";
echo "Grand Total: Rp " . number_format($dianBooking->grand_total, 0, ',', '.') . " (Expected: Rp 0)\n";
echo "Poin Baru Dian: {$dian->points} Poin (Expected: 22 - 20 + 2 = 4 Poin)\n\n";

// TEST 4: TUKAR 60 POIN -> GRATIS PAKET B
echo "--- TEST 4: Tukar 60 Poin -> Gratis Paket B ---\n";
$budi = User::where('email', 'budi@gmail.com')->first();
$budi->points = 64;
$budi->save();

Auth::login($budi);
session()->flush();
session()->put('pikniverse_cart', [
    'package_' . $pkgB->id => [
        'id' => $pkgB->id,
        'type' => 'package',
        'name' => $pkgB->name,
        'slug' => $pkgB->slug,
        'price_per_day' => (float)$pkgB->price_per_day,
        'deposit_price' => (float)$pkgB->deposit_price,
        'quantity' => 1,
        'image_url' => $pkgB->image_url,
    ]
]);
session()->put('pikniverse_rental_dates', [
    'start_date' => Carbon::tomorrow()->toDateString(),
    'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
]);

$request = Request::create('/checkout', 'POST', [
    'customer_name' => $budi->name,
    'customer_email' => $budi->email,
    'customer_phone' => $budi->phone ?? '081234567892',
    'pickup_method' => 'self_pickup',
    'redeem_reward' => 'paket-b', // TUKAR 60 POIN
    'payment_type' => 'deposit',
]);

$response = $controller->processCheckout($request);
$budiBooking = Booking::latest('id')->first();
$budi->refresh();

echo "Poin Ditukar: {$budiBooking->points_redeemed} (Expected: 60)\n";
echo "Diskon Hadiah: Rp " . number_format($budiBooking->points_discount, 0, ',', '.') . " (Expected: Rp " . number_format($pkgB->price_per_day, 0, ',', '.') . ")\n";
echo "Nama Reward: {$budiBooking->redeemed_reward_name}\n";
echo "Subtotal Sewa Bersih: Rp " . number_format($budiBooking->subtotal_rent, 0, ',', '.') . " (Expected: Rp 0 / Gratis)\n";
echo "Grand Total: Rp " . number_format($budiBooking->grand_total, 0, ',', '.') . " (Expected: Rp 0)\n";
echo "Poin Baru Budi: {$budi->points} Poin (Expected: 64 - 60 + 2 = 6 Poin)\n\n";

echo "=== ALL TESTS COMPLETED SUCCESSFULLY! ===\n";
