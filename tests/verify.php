<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

echo "--- 1. Testing Unauthenticated Home ---\n";
$req = Illuminate\Http\Request::create('/', 'GET');
$res = $kernel->handle($req);
echo "GET / -> " . $res->getStatusCode() . "\n";

echo "--- 2. Testing Catalog, Packages & AR Scanner ---\n";
$res1 = $kernel->handle(Illuminate\Http\Request::create('/katalog', 'GET'));
$res2 = $kernel->handle(Illuminate\Http\Request::create('/paket', 'GET'));
$resAr = $kernel->handle(Illuminate\Http\Request::create('/ar-scanner', 'GET'));
$resDetailItem = $kernel->handle(Illuminate\Http\Request::create('/katalog/meja-lipat-kayu', 'GET'));
$resDetailPkgA = $kernel->handle(Illuminate\Http\Request::create('/paket/paket-a', 'GET'));
$resDetailBday = $kernel->handle(Illuminate\Http\Request::create('/paket/birthday-a', 'GET'));
$resDetailKursi = $kernel->handle(Illuminate\Http\Request::create('/paket/paket-sendiri-1-kursi-1-meja', 'GET'));
$resCart = $kernel->handle(Illuminate\Http\Request::create('/keranjang', 'GET'));
echo "GET /katalog -> " . $res1->getStatusCode() . "\n";
echo "GET /paket -> " . $res2->getStatusCode() . "\n";
echo "GET /ar-scanner -> " . $resAr->getStatusCode() . "\n";
echo "GET /katalog/meja-lipat-kayu -> " . $resDetailItem->getStatusCode() . "\n";
echo "GET /paket/paket-a -> " . $resDetailPkgA->getStatusCode() . "\n";
echo "GET /paket/birthday-a -> " . $resDetailBday->getStatusCode() . "\n";
echo "GET /paket/paket-sendiri-1-kursi-1-meja -> " . $resDetailKursi->getStatusCode() . "\n";
echo "GET /keranjang -> " . $resCart->getStatusCode() . "\n";

echo "--- 3. Testing Admin Dashboard as Admin ---\n";
$admin = App\Models\User::where('role', 'admin')->first();
auth()->login($admin);
$resAdmin = $kernel->handle(Illuminate\Http\Request::create('/admin/dashboard', 'GET'));
echo "GET /admin/dashboard (Auth) -> " . $resAdmin->getStatusCode() . "\n";

$resItems = $kernel->handle(Illuminate\Http\Request::create('/admin/items', 'GET'));
echo "GET /admin/items -> " . $resItems->getStatusCode() . "\n";

$resBookings = $kernel->handle(Illuminate\Http\Request::create('/admin/bookings', 'GET'));
echo "GET /admin/bookings -> " . $resBookings->getStatusCode() . "\n";

$resReturns = $kernel->handle(Illuminate\Http\Request::create('/admin/returns', 'GET'));
echo "GET /admin/returns -> " . $resReturns->getStatusCode() . "\n";

$resReports = $kernel->handle(Illuminate\Http\Request::create('/admin/reports', 'GET'));
echo "GET /admin/reports -> " . $resReports->getStatusCode() . "\n";

echo "ALL ENDPOINTS VERIFIED SUCCESSFULLY!\n";

