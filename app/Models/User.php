<?php

namespace App\Models;

use App\Models\CustomerAddress;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'jenis_kelamin', 'user_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // RELASI ALAMAT PELANGGAN
    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class);
    }

    // ADMIN VERIFIKATOR PELANGGAN
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // DAFTAR PELANGGAN YANG DIVERIFIKASI ADMIN
    public function verifiedCustomers(): HasMany
    {
        return $this->hasMany(User::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'pelanggan';
    }
}