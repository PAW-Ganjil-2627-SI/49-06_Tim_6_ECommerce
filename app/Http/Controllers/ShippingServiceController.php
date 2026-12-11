<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use App\Models\ShippingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShippingServiceController extends Controller
{
    public function index()
    {
        $services = ShippingService::with('courier')
            ->withCount('rates')
            ->latest()
            ->get();

        return view('admin.shipping-services.index', compact('services'));
    }

    public function create()
    {
        $couriers = Courier::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.shipping-services.create', compact('couriers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'courier_id' => ['required', 'exists:couriers,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string'],
            'estimated_days' => ['required', 'integer', 'min:1'],
            'is_active' => ['required', 'boolean'],
        ]);

        $exists = ShippingService::where('courier_id', $validated['courier_id'])
            ->where('code', $validated['code'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['code' => 'Kode layanan sudah digunakan oleh kurir tersebut.'])
                ->withInput();
        }

        ShippingService::create($validated);

        return redirect()->route('admin.shipping-services.index')
            ->with('success', 'Layanan pengiriman berhasil ditambahkan.');
    }

    public function show(ShippingService $shippingService)
    {
        $shippingService->load(['courier', 'rates.zone']);

        return view('admin.shipping-services.show', compact('shippingService'));
    }

    public function edit(ShippingService $shippingService)
    {
        $couriers = Courier::orderBy('name')->get();

        return view('admin.shipping-services.edit', compact(
            'shippingService',
            'couriers'
        ));
    }

    public function update(Request $request, ShippingService $shippingService)
    {
        $validated = $request->validate([
            'courier_id' => ['required', 'exists:couriers,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('shipping_services', 'code')
                    ->where('courier_id', $request->courier_id)
                    ->ignore($shippingService->id),
            ],
            'description' => ['nullable', 'string'],
            'estimated_days' => ['required', 'integer', 'min:1'],
            'is_active' => ['required', 'boolean'],
        ]);

        $shippingService->update($validated);

        return redirect()->route('admin.shipping-services.index')
            ->with('success', 'Layanan pengiriman berhasil diperbarui.');
    }

    public function destroy(ShippingService $shippingService)
    {
        $shippingService->delete();

        return redirect()->route('admin.shipping-services.index')
            ->with('success', 'Layanan pengiriman berhasil dihapus.');
    }
}