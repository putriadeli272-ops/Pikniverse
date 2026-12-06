<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable(); // fa icon class
            $table->timestamps();
        });

        // 2. Items (Perlengkapan Satuan)
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('dimension')->nullable(); // e.g. "200 x 150 cm"
            $table->string('material')->nullable(); // e.g. "Kayu Jati & Rotan"
            $table->decimal('rent_price_per_day', 12, 2);
            $table->decimal('deposit_price', 12, 2)->default(25000);
            $table->integer('total_stock')->default(1);
            $table->string('condition')->default('good'); // good, maintenance, damaged
            $table->string('image_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Packages (Paket Bundling Hemat)
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price_per_day', 12, 2);
            $table->decimal('deposit_price', 12, 2)->default(50000);
            $table->string('capacity')->nullable(); // e.g. "2-4 Orang"
            $table->string('image_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Package Items (Pivot Relasi Barang dalam Paket)
        Schema::create('package_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('packages')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });

        // 5. Bookings (Transaksi Reservasi Sewa)
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->string('customer_id_card')->nullable(); // Foto KTP/KTM
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('duration_days')->default(1);
            $table->string('pickup_method')->default('self_pickup'); // self_pickup, delivery
            $table->text('delivery_address')->nullable();
            $table->decimal('subtotal_rent', 12, 2);
            $table->decimal('total_deposit', 12, 2);
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('grand_total', 12, 2);
            $table->string('status')->default('pending_payment'); 
            // Status: pending_payment, paid, ready_for_pickup, active, returned, completed, cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 6. Booking Items (Detail Barang/Paket dalam Transaksi)
        Schema::create('booking_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('item_id')->nullable()->constrained('items')->onDelete('set null');
            $table->foreignId('package_id')->nullable()->constrained('packages')->onDelete('set null');
            $table->string('item_type')->default('item'); // item, package
            $table->string('name');
            $table->decimal('price_per_day', 12, 2);
            $table->decimal('deposit_price', 12, 2);
            $table->integer('quantity')->default(1);
            $table->decimal('subtotal_rent', 12, 2);
            $table->decimal('subtotal_deposit', 12, 2);
            $table->timestamps();
        });

        // 7. Payments (Transaksi Pembayaran)
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->string('payment_method'); // qris, bca_va, mandiri_va, bank_transfer
            $table->string('payment_reference')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('status')->default('pending'); // pending, success, failed, refunded
            $table->string('proof_image')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        // 8. Return Inspections (Inspeksi Pengembalian, Denda & Refund Deposit)
        Schema::create('return_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('inspector_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('returned_at')->nullable();
            $table->integer('late_hours')->default(0);
            $table->decimal('late_penalty', 12, 2)->default(0);
            $table->decimal('damage_penalty', 12, 2)->default(0);
            $table->text('condition_notes')->nullable();
            $table->decimal('deposit_initial', 12, 2);
            $table->decimal('total_penalty', 12, 2)->default(0);
            $table->decimal('refund_amount', 12, 2);
            $table->string('refund_status')->default('pending'); // pending, transferred, forfeited
            $table->string('refund_destination')->nullable(); // bank info / e-wallet
            $table->string('refund_proof')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('return_inspections');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('booking_items');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('package_items');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('items');
        Schema::dropIfExists('categories');
    }
};

