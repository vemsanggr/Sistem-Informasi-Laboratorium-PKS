<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ANALIS_LAB = 'analis_lab';

    public const ROLE_ASISTEN_LAB = 'asisten_lab';

    public const ROLE_VIEWER = 'viewer';

    public const ROLE_ADMIN_IT = 'admin_it';

    public const ROLES = [
        self::ROLE_ANALIS_LAB,
        self::ROLE_ASISTEN_LAB,
        self::ROLE_VIEWER,
        self::ROLE_ADMIN_IT,
    ];

    public const ROLE_LABELS = [
        self::ROLE_ANALIS_LAB => 'Analis Lab',
        self::ROLE_ASISTEN_LAB => 'Asisten QC (Quality Control)',
        self::ROLE_VIEWER => 'Viewer (Manajemen/Proses)',
        self::ROLE_ADMIN_IT => 'Admin IT',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'role' => 'string',
        'is_active' => 'boolean',
    ];

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function createdCpoAnalyses(): HasMany
    {
        return $this->hasMany(AnalisisCpo::class, 'created_by');
    }

    public function createdKernelAnalyses(): HasMany
    {
        return $this->hasMany(AnalisisKernel::class, 'created_by');
    }

    public function createdOilLosses(): HasMany
    {
        return $this->hasMany(OilLoss::class, 'created_by');
    }

    public function createdKernelLosses(): HasMany
    {
        return $this->hasMany(KernelLoss::class, 'created_by');
    }
}
