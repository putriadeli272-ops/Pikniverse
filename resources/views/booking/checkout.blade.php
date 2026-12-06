@extends('layouts.app')

@section('title', 'Formulir Checkout & Jaminan - Pikniverse')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="font-serif text-3xl font-bold text-stone-900">Checkout Penyewaan</h1>
        <p class="text-sm text-stone-500 mt-1">Lengkapi data penyewa dan nikmati opsi sewa tanpa akun atau manfaatkan poin reward member</p>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data" id="checkoutForm" novalidate
          @submit="validateAndSubmit($event)"
          x-data="{
              method: '{{ old('pickup_method', 'self_pickup') }}',
              paymentType: '{{ old('payment_type', 'deposit') }}',
              rawSubtotalRent: {{ $subtotalRent }},
              redeemReward: '{{ old('redeem_reward', $pendingReward ?? 'none') }}',
              pkgAPrice: {{ ($packageA->price_per_day ?? 28000) * $durationDays }},
              pkgBPrice: {{ ($packageB->price_per_day ?? 45000) * $durationDays }},
              deliveryDistance: '{{ old('delivery_distance', '') }}',
              minDeliveryFee: 10000,
              clientErrors: {},
              errorSummary: [],
              get pointDiscount() {
                  if (this.redeemReward === 'paket-a') return this.pkgAPrice;
                  if (this.redeemReward === 'paket-b') return this.pkgBPrice;
                  return 0;
              },
              get subtotalRent() {
                  return Math.max(0, this.rawSubtotalRent - this.pointDiscount);
              },
              get depositAmount() {
                  return Math.round(this.subtotalRent * 0.5);
              },
              get parsedDistance() {
                  const d = parseFloat(this.deliveryDistance);
                  return (!isNaN(d) && d > 0) ? d : 0;
              },
              get currentRate() {
                  return this.parsedDistance > 15 ? 2000 : 1800;
              },
              get deliveryFee() { 
                  if (this.method !== 'delivery') return 0;
                  if (this.parsedDistance <= 0) return 0;
                  return Math.max(this.minDeliveryFee, Math.round(this.parsedDistance * this.currentRate));
              },
              get totalOrder() { return this.subtotalRent + this.deliveryFee; },
              get payNow() { return this.paymentType === 'full' ? this.totalOrder : (this.depositAmount + this.deliveryFee); },
              get remainingBalance() { return this.paymentType === 'full' ? 0 : (this.totalOrder - this.payNow); },
              formatRupiah(num) { return 'Rp ' + Number(num).toLocaleString('id-ID'); },
              setDistancePreset(km) {
                  this.deliveryDistance = km;
                  this.clearError('delivery_distance');
              },
              clearError(field) {
                  delete this.clientErrors[field];
                  this.errorSummary = Object.values(this.clientErrors);
              },
              validateAndSubmit(event) {
                  const errors = {};
                  const form = event.target;
                  let firstTargetId = null;

                  const nameEl = form.querySelector('[name=customer_name]');
                  if (!nameEl || !nameEl.value.trim()) {
                      errors.customer_name = 'Nama Lengkap Sesuai KTP belum diisi.';
                      firstTargetId = firstTargetId || 'field_customer_name';
                  }

                  const emailEl = form.querySelector('[name=customer_email]');
                  const emailVal = emailEl ? emailEl.value.trim() : '';
                  if (!emailVal) {
                      errors.customer_email = 'Email Aktif belum diisi.';
                      firstTargetId = firstTargetId || 'field_customer_email';
                  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                      errors.customer_email = 'Format Email Aktif tidak valid.';
                      firstTargetId = firstTargetId || 'field_customer_email';
                  }

                  const phoneEl = form.querySelector('[name=customer_phone]');
                  if (!phoneEl || !phoneEl.value.trim()) {
                      errors.customer_phone = 'No. WhatsApp / HP Aktif belum diisi.';
                      firstTargetId = firstTargetId || 'field_customer_phone';
                  }

                  if (this.method === 'delivery') {
                      const distVal = parseFloat(this.deliveryDistance);
                      if (!this.deliveryDistance || isNaN(distVal) || distVal <= 0) {
                          errors.delivery_distance = 'Perkiraan Jarak Pengantaran belum diisi (harus lebih dari 0 km).';
                          firstTargetId = firstTargetId || 'field_delivery_distance';
                      }

                      const addrEl = form.querySelector('[name=delivery_address]');
                      if (!addrEl || !addrEl.value.trim()) {
                          errors.delivery_address = 'Alamat Lengkap Pengantaran belum diisi.';
                          firstTargetId = firstTargetId || 'field_delivery_address';
                      }
                  }

                  const fileEl = document.getElementById('id_card_file');
                  if (!fileEl || !fileEl.files || fileEl.files.length === 0) {
                      errors.id_card_file = 'Foto Identitas Jaminan (KTP / KTM / SIM) belum diunggah.';
                      firstTargetId = firstTargetId || 'idCardSection';
                  } else {
                      const f = fileEl.files[0];
                      if (f.size > 3 * 1024 * 1024) {
                          errors.id_card_file = 'Ukuran foto KTP / KTM / SIM maksimal 3MB.';
                          firstTargetId = firstTargetId || 'idCardSection';
                      }
                  }

                  const termsEl = document.getElementById('termsAgreement');
                  if (!termsEl || !termsEl.checked) {
                      errors.terms = 'Anda belum mencentang persetujuan ketentuan penyewaan.';
                      firstTargetId = firstTargetId || 'field_terms';
                  }

                  this.clientErrors = errors;
                  this.errorSummary = Object.values(errors);

                  if (this.errorSummary.length > 0) {
                      event.preventDefault();
                      this.$nextTick(() => {
                          const target = document.getElementById(firstTargetId);
                          if (target) {
                              target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                          }
                      });
                  }
              }
          }">
        @csrf

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm" role="alert">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-lg mt-0.5"></i>
                    <div class="flex-1 text-xs sm:text-sm">
                        <p class="font-bold mb-1">Mohon lengkapi bagian yang belum diisi:</p>
                        <ul class="list-disc list-inside space-y-0.5 font-medium">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div x-show="errorSummary.length > 0" x-cloak class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-300 text-rose-800 shadow-sm" role="alert">
            <div class="flex items-start gap-3">
                <i class="fa-solid fa-triangle-exclamation text-rose-600 text-lg mt-0.5"></i>
                <div class="flex-1 text-xs sm:text-sm">
                    <p class="font-bold mb-1">Data penyewaan belum lengkap. Mohon lengkapi bagian berikut:</p>
                    <ul class="list-disc list-inside space-y-0.5 font-medium">
                        <template x-for="(msg, idx) in errorSummary" :key="idx">
                            <li x-text="msg"></li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left: Customer Form & ID Upload & Loyalty Points -->
            <div class="lg:col-span-7 space-y-6">
                
                <!-- GUEST VS MEMBER BENEFIT BANNER -->
                @if($user)
                    <!-- Logged In Member Card -->
                    <div class="p-4 sm:p-5 rounded-3xl bg-gradient-to-r from-pink-50 via-rose-50 to-pink-100/70 border border-pink-200/90 text-stone-800 shadow-xs space-y-3">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-pink-500 to-rose-600 text-white flex items-center justify-center text-lg shadow-sm">
                                    <i class="fa-solid fa-gem"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="inline-block px-2 py-0.5 rounded-full bg-pink-200/80 text-pink-800 text-[10px] font-extrabold uppercase tracking-wider">Member Pikniverse</span>
                                    </div>
                                    <h4 class="font-bold text-sm sm:text-base text-stone-900 leading-tight mt-0.5">{{ $user->name }}</h4>
                                </div>
                            </div>
                            <div class="text-right bg-white/80 backdrop-blur-sm px-3.5 py-1.5 rounded-2xl border border-pink-200/60 shadow-2xs">
                                <span class="text-[9px] font-bold uppercase tracking-wider text-pink-600 block">Saldo Poin Anda</span>
                                <span class="text-lg sm:text-xl font-black text-pink-600">{{ $userPoints }} <span class="text-xs font-semibold">Poin</span></span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs pt-2 border-t border-pink-200/80 text-pink-950 flex-wrap gap-2">
                            <span class="flex items-center gap-1.5 font-semibold text-xs">
                                <i class="fa-solid fa-circle-check text-emerald-600"></i> Bonus Pesanan Ini:
                            </span>
                            <span class="font-extrabold text-emerald-800 bg-emerald-100/80 border border-emerald-200 px-2.5 py-0.5 rounded-full text-[11px] shadow-2xs">
                                +2 Poin Reward Otomatis
                            </span>
                        </div>
                    </div>
                @else
                    <!-- Guest Customer Banner -->
                    <div class="p-4 sm:p-5 rounded-3xl bg-gradient-to-r from-amber-50 via-pink-50 to-rose-50 border border-pink-200 text-stone-800 shadow-xs space-y-2">
                        <div class="flex items-start justify-between flex-wrap gap-3">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-pink-500 text-white flex items-center justify-center text-base shrink-0 shadow-xs mt-0.5">
                                    <i class="fa-solid fa-gift"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-xs sm:text-sm text-stone-900">
                                        Bisa Pesan Tanpa Akun (Tamu) atau Buat Akun untuk Poin Reward!
                                    </p>
                                    <p class="text-[11px] text-stone-600 leading-relaxed mt-0.5">
                                        Anda bebas memesan langsung tanpa membuat akun. Namun jika mendaftar/login, setiap 1x pemesanan akan mendapatkan <strong>+2 Poin</strong> (20 Poin = Paket A Gratis, 60 Poin = Paket B Gratis).
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 pt-1 sm:pt-0 shrink-0 ml-auto sm:ml-0">
                                <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-xl bg-white border border-pink-300 text-pink-700 hover:bg-pink-100 font-bold text-xs transition-all shadow-2xs">
                                    Masuk
                                </a>
                                <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-xl bg-pink-500 hover:bg-pink-600 text-white font-bold text-xs transition-all shadow-2xs">
                                    Daftar Akun
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Data Penyewa Card -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-sm space-y-4">
                    <h3 class="font-serif text-lg font-bold text-stone-900 flex items-center gap-2">
                        <i class="fa-solid fa-user-check text-brand-500"></i>
                        <span>Informasi Identitas Penyewa</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2" id="field_customer_name">
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Nama Lengkap Sesuai KTP *</label>
                            <input type="text" name="customer_name" required @input="clearError('customer_name')"
                                   value="{{ old('customer_name', $user->name ?? '') }}"
                                   :class="clientErrors.customer_name ? 'border-rose-500 bg-rose-50/40 ring-2 ring-rose-200' : 'border-stone-300'"
                                   class="w-full px-4 py-2.5 rounded-xl border focus:ring-2 focus:ring-brand-500 text-sm"
                                   placeholder="Contoh: Dian Saraswati">
                            <p x-show="clientErrors.customer_name" x-cloak class="text-rose-600 text-xs font-semibold flex items-center gap-1.5 mt-1">
                                <i class="fa-solid fa-circle-exclamation"></i> <span x-text="clientErrors.customer_name"></span>
                            </p>
                            @error('customer_name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div id="field_customer_email">
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Email Aktif *</label>
                            <input type="email" name="customer_email" required @input="clearError('customer_email')"
                                   value="{{ old('customer_email', $user->email ?? '') }}"
                                   :class="clientErrors.customer_email ? 'border-rose-500 bg-rose-50/40 ring-2 ring-rose-200' : 'border-stone-300'"
                                   class="w-full px-4 py-2.5 rounded-xl border focus:ring-2 focus:ring-brand-500 text-sm"
                                   placeholder="nama@email.com">
                            <p x-show="clientErrors.customer_email" x-cloak class="text-rose-600 text-xs font-semibold flex items-center gap-1.5 mt-1">
                                <i class="fa-solid fa-circle-exclamation"></i> <span x-text="clientErrors.customer_email"></span>
                            </p>
                            @error('customer_email') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div id="field_customer_phone">
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">No. WhatsApp / HP Aktif *</label>
                            <input type="tel" name="customer_phone" required @input="clearError('customer_phone')"
                                   value="{{ old('customer_phone', $user->phone ?? '') }}"
                                   :class="clientErrors.customer_phone ? 'border-rose-500 bg-rose-50/40 ring-2 ring-rose-200' : 'border-stone-300'"
                                   class="w-full px-4 py-2.5 rounded-xl border focus:ring-2 focus:ring-brand-500 text-sm"
                                   placeholder="081234567890">
                            <p x-show="clientErrors.customer_phone" x-cloak class="text-rose-600 text-xs font-semibold flex items-center gap-1.5 mt-1">
                                <i class="fa-solid fa-circle-exclamation"></i> <span x-text="clientErrors.customer_phone"></span>
                            </p>
                            @error('customer_phone') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- POINT REDEMPTION CARD (KHUSUS MEMBER LOGGED-IN) -->
                @if($user)
                    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-sm space-y-4">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <h3 class="font-serif text-lg font-bold text-stone-900 flex items-center gap-2">
                                <i class="fa-solid fa-gift text-pink-500"></i>
                                <span>Tukarkan Poin Reward dengan Paket Gratis</span>
                            </h3>
                            <span class="text-xs font-bold text-pink-700 bg-pink-50 border border-pink-200 px-3 py-1 rounded-full shadow-2xs">
                                Saldo: {{ $userPoints }} Poin
                            </span>
                        </div>

                        <p class="text-xs text-stone-500">
                            Kumpulkan poin setiap pemesanan: <strong>1x pesan = 2 poin</strong>. Tukar 20 poin untuk Paket A gratis, atau 60 poin untuk Paket B gratis!
                        </p>

                        <div class="space-y-3 pt-1">
                            <!-- Opsi 1: Tidak Menukarkan Poin -->
                            <label class="p-3.5 rounded-2xl border-2 cursor-pointer transition-all flex items-center justify-between"
                                   :class="redeemReward === 'none' ? 'border-brand-500 bg-brand-50/40 shadow-xs' : 'border-stone-200 hover:border-stone-300'">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="redeem_reward" value="none" x-model="redeemReward" class="text-pink-600 focus:ring-pink-500">
                                    <div>
                                        <span class="font-bold text-xs sm:text-sm text-stone-800">Simpan Poin Saya (Tidak Menukar Kali Ini)</span>
                                        <p class="text-[11px] text-stone-500">Poin Anda akan tetap tersimpan aman untuk pesanan berikutnya.</p>
                                    </div>
                                </div>
                            </label>

                            <!-- Opsi 2: Tukar 20 Poin -> Gratis Paket A -->
                            <label class="p-3.5 rounded-2xl border-2 transition-all flex items-center justify-between"
                                   :class="[
                                       {{ $userPoints < 20 ? 'true' : 'false' }} ? 'opacity-60 bg-stone-50 border-stone-200 cursor-not-allowed' : 'cursor-pointer',
                                       redeemReward === 'paket-a' ? 'border-pink-500 bg-pink-50/70 shadow-xs ring-2 ring-pink-300' : 'border-stone-200 hover:border-pink-300'
                                   ]">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="redeem_reward" value="paket-a" x-model="redeemReward"
                                           {{ $userPoints < 20 ? 'disabled' : '' }} class="text-pink-600 focus:ring-pink-500">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-bold text-xs sm:text-sm text-stone-900">Tukar 20 Poin: Gratis Paket A</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-pink-500 text-white uppercase shadow-2xs">GRATIS</span>
                                        </div>
                                        <p class="text-[11px] text-stone-500 mt-0.5">
                                            Tikar piknik, vas bunga, keranjang buah/snack & rak 3 susun kue. 
                                            <strong class="text-pink-600">(Potongan Hemat: {{ 'Rp ' . number_format(($packageA->price_per_day ?? 28000) * $durationDays, 0, ',', '.') }})</strong>
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 pl-2">
                                    <span class="text-xs font-black {{ $userPoints >= 20 ? 'text-pink-600' : 'text-stone-400' }}">20 Pts</span>
                                    @if($userPoints < 20)
                                        <p class="text-[10px] text-rose-500 font-bold">(Kurang {{ 20 - $userPoints }} Pts)</p>
                                    @else
                                        <p class="text-[10px] text-emerald-600 font-bold"><i class="fa-solid fa-check"></i> Siap Klaim</p>
                                    @endif
                                </div>
                            </label>

                            <!-- Opsi 3: Tukar 60 Poin -> Gratis Paket B -->
                            <label class="p-3.5 rounded-2xl border-2 transition-all flex items-center justify-between"
                                   :class="[
                                       {{ $userPoints < 60 ? 'true' : 'false' }} ? 'opacity-60 bg-stone-50 border-stone-200 cursor-not-allowed' : 'cursor-pointer',
                                       redeemReward === 'paket-b' ? 'border-pink-500 bg-pink-50/70 shadow-xs ring-2 ring-pink-300' : 'border-stone-200 hover:border-pink-300'
                                   ]">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="redeem_reward" value="paket-b" x-model="redeemReward"
                                           {{ $userPoints < 60 ? 'disabled' : '' }} class="text-pink-600 focus:ring-pink-500">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-bold text-xs sm:text-sm text-stone-900">Tukar 60 Poin: Gratis Paket B</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-pink-500 text-white uppercase shadow-2xs">GRATIS</span>
                                        </div>
                                        <p class="text-[11px] text-stone-500 mt-0.5">
                                            Paket Kencan Elegan: Tikar, keranjang mini bunga, piring, 2 gelas wine & placemat. 
                                            <strong class="text-pink-600">(Potongan Hemat: {{ 'Rp ' . number_format(($packageB->price_per_day ?? 45000) * $durationDays, 0, ',', '.') }})</strong>
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 pl-2">
                                    <span class="text-xs font-black {{ $userPoints >= 60 ? 'text-pink-600' : 'text-stone-400' }}">60 Pts</span>
                                    @if($userPoints < 60)
                                        <p class="text-[10px] text-rose-500 font-bold">(Kurang {{ 60 - $userPoints }} Pts)</p>
                                    @else
                                        <p class="text-[10px] text-emerald-600 font-bold"><i class="fa-solid fa-check"></i> Siap Klaim</p>
                                    @endif
                                </div>
                            </label>
                        </div>
                    </div>
                @endif

                <!-- Metode Serah Terima -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-sm space-y-4">
                    <h3 class="font-serif text-lg font-bold text-stone-900 flex items-center gap-2">
                        <i class="fa-solid fa-truck-ramp-box text-brand-500"></i>
                        <span>Metode Pengambilan / Serah Terima</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Option 1: Self Pickup -->
                        <label class="relative p-4 rounded-2xl border-2 cursor-pointer transition-all flex flex-col justify-between"
                               :class="method === 'self_pickup' ? 'border-brand-500 bg-brand-50/50' : 'border-stone-200 hover:border-stone-300'">
                            <input type="radio" name="pickup_method" value="self_pickup" x-model="method" @change="clearError('delivery_distance'); clearError('delivery_address')" class="sr-only">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-sm text-stone-900">Ambil Mandiri (Self-Pickup)</span>
                                    <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">GRATIS</span>
                                </div>
                                <p class="text-xs text-stone-500 mt-1">Ambil langsung di Pikniverse, Maros. Cek kondisi barang bersama admin.</p>
                            </div>
                            <span class="text-[10px] text-stone-400 mt-3 font-semibold"><i class="fa-solid fa-location-dot mr-1"></i> Pikniverse</span>
                        </label>

                        <!-- Option 2: Delivery -->
                        <label class="relative p-4 rounded-2xl border-2 cursor-pointer transition-all flex flex-col justify-between"
                               :class="method === 'delivery' ? 'border-brand-500 bg-brand-50/50' : 'border-stone-200 hover:border-stone-300'">
                            <input type="radio" name="pickup_method" value="delivery" x-model="method" class="sr-only">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-sm text-stone-900">Diantar ke Lokasi (Delivery)</span>
                                    <template x-if="deliveryFee > 0">
                                        <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md" x-text="'+' + formatRupiah(deliveryFee)"></span>
                                    </template>
                                    <template x-if="deliveryFee === 0">
                                        <span class="text-xs font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md">Sesuai Jarak (Km)</span>
                                    </template>
                                </div>
                                <p class="text-xs text-stone-500 mt-1">Diantar langsung ke lokasi taman / rumah penyewa (ongkir dihitung otomatis per km jarak antar).</p>
                            </div>
                            <span class="text-[10px] text-stone-400 mt-3 font-semibold"><i class="fa-solid fa-motorcycle mr-1"></i> Kurir Pikniverse</span>
                        </label>
                    </div>

                    <!-- Delivery Distance & Address (Conditional) -->
                    <div x-show="method === 'delivery'" x-cloak class="pt-3 border-t border-stone-100 space-y-4">
                        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                <div>
                                    <label class="block text-xs font-bold text-stone-800 uppercase tracking-wider">
                                        <i class="fa-solid fa-route text-brand-500 mr-1"></i> Perkiraan Jarak Pengantaran *
                                    </label>
                                    <p class="text-[11px] text-stone-500">Dihitung dari Pikniverse Maros ke titik lokasi Anda (Tarif: Rp 1.800 / km, >15 km: Rp 2.000 / km, Min. Rp 10.000)</p>
                                </div>
                                <div class="shrink-0 px-3 py-1.5 rounded-xl bg-white border border-amber-300 shadow-xs flex items-center gap-2">
                                    <span class="text-[10px] uppercase font-bold text-stone-400">Ongkir:</span>
                                    <span class="text-xs font-black text-brand-600" x-text="parsedDistance > 0 ? formatRupiah(deliveryFee) : 'Masukkan jarak'"></span>
                                </div>
                            </div>

                            <div class="relative" id="field_delivery_distance">
                                <input type="number" step="any" min="0" name="delivery_distance" 
                                       x-model="deliveryDistance" @input="clearError('delivery_distance')"
                                       :class="clientErrors.delivery_distance ? 'border-rose-500 bg-rose-50/40 ring-2 ring-rose-200' : 'border-amber-300 bg-white'"
                                       class="w-full px-4 py-2.5 rounded-xl border focus:ring-2 focus:ring-brand-500 text-sm font-semibold"
                                       placeholder="Ketik jarak dalam kilometer (Contoh: 7.5)">
                                <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-xs font-bold text-stone-400 pointer-events-none">KM</span>
                            </div>
                            <p x-show="clientErrors.delivery_distance" x-cloak class="text-rose-600 text-xs font-semibold flex items-center gap-1.5 mt-1">
                                <i class="fa-solid fa-circle-exclamation"></i> <span x-text="clientErrors.delivery_distance"></span>
                            </p>
                            @error('delivery_distance') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror

                            <!-- Quick preset buttons for popular Maros spots -->
                            <div class="space-y-1.5 pt-1">
                                <span class="text-[10px] font-bold text-stone-500 uppercase tracking-wider block">Pilihan Cepat Spot Populer di Maros:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    <button type="button" @click="setDistancePreset('3.5')"
                                            class="px-2.5 py-1 rounded-lg text-xs font-medium border transition-colors"
                                            :class="deliveryDistance == '3.5' ? 'bg-brand-600 text-white border-brand-600' : 'bg-white hover:bg-amber-100/70 border-stone-200 text-stone-700'">
                                        Taman Kota Maros (~3.5 km)
                                    </button>
                                    <button type="button" @click="setDistancePreset('7')"
                                            class="px-2.5 py-1 rounded-lg text-xs font-medium border transition-colors"
                                            :class="deliveryDistance == '7' ? 'bg-brand-600 text-white border-brand-600' : 'bg-white hover:bg-amber-100/70 border-stone-200 text-stone-700'">
                                        Grand Mall Batangase (~7 km)
                                    </button>
                                    <button type="button" @click="setDistancePreset('12')"
                                            class="px-2.5 py-1 rounded-lg text-xs font-medium border transition-colors"
                                            :class="deliveryDistance == '12' ? 'bg-brand-600 text-white border-brand-600' : 'bg-white hover:bg-amber-100/70 border-stone-200 text-stone-700'">
                                        Pantai Kuri Caddi (~12 km)
                                    </button>
                                    <button type="button" @click="setDistancePreset('15')"
                                            class="px-2.5 py-1 rounded-lg text-xs font-medium border transition-colors"
                                            :class="deliveryDistance == '15' ? 'bg-brand-600 text-white border-brand-600' : 'bg-white hover:bg-amber-100/70 border-stone-200 text-stone-700'">
                                        Taman Bantimurung (~15 km)
                                    </button>
                                    <button type="button" @click="setDistancePreset('18')"
                                            class="px-2.5 py-1 rounded-lg text-xs font-medium border transition-colors"
                                            :class="deliveryDistance == '18' ? 'bg-brand-600 text-white border-brand-600' : 'bg-white hover:bg-amber-100/70 border-stone-200 text-stone-700'">
                                        Rammang-Rammang (~18 km)
                                    </button>
                                    <button type="button" @click="setDistancePreset('20')"
                                            class="px-2.5 py-1 rounded-lg text-xs font-medium border transition-colors"
                                            :class="deliveryDistance == '20' ? 'bg-brand-600 text-white border-brand-600' : 'bg-white hover:bg-amber-100/70 border-stone-200 text-stone-700'">
                                        Leang-Leang (~20 km)
                                    </button>
                                    <button type="button" @click="setDistancePreset('28')"
                                            class="px-2.5 py-1 rounded-lg text-xs font-medium border transition-colors"
                                            :class="deliveryDistance == '28' ? 'bg-brand-600 text-white border-brand-600' : 'bg-white hover:bg-amber-100/70 border-stone-200 text-stone-700'">
                                        Sumpang Bita (Pangkep) (~28 km)
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="field_delivery_address">
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Alamat Lengkap Pengantaran *</label>
                            <textarea name="delivery_address" rows="2" @input="clearError('delivery_address')"
                                      :class="clientErrors.delivery_address ? 'border-rose-500 bg-rose-50/40 ring-2 ring-rose-200' : 'border-stone-300'"
                                      class="w-full px-4 py-2.5 rounded-xl border focus:ring-2 focus:ring-brand-500 text-sm"
                                      placeholder="Nama jalan, nomor rumah, nama taman, atau patokan lokasi...">{{ old('delivery_address') }}</textarea>
                            <p x-show="clientErrors.delivery_address" x-cloak class="text-rose-600 text-xs font-semibold flex items-center gap-1.5 mt-1">
                                <i class="fa-solid fa-circle-exclamation"></i> <span x-text="clientErrors.delivery_address"></span>
                            </p>
                            @error('delivery_address') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Opsi Pembayaran Awal (Deposit DP 50% vs Lunas) -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-sm space-y-4">
                    <h3 class="font-serif text-lg font-bold text-stone-900 flex items-center gap-2">
                        <i class="fa-solid fa-credit-card text-brand-500"></i>
                        <span>Pilihan Pembayaran Saat Booking</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="relative p-4 rounded-2xl border-2 cursor-pointer transition-all flex flex-col justify-between"
                               :class="paymentType === 'deposit' ? 'border-brand-500 bg-brand-50/50 shadow-sm' : 'border-stone-200 hover:border-stone-300'">
                            <input type="radio" name="payment_type" value="deposit" x-model="paymentType" class="sr-only">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-sm text-stone-900">Bayar Deposit (DP 50%)</span>
                                    <span class="text-[10px] font-bold text-brand-700 bg-brand-100 px-2 py-0.5 rounded-md">Paling Populer</span>
                                </div>
                                <p class="text-xs text-stone-500 mt-1">Bayar setengah harga sewa untuk mengunci jadwal. Sisa 50% dilunasi saat serah terima alat.</p>
                            </div>
                            <div class="mt-3 pt-2 border-t border-stone-100 flex items-baseline justify-between">
                                <span class="text-[10px] text-stone-400 font-semibold uppercase">Bayar Sekarang:</span>
                                <span class="text-sm font-black text-brand-600" x-text="formatRupiah(depositAmount + deliveryFee)"></span>
                            </div>
                        </label>

                        <label class="relative p-4 rounded-2xl border-2 cursor-pointer transition-all flex flex-col justify-between"
                               :class="paymentType === 'full' ? 'border-brand-500 bg-brand-50/50 shadow-sm' : 'border-stone-200 hover:border-stone-300'">
                            <input type="radio" name="payment_type" value="full" x-model="paymentType" class="sr-only">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-sm text-stone-900">Bayar Lunas (100%)</span>
                                    <span class="text-[10px] font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-md">Langsung Lunas</span>
                                </div>
                                <p class="text-xs text-stone-500 mt-1">Langsung lunasi seluruh biaya sewa. Tidak ada sisa tagihan saat serah terima alat.</p>
                            </div>
                            <div class="mt-3 pt-2 border-t border-stone-100 flex items-baseline justify-between">
                                <span class="text-[10px] text-stone-400 font-semibold uppercase">Bayar Sekarang:</span>
                                <span class="text-sm font-black text-brand-600" x-text="formatRupiah(totalOrder)"></span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Jaminan Identitas (Upload KTP/KTM/SIM - Syarat Wajib Sewa) -->
                <div id="idCardSection"
                     :class="clientErrors.id_card_file ? 'border-rose-400 ring-2 ring-rose-200' : 'border-stone-200'"
                     class="bg-white p-6 sm:p-8 rounded-3xl border shadow-sm space-y-4 transition-all">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <h3 class="font-serif text-lg font-bold text-stone-900 flex items-center gap-2">
                            <i class="fa-solid fa-id-card text-brand-500"></i>
                            <span>Unggah Identitas Jaminan Sewa *</span>
                        </h3>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-100 text-rose-800 border border-rose-200">
                            Wajib Diunggah
                        </span>
                    </div>

                    <p class="text-xs text-stone-600 leading-relaxed">
                        Sebagai jaminan keselamatan perlengkapan, <strong class="text-stone-900">penyewa wajib mengunggah foto kartu identitas asli</strong> (KTP / KTM Mahasiswa / SIM). Anda tidak dapat menyewa perlengkapan jika belum melampirkan foto identitas. Kartu fisik asli akan dicocokkan saat serah terima.
                    </p>

                    <div :class="clientErrors.id_card_file ? 'border-rose-500 bg-rose-50/50' : '@error('id_card_file') border-rose-400 bg-rose-50/30 @else border-stone-300 hover:border-brand-500 @enderror'"
                         class="border-2 border-dashed rounded-2xl p-6 text-center transition-colors">
                        <input type="file" name="id_card_file" id="id_card_file" accept="image/*" class="hidden" onchange="previewKtp(event)" @change="clearError('id_card_file')">
                        <label for="id_card_file" class="cursor-pointer space-y-2 block">
                            <div :class="clientErrors.id_card_file ? 'bg-rose-100 text-rose-600' : '@error('id_card_file') bg-rose-100 text-rose-500 @else bg-stone-100 text-stone-500 @enderror'"
                                 class="w-12 h-12 rounded-2xl mx-auto flex items-center justify-center text-xl">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>
                            <p class="text-xs font-bold text-stone-800">Klik untuk unggah foto KTP / KTM / SIM *</p>
                            <p class="text-[10px] text-stone-400">Format gambar JPG, JPEG, PNG (Maksimal 3MB)</p>
                        </label>
                        <div id="ktpPreviewContainer" class="hidden mt-4">
                            <img id="ktpPreview" src="#" alt="Preview KTP" class="max-h-48 mx-auto rounded-xl shadow-md border border-stone-200">
                            <p class="text-xs text-emerald-600 font-bold mt-2"><i class="fa-solid fa-circle-check"></i> Foto identitas berhasil dipilih</p>
                        </div>
                    </div>
                    <div x-show="clientErrors.id_card_file" x-cloak class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                        <span x-text="clientErrors.id_card_file"></span>
                    </div>
                    @error('id_card_file')
                        <p class="text-rose-600 text-xs font-semibold flex items-center gap-1.5 mt-1">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Catatan Tambahan -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-sm space-y-2">
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Catatan Khusus untuk Admin (Opsional)</label>
                    <textarea name="notes" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-brand-500 text-sm"
                              placeholder="Misal: Perkiraan jam tiba, permintaan warna tikar, dll...">{{ old('notes') }}</textarea>
                </div>

            </div>

            <!-- Right: Order Summary & Pricing Breakdown -->
            <div class="lg:col-span-5">
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-xl shadow-stone-200/40 space-y-6 sticky top-28">
                    <h3 class="font-serif text-xl font-bold text-stone-900">Rincian Reservasi</h3>

                    <!-- Dates -->
                    <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-100 text-xs space-y-1">
                        <div class="flex justify-between">
                            <span class="text-stone-500">Mulai:</span>
                            <span class="font-bold text-stone-800">{{ \Carbon\Carbon::parse($rentalDates['start_date'])->isoFormat('dddd, D MMMM Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-500">Selesai:</span>
                            <span class="font-bold text-stone-800">{{ \Carbon\Carbon::parse($rentalDates['end_date'])->isoFormat('dddd, D MMMM Y') }}</span>
                        </div>
                        <div class="flex justify-between pt-1 border-t border-stone-200/60 font-semibold text-brand-600">
                            <span>Total Durasi:</span>
                            <span>{{ $durationDays }} Hari (24 Jam)</span>
                        </div>
                    </div>

                    <!-- Items Summary -->
                    <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                        @foreach($cart as $cItem)
                            <div class="flex items-center justify-between text-xs py-1.5 border-b border-stone-100">
                                <div class="truncate pr-2">
                                    <p class="font-bold text-stone-800 truncate">{{ $cItem['name'] }}</p>
                                    <p class="text-[10px] text-stone-400">x{{ $cItem['quantity'] }} unit @ {{ $durationDays }} hari</p>
                                </div>
                                <span class="font-bold text-stone-900 shrink-0">
                                    Rp {{ number_format($cItem['price_per_day'] * $cItem['quantity'] * $durationDays, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pricing Breakdown -->
                    <div class="space-y-2 pt-2 border-t border-stone-200 text-xs">
                        <div class="flex justify-between text-stone-600">
                            <span>Subtotal Biaya Sewa:</span>
                            <span class="font-bold text-stone-800" x-text="formatRupiah(rawSubtotalRent)"></span>
                        </div>

                        <!-- Diskon Hadiah Poin Reward (Jika Dipilih) -->
                        <div class="flex justify-between items-center text-pink-600 font-bold bg-pink-50 p-2 rounded-xl border border-pink-200/80 animate-fade-in" x-show="pointDiscount > 0">
                            <span class="flex items-center gap-1.5">
                                <i class="fa-solid fa-gift text-pink-500"></i>
                                <span x-text="redeemReward === 'paket-a' ? 'Hadiah 20 Poin (Gratis Paket A):' : 'Hadiah 60 Poin (Gratis Paket B):'"></span>
                            </span>
                            <span x-text="'- ' + formatRupiah(pointDiscount)"></span>
                        </div>

                        <div class="flex justify-between text-stone-600" x-show="method === 'delivery'">
                            <span>Ongkos Pengantaran (<span x-text="parsedDistance > 0 ? (parsedDistance + ' km') : 'Perlu Input Jarak'"></span>):</span>
                            <span class="font-bold text-stone-800" x-text="deliveryFee > 0 ? formatRupiah(deliveryFee) : 'Rp 0'"></span>
                        </div>

                        <div class="flex justify-between text-stone-900 font-bold pt-1 border-t border-stone-100">
                            <span>Total Biaya Sewa:</span>
                            <span x-text="formatRupiah(totalOrder)"></span>
                        </div>

                        <!-- Info Deposit 50% -->
                        <div class="p-3 rounded-2xl bg-amber-50/80 border border-amber-200/90 space-y-1.5 mt-2">
                            <div class="flex justify-between text-amber-900 font-bold">
                                <span class="flex items-center gap-1">
                                    <i class="fa-solid fa-receipt text-amber-600"></i> Deposit (DP 50% Booking):
                                </span>
                                <span x-text="formatRupiah(depositAmount)"></span>
                            </div>
                            <div class="flex justify-between text-stone-600 text-[11px]" x-show="paymentType === 'deposit'">
                                <span>Sisa Pelunasan di Lokasi:</span>
                                <span class="font-bold text-stone-800" x-text="formatRupiah(remainingBalance)"></span>
                            </div>
                            <p class="text-[10px] text-amber-800 leading-tight">
                                *Deposit adalah uang muka 50% untuk mengunci jadwal sewa (bukan biaya tambahan). Jaminan sewa berupa identitas KTP/KTM asli.
                            </p>
                        </div>
                    </div>

                    <!-- Loyalty Reward Benefit Notice on Summary -->
                    @if($user)
                        <div class="p-2.5 rounded-2xl bg-gradient-to-r from-pink-50 to-rose-50 border border-pink-200 text-pink-900 text-xs flex items-center justify-between">
                            <span class="font-bold flex items-center gap-1.5">
                                <i class="fa-solid fa-gem text-pink-500"></i> Poin Didapat Pesanan Ini:
                            </span>
                            <span class="font-black text-pink-700 bg-white px-2.5 py-0.5 rounded-lg border border-pink-200 shadow-2xs">
                                +2 Poin Reward
                            </span>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-stone-200 flex justify-between items-baseline">
                        <div>
                            <span class="text-xs font-bold text-stone-500 uppercase block">Total Bayar Sekarang</span>
                            <span class="text-[10px] text-brand-600 font-semibold" x-text="paymentType === 'deposit' ? '(DP 50% Booking + Ongkir)' : '(Lunas Penuh)'"></span>
                        </div>
                        <span class="text-2xl font-black text-brand-600" x-text="formatRupiah(payNow)"></span>
                    </div>

                    <!-- Terms agreement -->
                    <div class="pt-2" id="field_terms">
                        <label class="flex items-start gap-2 cursor-pointer text-xs text-stone-600">
                            <input type="checkbox" id="termsAgreement" @change="clearError('terms')" class="mt-0.5 rounded text-brand-500 focus:ring-brand-400 border-stone-300">
                            <span>Saya menyetujui ketentuan penyewaan Pikniverse, menjaga kebersihan alat, dan bersedia menunjukkan kartu identitas resmi sebagai jaminan.</span>
                        </label>
                        <p x-show="clientErrors.terms" x-cloak class="text-rose-600 text-xs font-semibold flex items-center gap-1.5 mt-1.5">
                            <i class="fa-solid fa-circle-exclamation"></i> <span x-text="clientErrors.terms"></span>
                        </p>
                    </div>

                    <div x-show="errorSummary.length > 0" x-cloak class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                        <p class="font-bold flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-exclamation text-rose-600"></i> Bagian berikut belum dilengkapi:
                        </p>
                        <ul class="list-disc list-inside space-y-0.5">
                            <template x-for="(msg, idx) in errorSummary" :key="idx">
                                <li x-text="msg"></li>
                            </template>
                        </ul>
                    </div>

                    <button type="submit" 
                            class="w-full py-3.5 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-sm shadow-xs hover:shadow transition-all text-center flex items-center justify-center gap-2">
                        <i class="fa-solid fa-lock"></i>
                        <span>Lanjut ke Pembayaran QRIS / VA</span>
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    function previewKtp(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('ktpPreview').src = e.target.result;
                document.getElementById('ktpPreviewContainer').classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
