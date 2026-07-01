<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecurityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'description',
        'ip_address',
        'user_agent',
        'severity',
        'module',
        'detected_attack',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'detected_attack' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Log a security event
     */
    public static function logEvent(
        string $action,
        string $description,
        string $severity = 'info',
        string $module = 'general',
        bool $detectedAttack = false
    ) {
        return self::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
            'severity' => $severity,
            'module' => $module,
            'detected_attack' => $detectedAttack,
        ]);
    }

    /**
     * Severity levels
     */
    public static function severities()
    {
        return ['info', 'warning', 'danger', 'critical'];
    }
}
