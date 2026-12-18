<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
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
        'name',
        'email',
        'password',
        'role',
        'kecamatan',
        'desa',
        'phone',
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

    /**
     * Check if user is Admin Desa Madani (main web admin).
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is Admin Desa Cantik (BPS).
     */
    public function isAdminBps(): bool
    {
        return in_array($this->role, ['admin_bps', 'bps_admin'], true);
    }

    /**
     * Check if user is an Operator Desa.
     */
    public function isOperatorDesa(): bool
    {
        return $this->role === 'operator_desa';
    }

    /**
     * Check if user is an Agent Desa (microlearning & LKE).
     */
    public function isAgentDesa(): bool
    {
        return in_array($this->role, ['agen_desa', 'agent_desa'], true);
    }

    /**
     * Check if user is scoped to a single DESCAN village (Operator Desa or Agent Desa).
     */
    public function isVillageScopedDescanRole(): bool
    {
        return $this->isOperatorDesa() || $this->isAgentDesa();
    }

    /**
     * Return normalized DESCAN village slug for this user.
     */
    public function desaSlug(): ?string
    {
        if (empty($this->desa)) {
            return null;
        }

        $raw = preg_replace('/^(desa|kelurahan|kel\.?)\s+/i', '', trim((string) $this->desa));
        $slug = strtolower(preg_replace('/[\s\-_]+/', '', (string) $raw));

        return $slug !== '' ? $slug : null;
    }
}
