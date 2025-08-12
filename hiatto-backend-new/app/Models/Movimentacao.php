<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Movimentacao extends Model
{
    protected $table = 'movements'; 
    use HasApiTokens, HasFactory, HasRoles;
    

    protected $fillable = [
        'shipment_code',           // codigo_romaneio
        'product_code',            // codigo_produto
        'name',                    // nome
        'movement_type',           // tipo_movimentacao
        'invoice',                 // nota_fiscal
        'observation',             // observacao
        'created_at',              // data_criacao
        'updated_at',              // data_atualizacao
    ];
}
