<?php

namespace App\Http\Controllers\Magazord;

use App\Http\Controllers\Controller;
use App\Services\Magazord\DerivationsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MagazordDerivationsController extends Controller
{
    public function index(DerivationsService $magazord, Request $request): JsonResponse
    {
        try {
           
            $filters = $request->only([
                'limit',
                'page',
                'order',
                'orderDirection',
                'tipoProduto',
                'codigo',
                'nome',
                'ativo'
            ]);
            
            $data = $magazord->findAllProductsXDerivations($filters);

            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            Log::error('Erro ao listar produtos x derivações', ['error' => $e->getMessage()]);

            return response()->json(['message' => 'Erro: ' . $e->getMessage()], 500);
        }
    }

    public function showAll(DerivationsService $magazord, string $code, Request $request): JsonResponse
    {
        try {
            $pagination = $request->only(['limit', 'page']);

            $data = $magazord->findAllProductDerivations($code, $pagination);

            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            Log::error('Erro ao listar derivações do produto', ['error' => $e->getMessage()]);

            return response()->json(['message' => 'Erro: ' . $e->getMessage()], 500);
        }
    }

    public function show(DerivationsService $magazord, string $code, string $codeDerivation): JsonResponse
    {
        try {
            $data = $magazord->findOneProductDerivation($code, $codeDerivation);

            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            Log::error('Erro ao buscar derivação do produto', ['error' => $e->getMessage()]);

            return response()->json(['message' => 'Erro: ' . $e->getMessage()], 500);
        }
    }

    public function store(DerivationsService $magazord, Request $request, string $code): JsonResponse
    {
        try {
            
            // $request->validate([
            //     'codigo' => 'required|string',
            //     'nome' => 'required|string',
            //     'derivacoes' => 'required|array',
            //     'derivacoes.*.derivacao' => 'required|integer',
            //     'derivacoes.*.valor' => 'required|string',
            //     'lojas' => 'required|array',
            //     'precoVenda' => 'required|numeric',
            //     'precoCusto' => 'required|numeric',
            //     'precoDe' => 'required|numeric',
            // ]);

            $payload = $request->only([
                'codigo',
                'nome',
                'derivacoes',
                'lojas',
                'precoVenda',
                'precoCusto',
                'precoDe',
            ]);

            $data = $magazord->createProductDerivation($code, $payload);

            return response()->json(['message' => 'Derivação criada com sucesso!', 'data' => $data]);
        } catch (\Exception $e) {
            Log::error('Erro ao criar derivação', ['error' => $e->getMessage()]);

            return response()->json(['message' => 'Erro: ' . $e->getMessage()], 500);
        }
    }

    public function update(DerivationsService $magazord, Request $request, string $code, string $codeDerivation): JsonResponse
    {
        try {
            $request->validate([
                'nome' => 'required|string',
                'derivacoes' => 'required|array',
                'derivacoes.*.id' => 'sometimes|integer',
                'derivacoes.*.derivacao' => 'sometimes|integer',
                'derivacoes.*.valor' => 'required|string',
                'lojas' => 'required|array',
                'ativo' => 'required|boolean',
                'codigoAlternativo' => 'nullable|string',
            ]);

            $payload = $request->only([
                'nome',
                'derivacoes',
                'lojas',
                'ativo',
                'codigoAlternativo',
            ]);

            $data = $magazord->updateProductDerivation($code, $codeDerivation, $payload);

            return response()->json(['message' => 'Derivação atualizada com sucesso!', 'data' => $data]);
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar derivação', ['error' => $e->getMessage()]);

            return response()->json(['message' => 'Erro: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(DerivationsService $magazord, string $code, string $codeDerivation): JsonResponse
    {
        try {
            $magazord->removeProductDerivation($code, $codeDerivation);

            return response()->json(['message' => 'Derivação removida com sucesso!']);
        } catch (\Exception $e) {
            Log::error('Erro ao remover derivação', ['error' => $e->getMessage()]);

            return response()->json(['message' => 'Erro: ' . $e->getMessage()], 500);
        }
    }
}
