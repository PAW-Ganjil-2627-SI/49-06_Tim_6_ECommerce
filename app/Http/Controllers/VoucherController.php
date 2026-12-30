<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    public function index(Request $request)
    {
        $mode = strtolower((string) $request->query('mode', 'a'));
        $brandId = $request->query('brand_id');

        // Tantangan C: hitung jumlah voucher per brand (termasuk yang 0)
        $brandCounts = Brand::withCount('vouchers')
            ->orderBy('name')
            ->get();

        // Daftar brand untuk dropdown filter (Tantangan B)
        $brands = $brandCounts;

        $query = Voucher::with('brand')
            ->when(
                $mode === 'b' && filled($brandId),
                fn ($q) => $q->where('brand_id', $brandId)
            );

        if ($mode === 'a') {
            // Tantangan A: yang belum ditentukan (brand_id NULL) di paling atas
            $query->orderByRaw('CASE WHEN brand_id IS NULL THEN 0 ELSE 1 END');
        }

        $vouchers = $query->latest()->get();

        return view('admin.vouchers.index', compact(
            'vouchers',
            'brands',
            'brandCounts',
            'brandId',
            'mode'
        ));
    }

    public function create()
    {
        $brands = Brand::orderBy('name')->get();

        return view('admin.vouchers.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $validated['code'] = strtoupper($validated['code']);
        $validated['usage_count'] = 0;

        Voucher::create($validated);

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil ditambahkan.');
    }

    public function show(Voucher $voucher)
    {
        $voucher->load('brand');

        return view('admin.vouchers.show', compact('voucher'));
    }

    public function edit(Voucher $voucher)
    {
        $brands = Brand::orderBy('name')->get();

        return view('admin.vouchers.edit', compact('voucher', 'brands'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $validated = $request->validate($this->rules($voucher->id));

        $validated['code'] = strtoupper($validated['code']);

        $voucher->update($validated);

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil diperbarui.');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil dihapus.');
    }

    private function rules(?int $ignoreId = null): array
    {
        $codeRule = Rule::unique('vouchers', 'code');
        if ($ignoreId !== null) {
            $codeRule = $codeRule->ignore($ignoreId);
        }

        return [
            'brand_id' => ['nullable', 'exists:brands,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'alpha_dash', $codeRule],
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
        ];
    }
}