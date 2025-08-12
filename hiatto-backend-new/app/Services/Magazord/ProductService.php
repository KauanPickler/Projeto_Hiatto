<?php

namespace App\Services\Magazord;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class ProductService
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

    public function addProduct(Request $request): Collection|Response
    {
        try {
            $payload = $request->only([
                'codigo',
                'nome',
                'marca',
                'peso',
                'unidadeMedida',
                'origemFiscal',
                'derivacoes',
                'categorias',
                'ncm',
                'cest',
                'situacaoTributaria',
                'produtoLoja',
                'dataLancamento'
            ]);

            $response = $this->api->post('/site/produto', $payload);

            if ($response->failed()) {
                throw new Exception('Erro na API da Magazord: ' . $response->body());
            }

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao adicionar produto na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao adicionar produto: ' . $e->getMessage());
        }
    }

    public function editProduct(Request $request, $code_product): Collection|Response
    {
        try {
            $payload = $request->only([
                'codigo',
                'nome',
                'marca',
                'peso',
                'unidadeMedida',
                'origemFiscal',
                'derivacoes',
                'categorias',
                'ncm',
                'cest',
                'situacaoTributaria',
                'produtoLoja',
                'dataLancamento',
                'ativo'
            ]);

            $response = $this->api->put("/site/produto/{$code_product}", $payload);

            if ($response->failed()) {
                throw new Exception('Erro na API da Magazord: ' . $response->body());
            }

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao editar produto na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao editar produto: ' . $e->getMessage());
        }
    }

    public function deleteProduct($code_product): Collection|Response
    {
        try {
            $response = $this->api->delete("/site/produto/{$code_product}");
            
            if ($response->failed()) {
                throw new Exception('Erro na API da Magazord: ' . $response->body());
            }

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao deletar produto na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao deletar produto: ' . $e->getMessage());
        }
    }

    public function listarProduct(Request $request): Collection|Response
    {
        try {
            $page = $request->query('page', 1);
            $limit = $request->query('limit', 10);
            $order = $request->query('order', 'id');
            $orderDirection = $request->query('order_direction', 'asc');
            
            // Filtros
            $filters = [];
            if ($request->has('nome')) {
                $filters['nome'] = $request->query('nome');
            }
            if ($request->has('codigo')) {
                $filters['codigo'] = $request->query('codigo');
            }
            if ($request->has('marca')) {
                $filters['marca'] = $request->query('marca');
            }
            if ($request->has('categoria')) {
                $filters['categoria'] = $request->query('categoria');
            }
            if ($request->has('loja')) {
                $filters['loja'] = $request->query('loja');
            }
            if ($request->has('ativo')) {
                $filters['ativo'] = $request->query('ativo');
            }

            $params = array_merge([
                'page' => $page,
                'limit' => $limit,
                'order' => $order,
                'orderDirection' => $orderDirection,
            ], $filters);

            $response = $this->api->get('/site/produto', $params);

            if ($response->failed()) {
                throw new Exception('Erro na API da Magazord: ' . $response->body());
            }

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar produtos na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar produtos: ' . $e->getMessage());
        }
    }

    public function getProduct($code_product): Collection|Response
    {
        try {
            $response = $this->api->get("/site/produto/{$code_product}");

            if ($response->failed()) {
                throw new Exception('Erro na API da Magazord: ' . $response->body());
            }

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar produto na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar produto: ' . $e->getMessage());
        }
    }

    public function getProductStock($code_product): Collection|Response
    {
        try {
            $response = $this->api->get("/listEstoque", [
                'produto' => $code_product
            ]);

            if ($response->failed()) {
                throw new Exception('Erro na API da Magazord: ' . $response->body());
            }

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar estoque do produto na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar estoque: ' . $e->getMessage());
        }
    }

    public function getProductDerivations($code_product, Request $request): Collection|Response
    {
        try {
            $page = $request->query('page', 1);
            $limit = $request->query('limit', 10);

            $response = $this->api->get("/site/produto/{$code_product}/derivacao", [
                'page' => $page,
                'limit' => $limit,
            ]);

            if ($response->failed()) {
                throw new Exception('Erro na API da Magazord: ' . $response->body());
            }

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar derivações do produto na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar derivações: ' . $e->getMessage());
        }
    }

    public function getBrands(): Collection|Response
    {
        try {
            $response = $this->api->get('/site/marca');

            if ($response->failed()) {
                throw new Exception('Erro na API da Magazord: ' . $response->body());
            }

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar marcas na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar marcas: ' . $e->getMessage());
        }
    }

    public function getCategories(): Collection|Response
    {
        try {
            $response = $this->api->get('/site/categoria');

            if ($response->failed()) {
                throw new Exception('Erro na API da Magazord: ' . $response->body());
            }

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar categorias na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar categorias: ' . $e->getMessage());
        }
    }

    public function getStores(): Collection|Response
    {
        try {
            $response = $this->api->get('/site/loja');

            if ($response->failed()) {
                throw new Exception('Erro na API da Magazord: ' . $response->body());
            }

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar lojas na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar lojas: ' . $e->getMessage());
        }
    }

    public function getUnitsOfMeasurement(): Collection|Response
    {
        try {
            $response = $this->api->get('/site/unidadeMedida');

            if ($response->failed()) {
                throw new Exception('Erro na API da Magazord: ' . $response->body());
            }

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar unidades de medida na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar unidades de medida: ' . $e->getMessage());
        }
    }

    private function errorResponse(string $message): Collection
    {
        return collect([
            'error' => true,
            'message' => $message,
        ]);
    }
}

