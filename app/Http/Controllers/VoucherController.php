<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    // MENAMPILKAN DAFTAR VOUCHER
    public function index()
    {
        $vouchers = Voucher::latest()->get();

        return view('admin.vouchers.index', compact('vouchers'));
    }

    // FORM TAMBAH VOUCHER
    public function create()
    {
        return view('admin.vouchers.create');
    }

    // MENYIMPAN VOUCHER BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:vouchers,code'],
            'description' => ['nullable', 'string'],

            'discount_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'gt:0'],
            'min_purchase' => ['required', 'numeric', 'min:0'],
            'max_discount' => [
                'nullable',
                'required_if:discount_type,percentage',
                'numeric',
                'gt:0',
            ],

            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],

            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['required', 'boolean'],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $validated['usage_count'] = 0;

        Voucher::create($validated);

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil ditambahkan.');
    }

    // MENAMPILKAN DETAIL VOUCHER
    public function show(Voucher $voucher)
    {
        return view('admin.vouchers.show', compact('voucher'));
    }

    // FORM EDIT VOUCHER
    public function edit(Voucher $voucher)
    {
        return view('admin.vouchers.edit', compact('voucher'));
    }

    // MEMPERBARUI VOUCHER
    public function update(Request $request, Voucher $voucher)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('vouchers', 'code')->ignore($voucher->id),
            ],
            'description' => ['nullable', 'string'],

            'discount_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'gt:0'],
            'min_purchase' => ['required', 'numeric', 'min:0'],
            'max_discount' => [
                'nullable',
                'required_if:discount_type,percentage',
                'numeric',
                'gt:0',
            ],

            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],

            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['required', 'boolean'],
        ]);

        $validated['code'] = strtoupper($validated['code']);

        $voucher->update($validated);

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil diperbarui.');
    }

    // MENGHAPUS VOUCHER
    public function destroy(Voucher $voucher)
    {
        $voucher->delete();

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil dihapus.');
    }
}