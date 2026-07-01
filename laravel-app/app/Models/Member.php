<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nik',
        'phone',
        'email',
        'membership_package',
        'duration_months',
        'start_date',
        'end_date',
        'signature_path',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'duration_months' => 'integer',
    ];

    /**
     * Relationships
     */
    public function contract()
    {
        return $this->hasOne(Contract::class);
    }

    /**
     * Membership packages
     */
    public static function packages()
    {
        return [
            'basic' => 'Basic (Rp 299.000/bulan)',
            'standard' => 'Standard (Rp 499.000/bulan)',
            'premium' => 'Premium (Rp 799.000/bulan)',
        ];
    }

    /**
     * Calculate end date based on duration
     */
    public function calculateEndDate()
    {
        $this->end_date = $this->start_date->addMonths($this->duration_months);
        return $this->end_date;
    }

    /**
     * Check if membership is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active' && now()->lte($this->end_date);
    }
}
