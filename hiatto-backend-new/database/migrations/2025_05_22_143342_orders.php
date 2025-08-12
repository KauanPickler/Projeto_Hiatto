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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('code')->unique();                     // Código do pedido
            $table->date('order_date');                           // Data do pedido

            $table->string('client_name');                        // Nome do cliente
            $table->string('client_cpf', 11);                     // CPF do cliente (apenas números, 11 dígitos)

            $table->string('situation');                          // Situação do pedido (ex: aprovado, em análise)

            $table->decimal('total_value', 10, 2);                // Valor total do pedido
            $table->decimal('discount', 10, 2)->default(0);       // Desconto aplicado
            $table->decimal('total_sale', 10, 2);                 // Valor total da venda (após desconto)

            $table->decimal('freight', 10, 2)->default(0);        // Frete pago pelo cliente
            $table->decimal('other_expenses', 10, 2)->default(0); // Outras despesas

            $table->date('sale_date')->nullable();               // Data da venda
            $table->date('delivery_forecast')->nullable();       // Previsão de entrega
            $table->date('shipping_date')->nullable();           // Data de envio

            $table->json('derivacoes')->nullable();              // Derivações (JSON para array)
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
