# Product Requirements Document (PRD)

## Perancangan dan Pengembangan Sistem Informasi Penyewaan Perlengkapan Piknik pada Pikniverse

---

| Metadata Dokumen | Keterangan |
| :--- | :--- |
| **Judul Proyek** | Sistem Informasi Penyewaan Perlengkapan Piknik "Pikniverse" |
| **Versi Dokumen** | 1.0.0 |
| **Status** | Final / Siap Implementasi |
| **Target Platform** | Web Responsive (Mobile-First) |
| **Teknologi Target** | Laravel (PHP), MySQL, TailwindCSS / Bootstrap, Midtrans Payment Gateway |
| **Stakeholder** | Pemilik Pikniverse, Tim Operasional/Admin, Pelanggan (Penyewa) |
| **Konteks Proyek** | Tugas Rekayasa Perangkat Lunak Berorientasi Objek (RPLO) / Sistem Informasi Bisnis |

---

## 1. Ringkasan Eksekutif (Executive Summary)

**Pikniverse** adalah unit usaha penyedia jasa penyewaan perlengkapan piknik estetis, santai, dan rekreasi keluarga/komunitas (seperti tenda camping, tikar piknik estetis, keranjang rotan, meja lipat, peralatan memasak portabel, set cangkir/piring kayu, hingga dekorasi bohemian/vintage).

Saat ini, seluruh alur transaksi di Pikniverse masih beroperasi secara manual melalui chat media sosial (WhatsApp dan Instagram DM). Hal ini menimbulkan sejumlah permasalahan kritis:
1. **Double-booking:** Bentrok jadwal peminjaman barang akibat pencatatan manual yang tidak tersinkronisasi secara real-time.
2. **Friksi Pemesanan:** Pelanggan harus berulang kali menanyakan ketersediaan barang pada tanggal tertentu dan menunggu admin membalas.
3. **Risiko Kerusakan & Kehilangan Aset:** Belum ada sistem verifikasi identitas resmi, pengelolaan deposit jaminan, dan rekam jejak riwayat fisik barang secara digital.
4. **Inefisiensi Operasional:** Waktu admin tersita untuk menjawab pertanyaan berulang, merekap pembayaran, dan menghitung denda keterlambatan secara manual.

Proyek **Sistem Informasi Penyewaan Perlengkapan Piknik pada Pikniverse** bertujuan membangun platform berbasis web modern yang mendigitalisasi proses bisnis dari ujung ke ujung: mulai dari pengecekan ketersediaan kalender interaktif, pemesanan paket/satuan, pembayaran deposit digital, verifikasi KTP, hingga modul pengembalian dan laporan inventaris.

---

## 2. Visi dan Tujuan Produk (Vision & Product Goals)

### 2.1 Visi Produk
> *"Menjadi platform penyewaan perlengkapan rekreasi dan piknik terdepan yang memberikan pengalaman pemesanan yang cepat, estetis, transparan, dan terpercaya bagi pelanggan, serta menyediakan otomasi manajemen inventaris yang presisi bagi pengelola bisnis."*

### 2.2 Tujuan Bisnis (Business Goals)
- **Eliminasi Human-Error:** Menghilangkan kasus *double-booking* hingga 0% dengan sistem validasi jadwal berbasis waktu dan kuantitas stok otomatis.
- **Peningkatan Efisiensi Operasional:** Memangkas waktu pemrosesan pesanan dari rata-rata 30-45 menit (chat manual) menjadi kurang dari 5 menit (self-service booking).
- **Pengamanan Aset Usaha:** Menjamin keamanan barang sewaan melalui sistem verifikasi kartu identitas (KTP/KTM) dan deposit jaminan otomatis dengan alur *refund* terdata.
- **Peningkatan Konversi Penjualan:** Meningkatkan rasio konversi penyewaan dengan kemudahan pemilihan paket bundling (contoh: *Romantic Sunset Package*, *Family Gathering Set*).

### 2.3 Tujuan Pengguna (User Goals)
- Melihat ketersediaan barang secara transparan tanpa harus menunggu respon admin.
- Mengetahui rincian tarif sewa, biaya deposit, dan opsi pengiriman/pengambilan barang secara jelas di awal.
- Menyelesaikan pembayaran secara instan menggunakan metode *cashless* (QRIS, e-Wallet, Virtual Account).

---

## 3. Analisis Pengguna & Persona (User Personas)

| Atribut | Persona 1: Customer (Gen-Z / Mahasiswa) | Persona 2: Customer (Keluarga Muda) | Persona 3: Internal (Admin / Owner) |
| :--- | :--- | :--- | :--- |
| **Nama** | Dian Saraswati (22 tahun) | Budi Santoso (33 tahun) | Pengelola Pikniverse (29 tahun) |
| **Profil** | Mahasiswi aktif, sering piknik di taman kota untuk kebutuhan konten media sosial. | Karyawan swasta, ingin piknik akhir pekan bersama istri dan anak balitanya. | Pemilik dan penanggung jawab operasional Pikniverse. |
| **Tujuan** | Menyewa perlengkapan piknik yang estetik, hemat waktu, dan mudah dibayar via QRIS. | Menyewa set piknik praktis (paket komplit tenda + matras + alat makan) tanpa repot milih satuan. | Mengontrol stok barang masuk/keluar, memastikan barang kembali lengkap, dan merekap omzet bulanan. |
| **Pain Points** | Sebal kalau tanya barang di WA lama dibalas dan ternyata barang sudah habis; malas titip jaminan tunai. | Khawatir barang yang datang kotor/rusak; bingung cara ambil barang apakah bisa diantar. | Buku catatan sewa berantakan, sering lupa tagih denda keterlambatan, sulit pantau stok yang rusak. |

---

## 4. Ruang Lingkup Sistem (Scope of Work)

### 4.1 Dalam Lingkup (In-Scope)
1. **Aplikasi Web Responsif:** Akses optimal baik pada smartphone (mobile browser) maupun desktop.
2. **Katalog & Bundling:** Tampilan barang satuan (*ala carte*) dan paket hemat (*bundling package*).
3. **Kalender Booking Interaktif:** Pemilihan rentang tanggal sewa dengan pengecekan stok otomatis.
4. **Verifikasi Identitas & Jaminan:** Upload KTP/KTM dan pencatatan deposit jaminan sewa.
5. **Simulasi/Integrasi Pembayaran:** Pembayaran sewa + deposit melalui Payment Gateway (QRIS, VA) atau transfer manual terverifikasi.
6. **Alur Pengembalian & Denda:** Fitur inspeksi kondisi barang (baik/rusak/hilang), kalkulasi denda keterlambatan, dan pencairan *refund* deposit.
7. **Panel Admin:** CRUD produk, manajemen status reservasi, manajemen inventaris fisik, dan laporan keuangan/penyewaan.

### 4.2 Di Luar Lingkup (Out-of-Scope)
1. Aplikasi native Android (APK via Play Store) / iOS untuk rilis tahap pertama (fokus awal pada PWA / Web Responsif).
2. Sistem armada kurir mandiri dengan live tracking GPS (pengiriman menggunakan opsi *self-pickup* atau integrasi kurir instan pihak ketiga).
3. Pembelian barang permanen (sistem murni untuk skema penyewaan).

---

## 5. Kebutuhan Fungsional (Functional Requirements)

Kebutuhan fungsional diprioritaskan menggunakan metode **MoSCoW** (*Must Have, Should Have, Could Have, Won't Have*).

### 5.1 Modul Pelanggan (Customer-Facing)

| ID | Fitur | Deskripsi | Prioritas |
| :--- | :--- | :--- | :--- |
| **FR-C01** | Registrasi & Login | Pengguna dapat mendaftar akun menggunakan email/nama/password serta login ke sistem. | **Must Have** |
| **FR-C02** | Filter & Pencarian Katalog | Pengguna dapat mencari barang berdasarkan kategori (Tenda, Tikar, Dekorasi, Masak) dan paket hemat. | **Must Have** |
| **FR-C03** | Kalender Cek Ketersediaan | Pengguna memilih tanggal mulai dan tanggal selesai sewa; sistem otomatis memvalidasi sisa kuota stok. | **Must Have** |
| **FR-C04** | Detail Produk & Spesifikasi | Halaman detail menampilkan foto resolusi tinggi, ukuran/dimensi, bahan, harga sewa per hari, dan deposit DP 50% untuk booking. | **Must Have** |
| **FR-C05** | Keranjang & Kalkulasi Otomatis | Keranjang sewa menghitung total sewa `(Harga Sewa x Hari x Jumlah) + Ongkir (jika ada)`, serta menghitung nominal Deposit (DP 50% untuk konfirmasi booking) dan Sisa Pelunasan (50% saat serah terima). Deposit bukan biaya tambahan. | **Must Have** |
| **FR-C06** | Unggah Dokumen Jaminan | Pengguna wajib mengunggah foto kartu identitas (KTP/KTM/SIM) sebagai jaminan fisik sewa saat serah terima. | **Must Have** |
| **FR-C07** | Pilihan Metode Pengambilan | Pengguna memilih metode: Ambil Sendiri (*Self-Pickup*) di workshop Pikniverse atau Pengiriman (*Delivery*). | **Must Have** |
| **FR-C08** | Checkout & Pembayaran | Menghubungkan invoice pemesanan dengan opsi bayar Deposit (DP 50%) atau Pelunasan Penuh (100%) via gateway digital (QRIS, Bank Transfer). | **Must Have** |
| **FR-C09** | Riwayat Pesanan & Status | Pengguna dapat memantau status pesanan (*Menunggu Pembayaran*, *Dikonfirmasi*, *Sedang Digunakan*, *Selesai*). | **Must Have** |
| **FR-C10** | Konfirmasi Serah Terima & Sisa Pembayaran | Pelanggan dapat melihat rincian sisa pelunasan (50%) yang dibayarkan saat serah terima perlengkapan piknik. | **Should Have** |
| **FR-C11** | Ulasan & Rating | Pelanggan yang telah menyelesaikan sewa dapat memberikan rating bintang (1-5) dan review foto. | **Could Have** |

### 5.2 Modul Pengelola (Admin & Inventory Management)

| ID | Fitur | Deskripsi | Prioritas |
| :--- | :--- | :--- | :--- |
| **FR-A01** | Dashboard Analitik | Ringkasan statistik harian/bulanan: total omzet, total booking aktif, barang keluar hari ini, barang terlambat kembali. | **Must Have** |
| **FR-A02** | Manajemen Master Barang (CRUD) | Tambah, perbarui, dan nonaktifkan data barang, foto, jumlah total unit fisik, dan harga sewa. | **Must Have** |
| **FR-A03** | Manajemen Paket Bundling | Menggabungkan beberapa barang satuan ke dalam 1 paket harga hemat (misal: Paket Romantis = 1 Tenda + 1 Tikar Tartan + 2 Bantal + 1 Lampu Tumblr). | **Must Have** |
| **FR-A04** | Verifikasi Booking & Identitas | Admin memeriksa keabsahan foto identitas penyewa dan menyetujui/menolak pesanan sewa. | **Must Have** |
| **FR-A05** | Handover / Serah Terima Barang | Pencatatan serah terima saat barang diambil oleh pelanggan (*Check-Out Item*). | **Must Have** |
| **FR-A06** | Modul Pengembalian & Inspeksi | Form pengecekan kondisi barang saat kembali: status baik, kotor berat, rusak ringan, rusak fatal, atau hilang. | **Must Have** |
| **FR-A07** | Kalkulator Denda & Biaya Ganti | Sistem otomatis menghitung denda keterlambatan (per jam/hari) dan biaya penggantian kerusakan fisik yang memotong saldo deposit. | **Must Have** |
| **FR-A08** | Pemrosesan Refund Deposit | Konfirmasi pengembalian sisa deposit pelanggan (ditransfer kembali atau dipotong denda). | **Must Have** |
| **FR-A09** | Manajemen Stok & Perawatan | Mengubah status barang menjadi *"Under Maintenance / Sedang Dicuci"* sehingga tidak bisa disewa sementara. | **Should Have** |
| **FR-A10** | Manajemen Blacklist Pelanggan | Menandai akun penyewa bermasalah (pernah kabur/merusak barang) agar tidak bisa booking kembali. | **Should Have** |
| **FR-A11** | Laporan Keuangan & Cetak Invoice | Ekspor laporan transaksi penyewaan ke PDF/Excel dan cetak nota fisik/surat jalan serah terima barang. | **Should Have** |
| **FR-A12** | Integrasi Notifikasi WhatsApp | Mengirim pesan konfirmasi booking dan pengingat jadwal pengembalian otomatis via WhatsApp API. | **Could Have** |

---

## 6. Kebutuhan Non-Fungsional (Non-Functional Requirements)

| Kategori | Parameter | Spesifikasi & Batasan |
| :--- | :--- | :--- |
| **Performa (Performance)** | Waktu Respons | Waktu pemuatan halaman (*page load*) tidak lebih dari 2.5 detik pada koneksi 4G standar. |
| | Konkurensi | Mampu melayani sedikitnya 100 pengguna aktif simultan tanpa gangguan konsistensi data booking. |
| **Keamanan (Security)** | Enkripsi Data | Password di-hash menggunakan algoritma `Bcrypt` / `Argon2id`. |
| | Proteksi Identitas | Foto KTP/KTM disimpan dalam *private storage* yang hanya dapat diakses oleh admin terotorisasi. |
| | Keamanan Web | Dilengkapi proteksi terhadap CSRF (*Cross-Site Request Forgery*), XSS, dan SQL Injection (menggunakan ORM Eloquent Laravel). |
| **Ketersediaan (Availability)** | Reliabilitas | Sistem beroperasi 24/7 dengan target *uptime* 99.5%. |
| **Usabilitas (Usability)** | Antarmuka Pengguna | Desain berkonsep *Mobile-First*, mengusung palet warna hangat/earth-tone (sesuai citra piknik & alam), dengan navigasi maksimal 3 klik menuju checkout. |
| **Portabilitas & Skalabilitas** | Lingkungan | Kompatibel dengan semua browser modern (Google Chrome, Safari, Firefox, Edge). Basis data mudah dimigrasikan. |

---

## 7. Aturan Bisnis (Business Rules)

1. **BR-01 (Satuan Waktu Sewa):**
   - Perhitungan sewa berbasis harian (1 hari sewa = 24 jam dihitung sejak jam pengambilan yang disepakati, misalnya pukul 09.00 WIB s/d 09.00 WIB hari berikutnya).
2. **BR-02 (Deposit / Uang Muka DP 50% & Jaminan Identitas):**
   - Deposit pada Pikniverse adalah pembayaran uang muka (DP) sebesar 50% dari harga total sewa untuk mengunci jadwal pemesanan (*booking confirmation*), **bukan biaya tambahan/biaya jaminan tunai**.
   - Sisa pembayaran (50%) dilunasi saat serah terima barang (*pickup* / *delivery*). Pelanggan juga dapat memilih opsi bayar lunas (100%) langsung saat checkout.
   - Jaminan sewa berupa kartu identitas asli (KTP / KTM / SIM) yang diserahkan dan ditahan selama masa sewa, lalu dikembalikan utuh 100% setelah barang kembali lengkap dan baik.
3. **BR-03 (Toleransi & Denda Keterlambatan):**
   - Batas toleransi pengembalian adalah 1 jam (*grace period*).
   - Keterlambatan > 1 jam dikenakan denda keterlambatan sebesar 10% dari total sewa per jam, atau jika melebihi 6 jam dihitung sewa penuh 1 hari tambahan (otomatis memotong deposit).
4. **BR-04 (Ganti Rugi Kerusakan/Kehilangan):**
   - Noda membandel/kotor ekstrem: Biaya *laundry* (Rp20.000 - Rp40.000).
   - Rusak komponen/hilang: Dikenakan denda seharga unit pengganti sesuai katalog daftar harga aset Pikniverse.
5. **BR-05 (Kebijakan Pembatalan):**
   - Pembatalan > 2 hari sebelum tanggal sewa: Pengembalian dana 100%.
   - Pembatalan H-1: Pengembalian dana sewa 50%, deposit kembali 100%.
   - Pembatalan pada hari H (*No-Show*): Biaya sewa hangus, deposit kembali 100%.

---

## 8. Alur Pengguna & Bisnis (User Flow Diagram)

```mermaid
flowchart TD
    Start([Mulai: Pelanggan Buka Web]) --> PilihTanggal[Pilih Tanggal Mulai & Selesai Sewa]
    PilihTanggal --> CekStok{Sistem Cek Ketersediaan Stok}
    CekStok -- Stok Habis --> NotifHabis[Tampilkan Pesan Penuh / Pilih Tanggal Lain]
    NotifHabis --> PilihTanggal
    CekStok -- Stok Ada --> TampilKatalog[Tampilkan Barang & Paket Tersedia]
    
    TampilKatalog --> TambahKeranjang[Masukkan Barang/Paket ke Keranjang]
    TambahKeranjang --> HalamanCheckout[Masuk Halaman Checkout]
    HalamanCheckout --> InputData[Isi Alamat / Pilih Self-Pickup + Upload KTP]
    InputData --> Pembayaran[Lakukan Pembayaran Sewa + Deposit]
    
    Pembayaran --> VerifBayar{Konfirmasi Pembayaran}
    VerifBayar -- Gagal/Expired --> BatalBooking[Pesanan Dibatalkan Otomatis]
    VerifBayar -- Berhasil --> StokTerkunci[Stok Terkunci & Terbit Invoice Booking]
    
    StokTerkunci --> AmbilBarang[Hari-H: Serah Terima Barang & Cek Fisik Awal]
    AmbilBarang --> PakaiBarang[Masa Pemakaian Piknik]
    
    PakaiBarang --> KembalikanBarang[Pengembalian Barang ke Workshop]
    KembalikanBarang --> InspeksiAdmin{Inspeksi Kondisi & Waktu oleh Admin}
    
    InspeksiAdmin -- Tepat Waktu & Kondisi Baik --> RefundPenuh[Refund Deposit 100% ke Pelanggan]
    InspeksiAdmin -- Terlambat / Ada Kerusakan --> PotongDeposit[Hitung Denda & Potong dari Deposit]
    PotongDeposit --> SisaDeposit{Apakah Ada Sisa Deposit?}
    SisaDeposit -- Ada Sisa --> RefundSebagian[Kirim Sisa Deposit ke Pelanggan]
    SisaDeposit -- Deposit Kurang --> TagihKekurangan[Tagih Kekurangan Biaya Ganti Rugi]
    
    RefundPenuh --> Selesai([Pesanan Selesai])
    RefundSebagian --> Selesai
    TagihKekurangan --> Selesai
```

---

## 9. Pemetaan Use Case (Spesifikasi Berorientasi Objek / RPLO)

### 9.1 Daftar Aktor
1. **Pelanggan (Customer):** Pengguna eksternal yang mencari, menyewa, dan membayar perlengkapan piknik.
2. **Admin Operasional:** Pengelola internal yang memvalidasi identitas, menyerahkan barang, memeriksa kondisi barang kembali, dan memproses denda/refund.
3. **Pimpinan/Owner:** Mengakses laporan bisnis, analisis produk populer, dan laporan keuangan.
4. **Sistem / Payment Gateway:** Pihak ketiga pemroses pembayaran otomatis secara digital.

### 9.2 Matriks Use Case

| Kode UC | Nama Use Case | Aktor Utama | Deskripsi Singkat |
| :--- | :--- | :--- | :--- |
| **UC-01** | Registrasi & Otentikasi | Pelanggan, Admin | Pendaftaran akun baru, login, reset password, dan kelola profil. |
| **UC-02** | Cari & Cek Stok Kalender | Pelanggan | Memfilter barang berdasarkan ketersediaan tanggal dan kategori. |
| **UC-03** | Melakukan Booking & Checkout | Pelanggan | Memasukkan item ke keranjang, unggah jaminan KTP, dan memilih metode serah terima. |
| **UC-04** | Pembayaran Transaksi | Pelanggan, Payment Gateway | Memproses transaksi pembayaran sewa dan deposit. |
| **UC-05** | Manajemen Produk & Paket | Admin | Menambah/mengedit data barang, paket bundling, stok, dan tarif. |
| **UC-06** | Verifikasi & Handover Barang | Admin, Pelanggan | Menyetujui sewa dan melakukan serah terima fisik barang di workshop. |
| **UC-07** | Inspeksi & Pengembalian Deposit | Admin, Pelanggan | Mencatat status barang kembali, menghitung denda, dan mentransfer refund deposit. |
| **UC-08** | Mengelola Laporan Keuangan | Owner, Admin | Melihat grafik pendapatan, histori denda, dan barang paling sering disewa. |

---

## 10. Rancangan Arsitektur Data & Entitas Konseptual (Database Schema)

Sistem dirancang dengan arsitektur basis data relasional (*Relational Database Management System - MySQL*):

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : "membuat"
    USERS {
        bigint id PK
        string name
        string email
        string phone
        string password
        enum role "admin, customer, owner"
        string id_card_path
        boolean is_blacklisted
    }

    CATEGORIES ||--o{ ITEMS : "mengelompokkan"
    CATEGORIES {
        bigint id PK
        string name
        string slug
    }

    ITEMS ||--o{ PACKAGE_ITEMS : "termasuk dalam"
    ITEMS ||--o{ BOOKING_ITEMS : "dipesan dalam"
    ITEMS ||--o{ INVENTORY_LOGS : "memiliki riwayat"
    ITEMS {
        bigint id PK
        bigint category_id FK
        string name
        string slug
        text description
        decimal rent_price_per_day
        decimal deposit_price
        int total_stock
        int available_stock
        string condition "good, maintenance, damaged"
        string image_url
    }

    PACKAGES ||--o{ PACKAGE_ITEMS : "terdiri dari"
    PACKAGES ||--o{ BOOKING_PACKAGES : "dipesan dalam"
    PACKAGES {
        bigint id PK
        string name
        text description
        decimal package_price_per_day
        decimal package_deposit
        string image_url
    }

    PACKAGE_ITEMS {
        bigint id PK
        bigint package_id FK
        bigint item_id FK
        int quantity
    }

    BOOKINGS ||--o{ BOOKING_ITEMS : "memiliki item sewa"
    BOOKINGS ||--o{ BOOKING_PACKAGES : "memiliki paket sewa"
    BOOKINGS ||--|| PAYMENTS : "memiliki status bayar"
    BOOKINGS ||--|| RETURN_INSPECTIONS : "memiliki hasil inspeksi"
    BOOKINGS {
        bigint id PK
        string booking_code UK
        bigint user_id FK
        date start_date
        date end_date
        enum pickup_method "self_pickup, delivery"
        text delivery_address
        decimal subtotal_rent
        decimal total_deposit
        decimal grand_total
        enum status "pending, paid, active, returned, completed, cancelled"
    }

    PAYMENTS {
        bigint id PK
        bigint booking_id FK
        string payment_gateway_id
        string payment_type
        decimal amount
        enum payment_status "pending, settlement, expire, refunded"
    }

    RETURN_INSPECTIONS {
        bigint id PK
        bigint booking_id FK
        datetime returned_at
        int late_hours
        decimal late_penalty
        decimal damage_penalty
        text damage_notes
        decimal refund_deposit_amount
        enum refund_status "pending, processed"
    }
```

---

## 11. Desain Antarmuka Pengguna & Pedoman Desain (UI/UX Guidelines)

1. **Tema Visual (Look & Feel):**
   - Mengusung nuansa *Warm Aesthetic, Bohemian, & Nature Friendly*.
   - Warna Utama: *Warm Terracotta / Soft Brown* (`#C86D51`), *Sage Green* (`#606C38`), *Cream/Beige Background* (`#FEFAE0` / `#FAEDCD`).
2. **Navigasi Utama (Mobile & Desktop):**
   - **Header / Bottom Bar:** Home, Katalog, Cek Tanggal, Keranjang (dengan badge counter), Akun Saya.
3. **Widget Kalender Interaktif:**
   - Menampilkan kalender visual interaktif. Tanggal yang stoknya sudah habis otomatis berwarna abu-abu (*disabled/strikethrough*) sehingga pelanggan tidak dapat memilih tanggal tersebut.
4. **Transparansi Biaya:**
   - Di halaman keranjang, rincian biaya sewa dan biaya deposit jaminan dipisahkan secara tegas dengan label transparan (*"Deposit jaminan akan dikembalikan utuh setelah barang kembali"*).

---

## 12. Metrik Keberhasilan Produk (Success Metrics / KPIs)

| Metrik | Baseline (Sistem Manual) | Target (Setelah Sistem Aktif 3 Bulan) |
| :--- | :--- | :--- |
| **Kejadian Double-Booking** | Rata-rata 2-4 kasus / bulan | **0 Kasus (0%)** |
| **Waktu Tunggu Pemesanan** | 30 - 60 Menit via Chat WA | **< 3 Menit (Self-service)** |
| **Tingkat Adopsi Sistem** | 0% (100% via WhatsApp/DM) | **≥ 75% beralih menggunakan web** |
| **Retensi Pengembalian Deposit** | Sering tertunda 3-5 hari | **Selesai < 24 jam setelah inspeksi** |
| **Cart Completion Rate** | Tidak terukur | **≥ 65% dari keranjang berhasil checkout** |

---

## 13. Rencana Rilis & Timeline Pengembangan (Development Milestones)

| Tahap | Durasi | Sasaran & Deliverables |
| :--- | :--- | :--- |
| **Milestone 1: Analisis & Desain** | Minggu 1 - 2 | Finalisasi PRD, Desain Skema Database (ERD), Use Case Diagram & Wireframe UI. |
| **Milestone 2: Backend & Database** | Minggu 3 - 4 | Setup Project Laravel, Migrations & Model Eloquent, Autentikasi Pengguna, Modul Inventaris & Paket. |
| **Milestone 3: Logika Booking & Kalender** | Minggu 5 - 6 | Algoritma validasi bentrok tanggal & sisa stok, Keranjang Belanja, Upload KTP Jaminan. |
| **Milestone 4: Pembayaran & Inspeksi** | Minggu 7 - 8 | Integrasi Payment Gateway / QRIS, Dashboard Admin untuk Handover barang & Form Inspeksi Denda/Refund. |
| **Milestone 5: Pengujian & Peluncuran** | Minggu 9 - 10 | Pengujian Black-Box (UAT), Pengujian Beban (*Load Testing*), Migrasi Data Awal, dan Pelatihan Tim Pikniverse. |

---

## 14. Risiko dan Mitigasi (Risk & Mitigation)

| Risiko | Dampak | Peluang | Strategi Mitigasi |
| :--- | :--- | :--- | :--- |
| **Penyewa mengunggah KTP palsu / tidak jelas.** | Tinggi | Sedang | Wajibkan foto selfie dengan memegang KTP, serta verifikasi fisik ulang saat serah terima barang di tempat. |
| **Penyewa merusak barang dan biaya ganti lebih besar dari deposit.** | Tinggi | Rendah | Buat klausul perjanjian hukum bermaterai/digital di syarat & ketentuan sewa; data identitas tercatat untuk penuntutan ganti rugi. |
| **Keterlambatan pengembalian menghambat penyewa berikutnya.** | Sangat Tinggi | Sedang | Berikan jeda waktu sterilisasi (*buffer time* 3-4 jam) di sistem sebelum barang yang sama dapat disewa kembali oleh pengguna lain. |

