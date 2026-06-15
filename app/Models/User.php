<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nomor_induk',
        'name',
        'role_id',
        'kode_prodi',
        'email',
        'password',
        'status',
        'phone',
        'address',
        'profile_photo',
    ];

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

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'kode_prodi', 'kode_prodi');
    }

    public function jabatanProdi(): HasMany
    {
        return $this->hasMany(JabatanProdi::class);
    }

    public function pengajuan(): HasMany
    {
        return $this->hasMany(Pengajuan::class, 'nomor_induk', 'nomor_induk');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function hasRole(string|array $roles): bool
    {
        $roles = (array) $roles;

        return in_array($this->role?->name, $roles, true);
    }

    public function activeProdiCodesFor(string|array $jabatan): array
    {
        $jabatan = (array) $jabatan;

        if ($this->role?->name === 'manajer_operasional' && in_array('manajer_operasional', $jabatan, true)) {
            return ['IF', 'SI'];
        }

        return $this->jabatanProdi()
            ->whereIn('jabatan', $jabatan)
            ->where('status', 'aktif')
            ->whereNull('tanggal_selesai')
            ->pluck('kode_prodi')
            ->all();
    }
}
