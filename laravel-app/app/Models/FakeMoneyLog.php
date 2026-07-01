<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FakeMoneyLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'scan_image_path',
        'result',
        'confidence',
        'is_detected_as_fake',
        'notes',
    ];

    protected $casts = [
        'confidence' => 'decimal:4',
        'is_detected_as_fake' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Fake money detection results
     */
    public static function results()
    {
        return [
            'genuine' => 'Kemungkinan Asli',
            'fake' => 'Terindikasi Palsu',
            'uncertain' => 'Tidak Bisa Ditentukan',
        ];
    }
}
