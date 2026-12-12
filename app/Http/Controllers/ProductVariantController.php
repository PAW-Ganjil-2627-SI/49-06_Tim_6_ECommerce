<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductVariantController extends Controller
{
    // MENAMBAHKAN VARIAN
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:255', 'unique:product_variants,sku'],
            'color' => ['nullable', 'string', 'max:100'],
            'size' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $product->variants()->create($validated);

        return redirect()->route('admin.products.show', $product->id)
            ->with('success', 'Varian produk berhasil ditambahkan.');
    }

    // MEMPERBARUI VARIAN
    public function update(Request $request, Product $product, ProductVariant $variant)
    {
        abort_unless($variant->product_id === $product->id, 404);

        $validated = $request->validate([
            'sku' => [
                'required',
                'string',
                'max:255',
                Rule::unique('product_variants', 'sku')->ignore($variant->id),
            ],
            'color' => ['nullable', 'string', 'max:100'],
            'size' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $variant->update($validated);

        return redirect()->route('admin.products.show', $product->id)
            ->with('success', 'Varian produk berhasil diperbarui.');
    }

    // MENGHAPUS VARIAN
    public function destroy(Product $product, ProductVariant $variant)
    {
        abort_unless($variant->product_id === $product->id, 404);

        $variant->delete();

        return redirect()->route('admin.products.show', $product->id)
            ->with('success', 'Varian produk berhasil dihapus.');
    }
}