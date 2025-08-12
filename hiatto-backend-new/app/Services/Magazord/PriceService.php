<?php

namespace App\Services\Magazord;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class PriceService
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


    public function getProductPrices(string $code): \Illuminate\Support\Collection
    {
      
        try {
            $response = $this->api->get('/listPreco', [
                'tabelaPreco' => 1,
                'produto' => $code,
            ]);
    
            return collect($response->json('data'));
        } catch (\Exception $e) {
            Log::error('Erro ao obter preços do produto', [
                'produto' => $code,
                'error' => $e->getMessage(),
            ]);
    
            return collect([
                'error' => true,
                'message' => 'Erro ao buscar preços: ' . $e->getMessage(),
            ]);
        }
    }
    


    public function addPrices(string $codeDerivation, float $oldPrice, float $salePrice): Collection
    {
      
        try {
            $payload = [[
                'produto' => $codeDerivation,
                'tabelaPreco' => 1,
                'precoAntigo' => $oldPrice,
                'precoVenda' => $salePrice,
            ]];

            $response = $this->api->post('/preco', $payload);

            return collect($response->json());
        } catch (\Exception $e) {
            Log::error('Erro ao adicionar preço na Magazord', [
                'error' => $e->getMessage(),
            ]);

            return collect([
                'error' => true,
                'message' => 'Erro ao adicionar preço: ' . $e->getMessage(),
            ]);
        }
    }
}
