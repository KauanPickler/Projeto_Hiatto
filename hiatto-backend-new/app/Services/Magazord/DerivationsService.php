<?php

namespace App\Services\Magazord;

use Exception;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DerivationsService
{
    public PendingRequest $api;

    public function __construct()
    {
        $this->api = Http::withBasicAuth(
            config('services.magazord.token'),
            config('services.magazord.password')
        )
            ->acceptJson()
            ->baseUrl(config('services.magazord.base_url'));
    }
    public function findAllProductsXDerivations(array $filters): Collection
    {
        try {
            $response = $this->api->get('/site/produtoDerivacoes', $filters);
            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao listar produto x derivações', ['error' => $e->getMessage()]);
            return collect(['error' => true, 'message' => $e->getMessage()]);
        }
    }

    public function findAllProductDerivations(string $code, array $pagination): Collection
    {
        try {
            $response = $this->api->get("/site/produto/{$code}/derivacao", $pagination);
            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao listar derivações do produto', ['error' => $e->getMessage()]);
            return collect(['error' => true, 'message' => $e->getMessage()]);
        }
    }

    public function findOneProductDerivation(string $code, string $codeDerivation): Collection
    {
        try {
            $response = $this->api->get("/site/produto/{$code}/derivacao/{$codeDerivation}");
            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar derivação do produto', ['error' => $e->getMessage()]);
            return collect(['error' => true, 'message' => $e->getMessage()]);
        }
    }

    public function createProductDerivation(string $productCode, array $payload): Collection
    {
        try {
            $response = $this->api->post("/site/produto/{$productCode}/derivacao", $payload);
            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao criar derivação de produto na Magazord', ['error' => $e->getMessage()]);
            return collect(['error' => true, 'message' => $e->getMessage()]);
        }
    }

    public function updateProductDerivation(string $code, string $codeDerivation, array $data): Collection
    {
        try {
            $payload = [
                'codigo' => $codeDerivation,
                'nome' => $data['nome'],
                'derivacoes' => array_map(function ($derivation) {
                    return [
                        'derivacao' => $derivation['id'] ?? $derivation['derivacao'],
                        'valor' => $derivation['valor'],
                    ];
                }, $data['derivacoes'] ?? []),
                'lojas' => $data['lojas'],
                'ativo' => $data['ativo'],
                'codigoAlternativo' => $data['codigoAlternativo'] ?? null,
            ];

            $response = $this->api->put("/site/produto/{$code}/derivacao/{$codeDerivation}", $payload);

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao atualizar derivação do produto', ['error' => $e->getMessage()]);
            return collect(['error' => true, 'message' => $e->getMessage()]);
        }
    }

    public function removeProductDerivation(string $code, string $codeDerivation): Collection
    {
        try {
            $this->api->delete("/site/produto/{$code}/derivacao/{$codeDerivation}");
            return collect(['success' => true]);
        } catch (Exception $e) {
            Log::error('Erro ao deletar derivação do produto', ['error' => $e->getMessage()]);
            return collect(['error' => true, 'message' => $e->getMessage()]);
        }
    }

    private function httpClient()
    {
        return Http::withBasicAuth(
            config('services.magazord.token'),
            config('services.magazord.password')
        )
            ->acceptJson()
            ->timeout(60)
            ->baseUrl(config('services.magazord.base_url'));
    }

    private function httpClientV2()
    {
        return Http::withBasicAuth(
            config('services.magazord.token'),
            config('services.magazord.password')
        )
            ->acceptJson()
            ->timeout(60)
            ->baseUrl(config('services.magazord.base_url_v2'));
    }
}
