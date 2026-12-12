<?php

namespace App\Http\Controllers;

use App\Models\ShippingZone;
use Illuminate\Http\Request;

class ShippingZoneController extends Controller
{
    public function index()
    {
        $zones = ShippingZone::withCount('rates')
            ->latest()
            ->get();

        return view('admin.shipping-zones.index', compact('zones'));
    }

    public function create()
    {
        return view('admin.shipping-zones.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        ShippingZone::create($validated);

        return redirect()->route('admin.shipping-zones.index')
            ->with('success', 'Zona pengiriman berhasil ditambahkan.');
    }

    public function show(ShippingZone $shippingZone)
    {
        $shippingZone->load('rates.service.courier');

        return view('admin.shipping-zones.show', compact('shippingZone'));
    }

    public function edit(ShippingZone $shippingZone)
    {
        return view('admin.shipping-zones.edit', compact('shippingZone'));
    }

    public function update(Request $request, ShippingZone $shippingZone)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        $shippingZone->update($validated);

        return redirect()->route('admin.shipping-zones.index')
            ->with('success', 'Zona pengiriman berhasil diperbarui.');
    }

    public function destroy(ShippingZone $shippingZone)
    {
        $shippingZone->delete();

        return redirect()->route('admin.shipping-zones.index')
            ->with('success', 'Zona pengiriman berhasil dihapus.');
    }
}
