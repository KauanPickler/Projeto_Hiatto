<?php

namespace App\Http\Controllers\magazord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MagazordBarCodeController extends Controller
{
    public PendingRequest $api;
    public function __construct()
    {
        $this->api = Http::withBasicAuth(
            config('services.magazord.token'),
            config('services.magazord.password')
        )
            ->acceptJson()
            ->timeout(120)
            ->baseUrl(config('services.magazord.base_url'));
    }


    public function buscarProdutos(Request $request)
    {
        try {
            $params = [];

            // Filtro por nome
            if ($request->has('name') && !empty($request->query('name'))) {
                $params['name'] = $request->query('name');
            }

            // Filtro por código
            if ($request->has('code') && !empty($request->query('code'))) {
                $params['code'] = $request->query('code');
            }

            // Filtro por ID da categoria
            if ($request->has('categoryId') && !empty($request->query('categoryId'))) {
                $params['category'] = $request->query('categoryId');
            }

            // Paginação
            $params['page'] = $request->query('page', 1);
            $params['limit'] = $request->query('limit', 10);

            $response = $this->api->get('/site/produto', $params);

            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erro ao buscar produtos na API da Magazord',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Buscar produto específico por código
     */
    public function buscarProdutoPorCodigo(Request $request, $codigo)
    {
        if (!$codigo || strlen($codigo) < 3) {
            return response()->json([
                'message' => 'Código do produto deve conter ao menos 3 caracteres.'
            ], 422);
        }

        try {
            $response = $this->api->get("/produto/{$codigo}");

            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erro ao buscar produto na API da Magazord',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Buscar produtos por nome
     */
    public function buscarProdutoPorNome(Request $request)
    {
        $nome = $request->query('name');

        if (!$nome || strlen($nome) < 3) {
            return response()->json([
                'message' => 'Nome do produto deve conter ao menos 3 caracteres.'
            ], 422);
        }

        try {
            $response = $this->api->get('/site/produto', [
                'name' => $nome,
            ]);

            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erro ao buscar produtos na API da Magazord',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Buscar produtos por categoria
     */
    public function buscarProdutosPorCategoria(Request $request)
    {
        $categoryId = $request->query('categoryId');

        if (!$categoryId) {
            return response()->json([
                'message' => 'ID da categoria é obrigatório.'
            ], 422);
        }

        try {
            $response = $this->api->get('/site/produto', [
                'category' => $categoryId,
                'page' => $request->query('page', 1),
                'limit' => $request->query('limit', 10),
            ]);

            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erro ao buscar produtos por categoria na API da Magazord',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
