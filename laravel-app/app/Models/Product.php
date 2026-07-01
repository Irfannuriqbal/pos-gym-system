<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category',
        'price',
        'stock',
        'sku',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Relationships
     */
    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /**
     * Get price validation
     * Prevents price manipulation by validating on backend
     */
    public static function getValidPrice($productId): float
    {
        $product = self::findOrFail($productId);
        return (float) $product->price;
    }

    /**
     * Categories
     */
    public static function categories()
    {
        return ['sarung_tinju', 'handwrap', 'minuman', 'personal_trainer'];
    }
}
