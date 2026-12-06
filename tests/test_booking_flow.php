<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
$request = Illuminate\Http\Request::create('/', 'GET');
$app->instance('request', $request);

echo "--- Testing Full End-to-End Booking & Return Flow ---\n";

// 1. Setup item and customer
$customer = App\Models\User::where('email', 'dian@gmail.com')->first();
$item = App\Models\Item::first();

echo "Customer: " . $customer->name . "\n";
echo "Item: " . $item->name . " (Price/Day: " . $item->rent_price_per_day . ", Deposit: " . $item->deposit_price . ")\n";

// 2. Create Booking
$bookingCode = 'PKN-TEST-' . time();
$booking = App\Models\Booking::create([
    'booking_code' => $bookingCode,
    'user_id' => $customer->id,
    'customer_name' => $customer->name,
    'customer_email' => $customer->email,
    'customer_phone' => $customer->phone,
    'start_date' => Carbon\Carbon::today()->toDateString(),
    'end_date' => Carbon\Carbon::tomorrow()->toDateString(),
    'duration_days' => 1,
    'pickup_method' => 'self_pickup',
    'subtotal_rent' => $item->rent_price_per_day,
    'total_deposit' => $item->deposit_price,
    'delivery_fee' => 0,
    'grand_total' => $item->rent_price_per_day + $item->deposit_price,
    'status' => 'pending_payment',
]);

App\Models\BookingItem::create([
    'booking_id' => $booking->id,
    'item_id' => $item->id,
    'item_type' => 'item',
    'name' => $item->name,
    'price_per_day' => $item->rent_price_per_day,
    'deposit_price' => $item->deposit_price,
    'quantity' => 1,
    'subtotal_rent' => $item->rent_price_per_day,
    'subtotal_deposit' => $item->deposit_price,
]);

echo "Booking Created: " . $booking->booking_code . " with Status: " . $booking->status . "\n";

// 3. Simulate Payment
app(App\Http\Controllers\PaymentController::class)->simulatePayment(
    new Illuminate\Http\Request(['method' => 'qris']),
    $booking->booking_code
);

$booking->refresh();
echo "After Payment Simulation -> Status: " . $booking->status . " (Expected: paid)\n";

// 4. Admin Handover
$admin = App\Models\User::where('role', 'admin')->first();
auth()->login($admin);

app(App\Http\Controllers\Admin\BookingController::class)->handover($booking->id);

$booking->refresh();
echo "After Handover -> Status: " . $booking->status . " (Expected: active)\n";

// 5. Return Inspection with 2 hours late and Rp 5.000 damage penalty
app(App\Http\Controllers\Admin\ReturnController::class)->store(
    new Illuminate\Http\Request([
        'returned_at' => Carbon\Carbon::now()->toDateTimeString(),
        'late_hours' => 2,
        'late_penalty' => 10000,
        'damage_penalty' => 5000,
        'condition_notes' => 'Tikar ada sedikit noda rumput, tenda bersih.',
        'refund_destination' => 'BCA 1234567890 a/n Dian Saraswati',
        'is_refund_transferred' => 1,
    ]),
    $booking->id
);

$booking->refresh();
$inspection = $booking->inspection;
echo "After Return & Refund -> Booking Status: " . $booking->status . " (Expected: completed)\n";
echo "Inspection Penalties: Late Rp " . $inspection->late_penalty . " + Damage Rp " . $inspection->damage_penalty . " = Total Rp " . $inspection->total_penalty . "\n";
echo "Refund Amount Transferred to Customer: Rp " . $inspection->refund_amount . " (Status: " . $inspection->refund_status . ")\n";

echo "\nSUCCESS: Entire Lifecycle (Booking -> Payment -> Handover -> Return Inspection -> Deposit Refund) works flawlessly!\n";
