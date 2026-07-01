<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'contract_number',
        'file_path',
        'contract_type',
        'status',
        'created_by',
    ];

    /**
     * Relationships
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Generate unique contract number
     */
    public static function generateContractNumber(): string
    {
        $prefix = 'CONT' . date('Ymd');
        $count = self::whereDate('created_at', today())->count();
        return $prefix . str_pad($count + 1, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Generate contract PDF
     */
    public function generatePDF()
    {
        // This will be implemented with barryvdh/laravel-dompdf
        // Returns file path
    }
}
