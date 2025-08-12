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
        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->string('shipment_code');       // codigo_romaneio
            $table->string('product_code');        // codigo_produto
            $table->string('name');                // name
            $table->string('movement_type');       // tipo_movimentacao
            $table->text('invoice');               // nota_fiscal
            $table->text('observation');                  // observacao
            $table->timestamp('created_at')->nullable(); // data_criacao
            $table->timestamp('updated_at')->nullable(); // data_atualizacao
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
    }
};
