<?php

namespace App\Services\Magazord;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StockService
{
    public PendingRequest $api;
    
    public function __construct()
    {
        $this->api = Http::withBasicAuth(
            config('services.magazord.token'),
            config('services.magazord.password')
        )
            ->acceptJson()
            ->baseUrl(config('services.magazord.base_url_1'));
    }

    public function getEstoque(Request $request)
    {
        try {
            $request->validate([
                'produto' => 'required|string',
            ]);

            $codigoProduto = $request->input('produto');

            // Consultar estoque diretamente para o código da derivação
            $response = $this->api->get('/listEstoque', [
                'produto' => $codigoProduto,
                // Adicione outros parâmetros se necessário
            ]);

            if ($response->failed()) {
                throw new \Exception("Erro ao consultar estoque na API Magazord");
            }

            $data = $response->json();
            
            // Extrair a quantidade disponível para venda
            $quantidade = $data['data'][0]['quantidadeDisponivelVenda'] ?? 0;

            return [
                'success' => true,
                'message' => 'Consulta de estoque realizada com sucesso!',
                'estoque' => $quantidade
            ];
            
        } catch (\Exception $e) {
            Log::error('Erro ao consultar estoque', [
                'error' => $e->getMessage(),
                'produto' => $request->input('produto')
            ]);

            throw new \Exception('Erro ao consultar estoque: ' . $e->getMessage());
        }
    }
}
