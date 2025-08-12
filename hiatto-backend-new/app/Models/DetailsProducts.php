<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class DetailsProducts extends Model
{
    protected $table = 'detail_products';
    use HasApiTokens, HasFactory, HasRoles;


    protected $fillable = [
        'product_code',                  // codigo_produto
        'product_derivation_code',       // codigo_derivação_produto
        'cost_price',                    // custo_produto
        'barcode',                       // codigo_barras
    ];

    /**
     * Scope a query to only include products with a given product code.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $productCode
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByProductCode($query, $productCode)
    {
        return $query->where('product_code', $productCode);
    }

    /**
     * Replicates the cost price for all products with the given product code.
     *
     * @param  string  $productCode
     * @param  float  $newCostPrice
     * @return int
     */
    public static function replicatePrice($productCode, $newCostPrice)
    {
        return self::where('product_code', $productCode)->update(['cost_price' => $newCostPrice]);
    }
}
