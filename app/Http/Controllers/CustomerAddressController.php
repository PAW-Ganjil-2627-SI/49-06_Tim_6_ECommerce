<?php

namespace App\Http\Controllers;

use App\Models\CustomerAddress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerAddressController extends Controller
{
    // MENAMPILKAN DAFTAR ALAMAT
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $addresses = $user->addresses()
            ->latest()
            ->get();

        return view('customer.addresses.index', compact('addresses'));
    }

    // FORM TAMBAH ALAMAT
    public function create()
    {
        return view('customer.addresses.create');
    }

    // MENYIMPAN ALAMAT BARU
    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'province' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:10'],
        ]);

        $addresses = $user->addresses();

        // Alamat pertama otomatis menjadi alamat utama
        $validated['is_default'] = !$addresses->exists();

        $addresses->create($validated);

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Alamat berhasil ditambahkan.');
    }

    // FORM EDIT ALAMAT
    public function edit(CustomerAddress $address)
    {
        abort_unless($address->user_id === Auth::id(), 403);

        return view('customer.addresses.edit', compact('address'));
    }

    // MEMPERBARUI ALAMAT
    public function update(Request $request, CustomerAddress $address)
    {
        abort_unless($address->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'province' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:10'],
        ]);

        $address->update($validated);

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Alamat berhasil diperbarui.');
    }

    // MENGHAPUS ALAMAT
    public function destroy(CustomerAddress $address)
    {
        abort_unless($address->user_id === Auth::id(), 403);

        /** @var User $user */
        $user = Auth::user();

        DB::transaction(function () use ($address, $user) {
            $wasDefault = $address->is_default;

            $address->delete();

            // Jika alamat utama dihapus, pilih alamat lainnya
            if ($wasDefault) {
                $nextAddress = $user->addresses()
                    ->oldest()
                    ->first();

                if ($nextAddress) {
                    $nextAddress->update([
                        'is_default' => true,
                    ]);
                }
            }
        });

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Alamat berhasil dihapus.');
    }

    // MENJADIKAN ALAMAT UTAMA
    public function setDefault(CustomerAddress $address)
    {
        abort_unless($address->user_id === Auth::id(), 403);

        /** @var User $user */
        $user = Auth::user();

        DB::transaction(function () use ($user, $address) {
            // Hilangkan status utama dari semua alamat milik pelanggan
            $user->addresses()->update([
                'is_default' => false,
            ]);

            // Jadikan alamat yang dipilih sebagai alamat utama
            $address->update([
                'is_default' => true,
            ]);
        });

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Alamat utama berhasil diperbarui.');
    }
}