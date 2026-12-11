<?php

namespace App\Http\Controllers;

use App\Models\ShippingRate;
use App\Models\ShippingService;
use App\Models\ShippingZone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShippingRateController extends Controller
{
    public function index()
    {
        $rates = ShippingRate::with([
            'service.courier',
            'zone',
        ])->latest()->get();

        return view('admin.shipping-rates.index', compact('rates'));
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

        return view('admin.shipping-rates.create', compact(
            'services',
            'zones'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_service_id' => ['required', 'exists:shipping_services,id'],
            'shipping_zone_id' => ['required', 'exists:shipping_zones,id'],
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
        $shippingRate->load(['service.courier', 'zone']);

        return view('admin.shipping-rates.show', compact('shippingRate'));
    }

    public function edit(ShippingRate $shippingRate)
    {
        $services = ShippingService::with('courier')
            ->orderBy('name')
            ->get();

        $zones = ShippingZone::orderBy('name')->get();

        return view('admin.shipping-rates.edit', compact(
            'shippingRate',
            'services',
            'zones'
        ));
    }

    public function update(Request $request, ShippingRate $shippingRate)
    {
        $validated = $request->validate([
            'shipping_service_id' => ['required', 'exists:shipping_services,id'],
            'shipping_zone_id' => ['required', 'exists:shipping_zones,id'],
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
