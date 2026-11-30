<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relasi notifikasi shipment milik pengguna
    public function shipmentNotifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    // Relasi riwayat aktivitas pengguna
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    // Memeriksa apakah pengguna adalah Administrator
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Memeriksa apakah pengguna adalah Logistics Operator
    public function isLogisticsOperator(): bool
    {
        return $this->role === 'logistics_operator';
    }

    // Memeriksa apakah pengguna adalah Customer
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    // Memeriksa apakah akun pengguna aktif
    public function isActive(): bool
    {
        return $this->is_active === true;
    }
}
