<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    use HasRoles {
        hasPermissionTo as private spatieHasPermissionTo;
    }

    /**
     * Izin yang belum terdaftar di DB tidak memicu error halaman; mengembalikan false
     * (selaras dengan checkPermissionTo di trait Spatie).
     *
     * @param  string|int|\Spatie\Permission\Contracts\Permission|\BackedEnum  $permission
     */
    public function hasPermissionTo($permission, $guardName = null): bool
    {
        try {
            return $this->spatieHasPermissionTo($permission, $guardName);
        } catch (PermissionDoesNotExist) {
            return false;
        }
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'profile_photo',
    ];

    public function getProfilePhotoUrlAttribute(): ?string
    {
        return $this->profile_photo ? asset('storage/' . $this->profile_photo) : null;
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function expenseRequests()
    {
        return $this->hasMany(ExpenseRequest::class);
    }

    /**
     * Nama peran (Spatie) yang boleh mentransfer dari POS Persembahan ke kas kecil.
     * Staf kantor dengan izin transaksi saja tidak termasuk — hanya admin, bendahara, gembala sidang.
     *
     * @var list<string>
     */
    public const ROLES_CAN_TRANSFER_KAS_KECIL_FROM_OFFERING = [
        'admin',
        'bendahara',
        'gembala-sidang',
    ];

    /**
     * Transfer dari Persembahan ke kas kecil: hanya untuk admin, bendahara, atau gembala sidang.
     */
    public function canTransferKasKecilFromOffering(): bool
    {
        return $this->hasAnyRole(self::ROLES_CAN_TRANSFER_KAS_KECIL_FROM_OFFERING);
    }

    /**
     * Ubah saldo awal yang sudah tercatat: admin atau bendahara.
     *
     * @var list<string>
     */
    public const ROLES_CAN_EDIT_INITIAL_BALANCE = [
        'admin',
        'bendahara',
    ];

    public function canEditInitialBalance(): bool
    {
        return $this->hasAnyRole(self::ROLES_CAN_EDIT_INITIAL_BALANCE);
    }
}
