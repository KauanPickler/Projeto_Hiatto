<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('code');                   // codigo
        $table->string('name');                   // nome
        $table->string('brand');                  // marca
        $table->float('weight');                  // peso
        $table->string('unit');                   // unidadeMedida
        $table->string('derivation');             // derivacao
        $table->string('categories');             // categorias
        $table->string('ncm');                    // ncm
        $table->text('ncm_description');          // descricao_ncm
        $table->string('cest');                   // cest
        $table->text('cest_description');         // descricao_cest
        $table->text('fiscal_origin');            // origem_fiscal
        $table->string('pis');                    // pis
        $table->text('pis_description');          // descricao_pis
        $table->string('cofins');                 // cofins
        $table->text('cofins_description');       // descricao_cofins
        $table->string('gender');                 // genero
        $table->string('collections');            // colecoes
        $table->string('bundles');                // combos
        $table->string('supplier_code');          // codigo_fornecedor
        $table->text('notes');                    // observacoes
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_products');
    }
};
