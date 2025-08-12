<?php

namespace App\Http\Controllers\Magazord;

use App\Http\Controllers\Controller;
use App\Models\Movimentacao;
use App\Services\Magazord\MovimentacaoService;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MagazordMovimentacaoController extends Controller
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

    public function store(MovimentacaoService $magazord, Request $request): JsonResponse
    {
        try {
            $request->validate([
                'codeDerivation' => 'required|string',
                'deposit' => 'required|integer',
                'amount' => 'required|integer',
                'operationType' => 'required|in:1,2',
                'observation' => 'required|string',
                'moveValue' => 'required|numeric',
            ]);

            $data = $magazord->moveStock(
                $request->input('codeDerivation'),
                $request->input('deposit'),
                $request->input('amount'),
                $request->input('operationType'),
                $request->input('observation'),
                $request->input('moveValue')
            );

            return response()->json([
                'message' => 'Movimentação de estoque realizada com sucesso!',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('Erro na movimentação de estoque', ['error' => $e->getMessage()]);

            return response()->json([
                'message' => 'Erro na movimentação de estoque: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function index(MovimentacaoService $magazord, Request $request): JsonResponse
    {
        try {
            $data = $magazord->getStockMovement($request);

            return response()->json([
                'message' => 'Movimentações de estoque listadas com sucesso!',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao listar movimentações de estoque', ['error' => $e->getMessage()]);

            return response()->json([
                'message' => 'Erro ao listar movimentações: ' . $e->getMessage(),
            ], 500);
        }
    }
}
