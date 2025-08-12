<?php

namespace App\Http\Controllers\Magazord;

use App\Http\Controllers\Controller;
use App\Services\Magazord\PriceService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class MagazordPriceController extends Controller
{

    public function show(PriceService $service, string $code): JsonResponse
    {
       
        $data = $service->getProductPrices($code);

        if ($data->get('error')) {
            return response()->json(['message' => $data->get('message')], 500);
        }

        return response()->json(['data' => $data]);
    }


    public function store(Request $request, PriceService $priceService): JsonResponse
    {
       
        try {
            $request->validate([
                'codeDerivation' => 'required|string',
                'oldPrice' => 'required|numeric',
                'salePrice' => 'required|numeric',
            ]);

            $data = $priceService->addPrices(
                $request->input('codeDerivation'),
                $request->input('oldPrice'),
                $request->input('salePrice')
            );

            return response()->json([
                'message' => 'Preço atualizado com sucesso!',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar preço', ['error' => $e->getMessage()]);
            return response()->json([
                'message' => 'Erro ao atualizar preço: ' . $e->getMessage(),
            ], 500);
        }
    }
}
