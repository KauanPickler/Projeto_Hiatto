<?php

namespace App\Services\Magazord;

use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MovimentacaoService
{
    public PendingRequest $api;

    public function __construct()
    {
        $this->api = Http::withBasicAuth(
            config('services.magazord.token'),
            config('services.magazord.password')
        )
            ->acceptJson()
            ->timeout(300)
            ->retry(3, 100)
            ->baseUrl(config('services.magazord.base_url_1'));
    }

    public function moveStock(
        string $codeDerivation,
        int $deposit,
        int $amount,
        int $operationType,
        string $observation,
        float $moveValue
    ): Collection {
        try {
            $payload = [
                'produto' => $codeDerivation,
                'deposito' => $deposit,
                'quantidade' => $amount,
                'tipo' => 1,
                'tipoOperacao' => $operationType,
                'origemMovimento' => $operationType === 1 ? 2 : 15,
                'observacao' => $observation,
                'valorMovimento' => $moveValue,
            ];

            $response = $this->api->post('/estoque', $payload);

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao mover estoque na Magazord', [
                'error' => $e->getMessage(),
                'payload' => $payload ?? null
            ]);
            return $this->errorResponse('Erro ao mover estoque: ' . $e->getMessage());
        }
    }

    public function getStockMovement(Request $request): Collection
{
    try {
        $page = (int) $request->query('page', 1);
        $limit = (int) $request->query('limit', 10);
        $movementId = $request->query('movementId');
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');

        $params = [
            'offset' => ($page - 1) * $limit,
            'limit' => $limit,
        ];

        if (!empty($movementId)) {
            $params['movimentacaoInicial'] = (int) $movementId;
        }

        if (!empty($startDate)) {
            $params['dataHoraMovimentacaoInicial'] = $this->formatMagazordDate($startDate);
        }

        if (!empty($endDate)) {
            $params['dataHoraMovimentacaoFinal'] = $this->formatMagazordDate($endDate);
        }

        $response = $this->api->get('/listMovimentacaoEstoque', $params);

        return collect($response->json());

    } catch (Exception $e) {
        Log::error('Erro ao buscar movimentação de estoque', [
            'error' => $e->getMessage(),
            'params' => $params ?? null,
        ]);

        return collect([
            'error' => true,
            'message' => 'Erro ao buscar movimentação: ' . $e->getMessage(),
        ]);
    }
}

/**
 * Converte uma data ISO 8601 (ex: 2024-07-10T14:00:00Z) para o formato esperado pela Magazord
 */
private function formatMagazordDate(string $isoDate): string
{
    try {
        return Carbon::parse($isoDate)->format('d/m/Y H:i:s');
    } catch (Exception $e) {
        return '';
    }
}


    private function convertISOToMagazordFormat(string $isoDate): string
    {
        try {
            $date = new \DateTime($isoDate);
            return $date->format('d/m/Y H:i:s');
        } catch (\Exception $e) {
            Log::error('Erro ao converter data ISO', ['error' => $e->getMessage()]);
            return $isoDate; // Retorna o formato original se falhar
        }
    }

    private function errorResponse(string $message): Collection
    {
        return collect([
            'success' => false,
            'message' => $message,
            'data' => null
        ]);
    }
}