<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail, FilamentUser, HasAvatar
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'phone',
        'avatar',
        'is_active',
        'email_verified_at',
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

    // Relasi
    public function otpVerification()
    {
        return $this->hasOne(OtpVerification::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function masyarakat()
    {
        return $this->hasOne(Masyarakat::class);
    }

    public function supir()
    {
        return $this->hasOne(Supir::class);
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'user_id');
    }

    public function pasiens()
    {
        return $this->hasMany(Pasien::class, 'user_id');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'user_id');
    }

    public function logAktivitas()
    {
        return $this->hasMany(LogAktivitas::class, 'user_id');
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'user_id');
    }

    // RBAC Helper methods
    public function hasRole(string|array $roles): bool
    {
        if (!$this->role) {
            return false;
        }

        if (is_array($roles)) {
            return in_array($this->role->name, $roles);
        }

        return $this->role->name === $roles;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isOperator(): bool
    {
        return $this->hasRole('operator');
    }

    public function isSupir(): bool
    {
        return $this->hasRole('supir');
    }

    public function isMasyarakat(): bool
    {
        return $this->hasRole('masyarakat');
    }

    public function isMitra(): bool
    {
        return $this->hasRole('mitra');
    }

    public function mitra()
    {
        return $this->hasOne(Mitra::class, 'user_id');
    }

    public function getRoleNameAttribute(): string
    {
        return $this->role?->name ?? 'unknown';
    }

    public function getRoleLabelAttribute(): string
    {
        return $this->role?->label ?? 'User';
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && file_exists(public_path('storage/' . $this->avatar))) {
            return asset('storage/' . $this->avatar);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=095e70&background=edf8fa&bold=true';
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($this->is_active === false) {
            return false;
        }

        return match ($panel->getId()) {
            'admin' => $this->isAdmin(),
            'operator' => $this->isOperator(),
            'mitra' => $this->isMitra(),
            default => false,
        };
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar_url;
    }

    /**
     * Cegah kegagalan SMTP memicu HTTP 500 saat notifikasi verifikasi dikirim.
     */
    public function sendEmailVerificationNotification(): void
    {
        if (! config('auth.otp_enabled', true)) {
            return;
        }

        try {
            parent::sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('SMTP gagal saat mengirim email verifikasi: ' . $e->getMessage());
        }
    }
}
