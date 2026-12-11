<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourierController extends Controller
{
    public function index()
    {
        $couriers = Courier::withCount('services')
            ->latest()
            ->get();

        return view('admin.couriers.index', compact('couriers'));
    }

    public function create()
    {
        return view('admin.couriers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:couriers,name'],
            'code' => ['required', 'string', 'max:20', 'unique:couriers,code'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        Courier::create($validated);

        return redirect()->route('admin.couriers.index')
            ->with('success', 'Kurir berhasil ditambahkan.');
    }

    public function show(Courier $courier)
    {
        $courier->load('services.rates.zone');

        return view('admin.couriers.show', compact('courier'));
    }

    public function edit(Courier $courier)
    {
        return view('admin.couriers.edit', compact('courier'));
    }

    public function update(Request $request, Courier $courier)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('couriers', 'name')->ignore($courier->id)],
            'code' => ['required', 'string', 'max:20', Rule::unique('couriers', 'code')->ignore($courier->id)],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        $courier->update($validated);

        return redirect()->route('admin.couriers.index')
            ->with('success', 'Data kurir berhasil diperbarui.');
    }

    public function destroy(Courier $courier)
    {
        $courier->delete();

        return redirect()->route('admin.couriers.index')
            ->with('success', 'Kurir berhasil dihapus.');
    }
}