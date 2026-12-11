<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    // Menampilkan daftar pelanggan
    public function index()
    {
        $customers = User::where('role', 'pelanggan')
            ->withCount('addresses')
            ->latest()
            ->get();

        return view('admin.customers.index', compact('customers'));
    }

    // Menampilkan form tambah pelanggan
    public function create()
    {
        return view('admin.customers.create');
    }

    // Menyimpan pelanggan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'pelanggan',
        ]);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    // Menampilkan detail pelanggan
    public function show(User $customer)
    {
        abort_unless(Auth::user()?->role === 'admin', 403);
        abort_unless($customer->role === 'pelanggan', 404);

        $customer->load('addresses');

        return view('admin.customers.show', compact('customer'));
    }

    // Menampilkan form edit pelanggan
    public function edit(User $customer)
    {
        abort_unless(Auth::user()?->role === 'admin', 403);
        abort_unless($customer->role === 'pelanggan', 404);

        return view('admin.customers.edit', compact('customer'));
    }

    // Memperbarui data pelanggan
    public function update(Request $request, User $customer)
    {
        abort_unless(Auth::user()?->role === 'admin', 403);
        abort_unless($customer->role === 'pelanggan', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $customer->id,
            ],
            'password' => [
                'nullable',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan pelanggan lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $customer->name = $validated['name'];
        $customer->email = $validated['email'];

        // Password hanya diperbarui jika diisi
        if (!empty($validated['password'])) {
            $customer->password = $validated['password'];
        }

        $customer->save();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    // Menghapus pelanggan
    public function destroy(User $customer)
    {
        // Memastikan hanya admin yang dapat menghapus
        abort_unless(Auth::user()?->role === 'admin', 403);

        // Memastikan akun yang dihapus adalah pelanggan
        abort_unless($customer->role === 'pelanggan', 404);

        // Menghapus pelanggan
        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
