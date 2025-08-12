<?php

namespace App\Http\Controllers;

use App\Services\Magazord\MagazordService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;
use Illuminate\Support\Facades\Log;

class MagazordController extends Controller
{
    /**
     * Acessa a API Magazord via método GET
     * 
     * @param Request $request
     * @param MagazordService $magazord
     * @param string $resources
     * @param int|null $id
     * @return JsonResponse
     */
    public function accessApiMagazordGet(Request $request, MagazordService $magazord, string $resources, ?int $id = null): JsonResponse
    {
        $map = [
            'marca' => 'getBrands',
            'produtos' => 'getProdutos',
            'unidadeMedida' => 'getUnitsOfMeasurement',
            'loja' => 'getStores',
            'categoria' => 'getCategories',
            'caracteristica' => 'getCharacteristics',
            'ncm' => 'getNCM',
            'cest' => 'getCEST',
            'situacao-tributaria-PIS' => 'getPIS',
            'situacao-tributaria-COFINS' => 'getCOFINS',
            'produto' => 'getOneProduct',
            'estoque-movimentacao-listar' => 'getStockMovement',
        ];

        if (!isset($map[$resources])) {
            return response()->json(['message' => 'Rota Inválida'], 404);
        }

        $method = $map[$resources];

        try {

            if ($resources === 'estoque-movimentacao-listar') {
                $data = $magazord->$method($request);


                if (isset($data['error'])) {
                    Log::warning("Erro na API Magazord: {$data['error']}");


                    return response()->json([
                        'message' => 'Dados recuperados com aviso',
                        'warning' => $data['error'],
                        'data' => [
                            'data' => [],
                            'totalCount' => 0
                        ]
                    ], 200);
                }
            } else {
                $data = $id ? $magazord->$method($id) : $magazord->$method();
            }

            return response()->json([
                'message' => 'Rota Acessada com Sucesso',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error("Erro ao acessar API Magazord: {$e->getMessage()}", [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);


            return response()->json([
                'message' => 'Erro ao acessar dados externos',
                'error' => $e->getMessage(),
                'data' => [
                    'data' => [],
                    'totalCount' => 0
                ]
            ], 200);
        }
    }

    /**
     * Acessa a API Magazord via método POST
     * 
     * @param MagazordService $magazord
     * @param string $resources
     * @param Request $request
     * @return JsonResponse
     */
    public function accessApiMagazordPost(MagazordService $magazord, string $resources, Request $request): JsonResponse
    {
        $map = [
            'depositos-listar' => 'getDeposits',
            'estoque-movimentar' => 'moveStock',
            'estoque-produto-derivacao' => 'getProductDerivationStock',
            'estoque-movimentacao-listar' => 'getStockMovement',
        ];

        if (!isset($map[$resources])) {
            return response()->json(['message' => 'Rota Inválida'], 404);
        }

        $method = $map[$resources];

        try {
            $data = $magazord->$method($request);

            if (isset($data['error'])) {
                Log::warning("Erro na API Magazord: {$data['error']}");


                return response()->json([
                    'message' => 'Dados recuperados com aviso',
                    'warning' => $data['error'],
                    'data' => [
                        'data' => [],
                        'totalCount' => 0
                    ]
                ], 200);
            }

            return response()->json([
                'message' => 'Rota Acessada com Sucesso',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error("Erro ao acessar API Magazord: {$e->getMessage()}", [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);


            return response()->json([
                'message' => 'Erro ao acessar dados externos',
                'error' => $e->getMessage(),
                'data' => [
                    'data' => [],
                    'totalCount' => 0
                ]
            ], 200);
        }
    }
}
