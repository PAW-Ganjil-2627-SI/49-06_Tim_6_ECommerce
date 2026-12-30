<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use App\Models\User;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    public function index()
    {
        $couriers = Courier::with('admin')
            ->withCount('services')
            // Tantangan A: data yang user_id-nya NULL (Belum ditentukan) ditaruh paling atas
            ->orderByRaw('CASE WHEN user_id IS NULL THEN 0 ELSE 1 END ASC')
            ->latest()
            ->get();

        return view('admin.couriers.index', compact('couriers'));
    }

    public function create()
    {
        $admins = User::where('role', 'admin')
            ->orderBy('name')
            ->get();

        return view('admin.couriers.create', compact('admins'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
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
        $courier->load(['admin', 'services']);

        return view('admin.couriers.show', compact('courier'));
    }

    public function edit(Courier $courier)
    {
        $admins = User::where('role', 'admin')
            ->orderBy('name')
            ->get();

        return view('admin.couriers.edit', compact('courier', 'admins'));
    }

    public function update(Request $request, Courier $courier)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:couriers,code,' . $courier->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        $courier->update($validated);

        return redirect()->route('admin.couriers.index')
            ->with('success', 'Kurir berhasil diperbarui.');
    }

    public function destroy(Courier $courier)
    {
        $courier->delete();

        return redirect()->route('admin.couriers.index')
            ->with('success', 'Kurir berhasil dihapus.');
    }
}  