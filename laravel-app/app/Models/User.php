<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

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
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relationships
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'cashier_id');
    }

    public function securityLogs()
    {
        return $this->hasMany(SecurityLog::class);
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is cashier
     */
    public function isCashier(): bool
    {
        return $this->role === 'kasir';
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    /**
     * Check password strength
     */
    public static function checkPasswordStrength(string $password): array
    {
        $strength = 0;
        $feedback = [];

        if (strlen($password) >= 8) {
            $strength += 20;
        } else {
            $feedback[] = 'Password should be at least 8 characters';
        }

        if (preg_match('/[a-z]/', $password)) {
            $strength += 20;
        } else {
            $feedback[] = 'Add lowercase letters';
        }

        if (preg_match('/[A-Z]/', $password)) {
            $strength += 20;
        } else {
            $feedback[] = 'Add uppercase letters';
        }

        if (preg_match('/[0-9]/', $password)) {
            $strength += 20;
        } else {
            $feedback[] = 'Add numbers';
        }

        if (preg_match('/[@$!%*?&]/', $password)) {
            $strength += 20;
        } else {
            $feedback[] = 'Add special characters (@$!%*?&)';
        }

        return [
            'strength' => $strength,
            'level' => $strength < 40 ? 'weak' : ($strength < 80 ? 'medium' : 'strong'),
            'feedback' => $feedback,
        ];
    }

    /**
     * Get user permissions based on role
     */
    public function getPermissions(): array
    {
        $permissions = [
            'admin' => [
                'view_dashboard',
                'view_audit_logs',
                'manage_users',
                'manage_products',
                'view_reports',
                'access_security',
                'access_pos',
                'access_membership',
            ],
            'kasir' => [
                'view_dashboard',
                'access_pos',
                'access_membership',
                'view_own_transactions',
            ],
        ];

        return $permissions[$this->role] ?? [];
    }

    /**
     * Check if user has permission
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->getPermissions());
    }
}
