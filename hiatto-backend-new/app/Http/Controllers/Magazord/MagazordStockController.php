<?php

namespace App\Http\Controllers\Magazord;

use App\Http\Controllers\Controller;
use App\Services\Magazord\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MagazordStockController extends Controller
{
    public function index(StockService $magazord, Request $request): JsonResponse
    {
        try {
            $data = $magazord->getEstoque($request);

            return response()->json([
                'message' => 'Estoque consultado com sucesso!',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao consultar estoque: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(StockService $magazord, Request $request)
    {
        // Implementar se necessário
    }
    
    public function store(StockService $magazord, Request $request)
    {
        // Implementar se necessário
    }
    
    public function deploy(StockService $magazord, Request $request)
    {
        // Implementar se necessário
    }
}
