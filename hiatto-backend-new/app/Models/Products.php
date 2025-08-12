<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Products extends Model
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    public $timestamps = false;

    protected $fillable = [
        'code',                // codigo
        'name',                // nome
        'brand',               // marca
        'weight',              // peso
        'unit',                // unidadeMedida
        'derivation',          // derivacao
        'categories',          // categorias
        'ncm',                 // ncm
        'ncm_description',     // descricao_ncm
        'cest',                // cest
        'cest_description',    // descricao_cest
        'fiscal_origin',       // origem_fiscal
        'pis',                 // pis
        'pis_description',     // descricao_pis
        'cofins',              // cofins
        'cofins_description',  // descricao_cofins
        'gender',              // genero
        'collections',         // colecoes
        'bundles',             // combos
        'supplier_code',       // codigo_fornecedor
        'notes',               // observacoes
    ];
   
    
}
