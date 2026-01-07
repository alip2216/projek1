<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;

    /**
     * Table name (opsional, tapi eksplisit = bagus untuk presentasi)
     */
    protected $table = 'products';

    /**
     * Kolom yang boleh diisi (mass assignment)
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'stock',
        'is_active',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'price'     => 'float',
        'stock'     => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Scope: hanya produk aktif
     * Pemakaian: Product::active()->get();
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Helper: cek stok masih tersedia
     */
    public function isInStock(): bool
    {
        return $this->stock > 0;
    }
}
