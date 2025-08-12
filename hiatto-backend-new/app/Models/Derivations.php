<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Derivations extends Model
{
    protected $table = 'product_derivations'; 
    use HasApiTokens, HasFactory, HasRoles;
    public $timestamps = false;

    protected $fillable = [
        'code_derivation',         // codigo derivação
        'name',                    // nome
        'quantity',                // quantidade
        'color',                   // cor
        'size',                    // tamanho
        'barcode',                 // codigo de barras
        'product_id',              // chave estrangeira para produtos
        'cost_price',              // preco_custo
        'sale_price',              // preco_venda
    ];
    
}

