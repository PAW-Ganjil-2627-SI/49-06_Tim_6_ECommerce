<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CustomerController extends Controller
{
    // Memastikan hanya admin yang dapat mengakses manajemen pelanggan
    private function checkAdmin(): void
    {
        abort_unless(Auth::check() && Auth::user()->role === 'admin', 403);
    }

    // Menampilkan daftar pelanggan
    public function index()
    {
        $this->checkAdmin();

        $customers = User::where('role', 'pelanggan')
            ->withCount('addresses')
            ->latest()
            ->paginate(10);

        return view('admin.customers.index', compact('customers'));
    }

    // Menampilkan form tambah pelanggan
    public function create()
    {
        $this->checkAdmin();

        return view('admin.customers.create');
    }

    // Menyimpan pelanggan baru
    public function store(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Pilihan jenis kelamin tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'password' => $validated['password'],
            'role' => 'pelanggan',
        ]);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    // Menampilkan detail pelanggan beserta alamatnya
    public function show(User $customer)
    {
        $this->checkAdmin();

        abort_unless($customer->role === 'pelanggan', 404);

        $customer->load('addresses');

        return view('admin.customers.show', compact('customer'));
    }

    // Menampilkan form edit pelanggan
    public function edit(User $customer)
    {
        $this->checkAdmin();

        abort_unless($customer->role === 'pelanggan', 404);

        return view('admin.customers.edit', compact('customer'));
    }

    // Memperbarui data pelanggan
    public function update(Request $request, User $customer)
    {
        $this->checkAdmin();

        abort_unless($customer->role === 'pelanggan', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($customer->id),
            ],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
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
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Pilihan jenis kelamin tidak valid.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $customer->name = $validated['name'];
        $customer->email = $validated['email'];
        $customer->jenis_kelamin = $validated['jenis_kelamin'];

        // Password hanya diubah jika kolom diisi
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
        $this->checkAdmin();

        abort_unless($customer->role === 'pelanggan', 404);

        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}