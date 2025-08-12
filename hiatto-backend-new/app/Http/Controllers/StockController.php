<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class StockController extends Controller
{
    private $baseUrlV1;
    private $baseUrlV2;

    public function __construct()
    {
        $this->baseUrlV1 = config('services.magazord.base_url_1');
        $this->baseUrlV2 = config('services.magazord.base_url');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'produto' => 'required|string',
            'deposito' => 'required|integer',
            'quantidade' => 'required|numeric',
            'tipoOperacao' => 'required|in:1,2',
            'observacao' => 'nullable|string',
            'valorMovimento' => 'nullable|numeric',
        ]);

        $payload = [
            'produto' => $data['produto'],
            'deposito' => $data['deposito'],
            'quantidade' => $data['quantidade'],
            'tipo' => 1,
            'tipoOperacao' => $data['tipoOperacao'],
            'origemMovimento' => $data['tipoOperacao'] == 1 ? 2 : 15,
            'observacao' => $data['observacao'] ?? '',
            'valorMovimento' => $data['valorMovimento'] ?? 0,
        ];

        try {
            $response = Http::post("{$this->baseUrlV1}/estoque", $payload);

            if ($response->failed()) {
                return response()->json([
                    'message' => 'Erro ao salvar movimento de estoque',
                    'errors' => $response->json(),
                ], $response->status());
            }

            return response()->json($response->json(), 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro interno no servidor',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function searchProducts(Request $request)
    {
        $params = $request->only([
            'limit',
            'page',
            'order',
            'orderDirection',
            'ean',
            'categoria',
            'marca',
            'nome',
            'codigo',
            'loja',
            'dataLancamento',
        ]);

        $params['limit'] = $params['limit'] ?? 10;
        $params['page'] = $params['page'] ?? 1;

        try {
            if ($request->route('code_product')) {
                $code = $request->route('code_product');
                $response = Http::get("{$this->baseUrlV2}/site/produto/{$code}");
                if ($response->failed()) {
                    return response()->json(['message' => 'Produto não encontrado'], 404);
                }
                return response()->json($response->json());
            }

            $response = Http::get("{$this->baseUrlV2}/site/produto", $params);

            if ($response->failed()) {
                return response()->json([
                    'message' => 'Erro ao buscar produtos',
                    'errors' => $response->json(),
                ], $response->status());
            }

            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro interno no servidor',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
