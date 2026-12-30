<?php

namespace App\Http\Controllers;

use App\Models\ShippingRate;
use App\Models\ShippingService;
use App\Models\ShippingZone;
use App\Models\Voucher;
use Illuminate\Http\Request;

class ShippingRateController extends Controller
{
    public function index(Request $request)
    {
        // Task B: Ambil daftar voucher untuk dropdown filter
        $vouchers = Voucher::orderBy('code')->get();

        // Query dasar dengan eager loading relasi (termasuk voucher)
        $query = ShippingRate::with([
            'service.courier',
            'zone',
            'voucher',
        ]);

        // Task B: Filter berdasarkan voucher_id jika dipilih
        if ($request->filled('voucher_id')) {
            if ($request->voucher_id === 'none') {
                $query->whereNull('voucher_id');
            } else {
                $query->where('voucher_id', $request->voucher_id);
            }
        }

        // Task A: Urutkan data yang belum punya voucher (NULL) di paling atas
        $rates = $query
            ->orderByRaw('voucher_id IS NOT NULL')
            ->latest()
            ->get();

        // Task C: Hitung jumlah shipping rate per voucher (termasuk yang 0)
        $countsByVoucher = ShippingRate::selectRaw('voucher_id, COUNT(*) as total')
            ->groupBy('voucher_id')
            ->pluck('total', 'voucher_id');

        $voucherSummary = $vouchers->map(function ($voucher) use ($countsByVoucher) {
            return [
                'code' => $voucher->code,
                'total' => $countsByVoucher[$voucher->id] ?? 0,
            ];
        });

        $unassignedCount = $countsByVoucher[null] ?? 0;

        return view('admin.shipping-rates.index', compact(
            'rates',
            'vouchers',
            'voucherSummary',
            'unassignedCount'
        ));
    }

    public function create()
    {
        $services = ShippingService::with('courier')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $zones = ShippingZone::where('is_active', true)
            ->orderBy('name')
            ->get();

        $vouchers = Voucher::orderBy('code')->get();

        return view('admin.shipping-rates.create', compact(
            'services',
            'zones',
            'vouchers'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_service_id' => ['required', 'exists:shipping_services,id'],
            'shipping_zone_id' => ['required', 'exists:shipping_zones,id'],
            'voucher_id' => ['nullable', 'exists:vouchers,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'estimated_days' => ['nullable', 'integer', 'min:1'],
        ]);

        $exists = ShippingRate::where(
            'shipping_service_id',
            $validated['shipping_service_id']
        )->where(
            'shipping_zone_id',
            $validated['shipping_zone_id']
        )->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'shipping_zone_id' => 'Tarif untuk layanan dan zona tersebut sudah tersedia.',
                ])
                ->withInput();
        }

        ShippingRate::create($validated);

        return redirect()->route('admin.shipping-rates.index')
            ->with('success', 'Tarif pengiriman berhasil ditambahkan.');
    }

    public function show(ShippingRate $shippingRate)
    {
        $shippingRate->load(['service.courier', 'zone', 'voucher']);

        return view('admin.shipping-rates.show', compact('shippingRate'));
    }

    public function edit(ShippingRate $shippingRate)
    {
        $services = ShippingService::with('courier')
            ->orderBy('name')
            ->get();

        $zones = ShippingZone::orderBy('name')->get();

        $vouchers = Voucher::orderBy('code')->get();

        return view('admin.shipping-rates.edit', compact(
            'shippingRate',
            'services',
            'zones',
            'vouchers'
        ));
    }

    public function update(Request $request, ShippingRate $shippingRate)
    {
        $validated = $request->validate([
            'shipping_service_id' => ['required', 'exists:shipping_services,id'],
            'shipping_zone_id' => ['required', 'exists:shipping_zones,id'],
            'voucher_id' => ['nullable', 'exists:vouchers,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'estimated_days' => ['nullable', 'integer', 'min:1'],
        ]);

        $exists = ShippingRate::where(
            'shipping_service_id',
            $validated['shipping_service_id']
        )->where(
            'shipping_zone_id',
            $validated['shipping_zone_id']
        )->where(
            'id',
            '!=',
            $shippingRate->id
        )->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'shipping_zone_id' => 'Tarif untuk layanan dan zona tersebut sudah tersedia.',
                ])
                ->withInput();
        }

        $shippingRate->update($validated);

        return redirect()->route('admin.shipping-rates.index')
            ->with('success', 'Tarif pengiriman berhasil diperbarui.');
    }

    public function destroy(ShippingRate $shippingRate)
    {
        $shippingRate->delete();

        return redirect()->route('admin.shipping-rates.index')
            ->with('success', 'Tarif pengiriman berhasil dihapus.');
    }
}