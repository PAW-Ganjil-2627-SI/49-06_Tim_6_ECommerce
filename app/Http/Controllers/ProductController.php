<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Voucher;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // ======================================================
    // DAFTAR PRODUK
    // ======================================================

    public function index()
    {
        $products = Product::with([
            'brand',
            'variants',
            'voucher'
        ])
            ->latest()
            ->get();

        return view('admin.products.index', compact('products'));
    }

    // ======================================================
    // FORM TAMBAH PRODUK
    // ======================================================

    public function create()
    {
        $brands = Brand::orderBy('name')->get();

        $vouchers = Voucher::orderBy('name')->get();

        return view('admin.products.create', compact(
            'brands',
            'vouchers'
        ));
    }

    // ======================================================
    // SIMPAN PRODUK
    // ======================================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand_id' => ['nullable', 'exists:brands,id'],
            'voucher_id' => ['nullable', 'exists:vouchers,id'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'url', 'max:2048'],
            'weight_gram' => ['required', 'integer', 'min:0'],
            'length_cm' => ['nullable', 'numeric', 'min:0'],
            'width_cm' => ['nullable', 'numeric', 'min:0'],
            'height_cm' => ['nullable', 'numeric', 'min:0'],
        ]);

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // ======================================================
    // DETAIL PRODUK ADMIN
    // ======================================================

    public function show(Product $product)
    {
        $product->load([
            'brand',
            'variants',
            'voucher'
        ]);

        return view('admin.products.show', compact('product'));
    }

    // ======================================================
    // FORM EDIT PRODUK
    // ======================================================

    public function edit(Product $product)
    {
        $brands = Brand::orderBy('name')->get();

        // Tetap tampilkan semua voucher, termasuk yang tidak aktif
        $vouchers = Voucher::orderBy('name')->get();

        $product->load('voucher');

        return view('admin.products.edit', compact(
            'product',
            'brands',
            'vouchers'
        ));
    }

    // ======================================================
    // PERBARUI PRODUK
    // ======================================================

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'brand_id' => ['nullable', 'exists:brands,id'],
            'voucher_id' => ['nullable', 'exists:vouchers,id'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'url', 'max:2048'],
            'weight_gram' => ['required', 'integer', 'min:0'],
            'length_cm' => ['nullable', 'numeric', 'min:0'],
            'width_cm' => ['nullable', 'numeric', 'min:0'],
            'height_cm' => ['nullable', 'numeric', 'min:0'],
        ]);

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // ======================================================
    // HAPUS PRODUK
    // ======================================================

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}