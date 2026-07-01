<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_number',
        'cashier_id',
        'subtotal',
        'total',
        'payment_method',
        'payment_status',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'total' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function fakeMoneyLog()
    {
        return $this->hasOne(FakeMoneyLog::class);
    }

    /**
     * Generate unique transaction number
     */
    public static function generateTransactionNumber(): string
    {
        $prefix = 'TRX' . date('Ymd');
        $count = self::whereDate('created_at', today())->count();
        return $prefix . str_pad($count + 1, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate total with security check
     */
    public function calculateTotal()
    {
        $subtotal = 0;
        foreach ($this->details as $detail) {
            // Validate price from database (prevent manipulation)
            $validPrice = Product::getValidPrice($detail->product_id);
            $subtotal += $validPrice * $detail->quantity;
        }

        $this->subtotal = $subtotal;
        $this->total = $subtotal;
        return $this->total;
    }
}
