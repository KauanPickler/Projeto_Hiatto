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
    Schema::create('product_derivations', function (Blueprint $table) {
        $table->id();
        $table->string('code_derivation');         // codigo derivação
        $table->string('name');                    // nome
        $table->integer('quantity');               // quantidade
        $table->string('color');                   // cor
        $table->string('barcode')->unique();       // codigo de barras
        $table->string('size');                    // tamanho
        $table->unsignedBigInteger('product_id');  // chave estrangeira para produtos
        $table->float('cost_price');               // preco_custo
        $table->float('sale_price');               // preco_venda
        $table->timestamps();                      // created_at e updated_at
        $table->foreign('product_id')
              ->references('id')
              ->on('products')
              ->onDelete('cascade');
    });
}

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
