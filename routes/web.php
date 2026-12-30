<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Controllers\CustomerAddressController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\ShippingServiceController;
use App\Http\Controllers\ShippingZoneController;
use App\Http\Controllers\ShippingRateController;
use App\Http\Controllers\VoucherController;

use App\Models\Product;
use App\Models\Brand;
use App\Models\Voucher;
use App\Models\User;
use App\Models\CustomerAddress;
use App\Models\Courier;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ======================================================
// HALAMAN UTAMA
// ======================================================

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('customer.dashboard');
    }

    return redirect()->route('login');
});

// ======================================================
// AUTENTIKASI
// ======================================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// ======================================================
// HALAMAN PELANGGAN
// ======================================================

Route::middleware('auth')->group(function () {

    // ==================================================
    // DASHBOARD PELANGGAN
    // ==================================================

    Route::get('/customer/dashboard', function () {

        $user = Auth::user();

        if (!$user || $user->role !== 'pelanggan') {
            abort(403, 'Kamu tidak memiliki akses ke halaman pelanggan.');
        }

        // Mengambil produk aktif beserta brand, varian, dan voucher
        $products = Product::with([
            'brand',
            'variants',
            'voucher'
        ])
            ->where('is_active', true)
            ->latest()
            ->get();

        // Mengambil semua brand
        $brands = Brand::orderBy('name')->get();

        // Mengambil voucher aktif
        $vouchers = Voucher::where('is_active', true)
            ->orderBy('starts_at')
            ->get();

        // Mengambil alamat utama pelanggan
        $defaultAddress = CustomerAddress::where('user_id', $user->id)
            ->where('is_default', true)
            ->first();

        // Mengambil kurir aktif beserta layanan pengiriman aktif
        $couriers = Courier::with([
            'services' => function ($query) {
                $query->where('is_active', true);
            }
        ])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('customer.dashboard', compact(
            'products',
            'brands',
            'vouchers',
            'defaultAddress',
            'couriers'
        ));
    })->name('customer.dashboard');


    // ==================================================
    // DETAIL PRODUK PELANGGAN
    // ==================================================

    Route::get('/customer/products/{product}', function (Product $product) {

        $user = Auth::user();

        if (!$user || $user->role !== 'pelanggan') {
            abort(403, 'Kamu tidak memiliki akses ke halaman pelanggan.');
        }

        abort_unless($product->is_active, 404);

        // Mengambil relasi produk termasuk voucher
        $product->load([
            'brand',
            'variants',
            'voucher'
        ]);

        return view('customer.products.show', compact('product'));
    })->name('customer.products.show');


    // ==================================================
    // VOUCHER PELANGGAN
    // ==================================================

    Route::get('/customer/vouchers', function () {

        $user = Auth::user();

        if (!$user || $user->role !== 'pelanggan') {
            abort(403, 'Kamu tidak memiliki akses ke halaman pelanggan.');
        }

        $vouchers = Voucher::where('is_active', true)
            ->orderBy('starts_at')
            ->get();

        return view('customer.vouchers.index', compact('vouchers'));
    })->name('customer.vouchers.index');


    // ==================================================
    // LOGOUT
    // ==================================================

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ==================================================
    // MANAJEMEN ALAMAT PELANGGAN
    // ==================================================

    Route::resource('customer/addresses', CustomerAddressController::class)
        ->names('customer.addresses')
        ->except(['show']);


    // Mengatur alamat utama
    Route::patch('/customer/addresses/{address}/default', [
        CustomerAddressController::class,
        'setDefault'
    ])->name('customer.addresses.default');
});

// ======================================================
// HALAMAN ADMIN
// ======================================================

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ==================================================
        // DASHBOARD ADMIN
        // ==================================================

        Route::get('/dashboard', function () {

            $user = Auth::user();

            if (!$user || $user->role !== 'admin') {
                abort(403, 'Kamu tidak memiliki akses ke halaman admin.');
            }

            return view('admin.dashboard', [
                'productCount' => Product::count(),
                'brandCount' => Brand::count(),
                'customerCount' => User::where('role', 'pelanggan')->count(),
                'voucherCount' => Voucher::count(),
            ]);
        })->name('dashboard');


        // ==================================================
        // MANAJEMEN BRAND
        // ==================================================

        Route::resource('brands', BrandController::class)
            ->except(['show']);


        // ==================================================
        // MANAJEMEN PRODUK
        // ==================================================

        Route::resource('products', ProductController::class);


        // Manajemen varian produk
        Route::post('/products/{product}/variants', [
            ProductVariantController::class,
            'store'
        ])->name('products.variants.store');

        Route::put('/products/{product}/variants/{variant}', [
            ProductVariantController::class,
            'update'
        ])->name('products.variants.update');

        Route::delete('/products/{product}/variants/{variant}', [
            ProductVariantController::class,
            'destroy'
        ])->name('products.variants.destroy');


        // ==================================================
        // MANAJEMEN PELANGGAN
        // ==================================================

        Route::get('/customers', [
            CustomerController::class,
            'index'
        ])->name('customers.index');

        Route::get('/customers/create', [
            CustomerController::class,
            'create'
        ])->name('customers.create');

        Route::post('/customers', [
            CustomerController::class,
            'store'
        ])->name('customers.store');

        Route::get('/customers/{customer}', [
            CustomerController::class,
            'show'
        ])->name('customers.show');

        Route::get('/customers/{customer}/edit', [
            CustomerController::class,
            'edit'
        ])->name('customers.edit');

        Route::put('/customers/{customer}', [
            CustomerController::class,
            'update'
        ])->name('customers.update');

        Route::delete('/customers/{customer}', [
            CustomerController::class,
            'destroy'
        ])->name('customers.destroy');


        // ==================================================
        // MANAJEMEN KURIR
        // ==================================================

        Route::resource('couriers', CourierController::class);


        // ==================================================
        // MANAJEMEN LAYANAN PENGIRIMAN
        // ==================================================

        Route::resource('shipping-services', ShippingServiceController::class);


        // ==================================================
        // MANAJEMEN ZONA PENGIRIMAN
        // ==================================================

        Route::resource('shipping-zones', ShippingZoneController::class);


        // ==================================================
        // MANAJEMEN TARIF PENGIRIMAN
        // ==================================================

        Route::resource('shipping-rates', ShippingRateController::class);


        // ==================================================
        // MANAJEMEN VOUCHER
        // ==================================================

        Route::resource('vouchers', VoucherController::class);
    });