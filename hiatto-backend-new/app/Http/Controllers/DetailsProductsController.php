<?php

namespace App\Http\Controllers;

use App\Models\DetailsProducts;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DetailsProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        try {
            $detailsProducts = DetailsProducts::all();

            return response()->json([
                'success' => true,
                'data' => $detailsProducts
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar detalhes dos produtos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'product_code' => 'required|string',
                'product_derivation_code' => 'nullable|string',
                'cost_price' => 'required|numeric|min:0',
                'barcode' => 'nullable|string'
            ]);

            $detailsProduct = DetailsProducts::create($validated);

            return response()->json([
                'success' => true,
                'data' => $detailsProduct,
                'message' => 'Detalhes do produto criados com sucesso'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar detalhes do produto',
                'error' => $e->getMessage()
            ], 500);
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(string $productCode): JsonResponse
    {
        try {
            $detailsProduct = DetailsProducts::where('product_code', $productCode)->first();

            if (!$detailsProduct) {
                return response()->json([
                    'success' => false,
                    'message' => 'Detalhes do produto não encontrados'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $detailsProduct
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar detalhes do produto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get cost price by product code
     */
    public function getCostPrice($product_code)
    {
        $product = DetailsProducts::where('product_code', $product_code)
            ->orWhere('product_derivation_code', $product_code)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Preço de custo não encontrado para este produto',
                'data' => []
            ], 404);
        }

        return response()->json([
            'success' => true,
            'cost_price' => $product->cost_price ?? 0
        ]);
    }

    public function getBarcode($product_code)
    {
        $product = DetailsProducts::where('product_code', $product_code)
            ->orWhere('product_derivation_code', $product_code)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Código de barras não encontrado para este produto',
                'data' => []
            ], 404);
        }

        return response()->json([
            'success' => true,
            'barcode' => $product->barcode ?? ''
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $productCode): JsonResponse
    {
        try {
            $detailsProduct = DetailsProducts::where('product_code', $productCode)->first();

            if (!$detailsProduct) {
                return response()->json([
                    'success' => false,
                    'message' => 'Detalhes do produto não encontrados'
                ], 404);
            }

            $validated = $request->validate([
                'product_derivation_code' => 'nullable|string',
                'cost_price' => 'sometimes|numeric|min:0',
                'barcode' => 'nullable|string'
            ]);

            $detailsProduct->update($validated);

            return response()->json([
                'success' => true,
                'data' => $detailsProduct,
                'message' => 'Detalhes do produto atualizados com sucesso'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar detalhes do produto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $productCode): JsonResponse
    {
        try {
            $detailsProduct = DetailsProducts::where('product_code', $productCode)->first();

            if (!$detailsProduct) {
                return response()->json([
                    'success' => false,
                    'message' => 'Detalhes do produto não encontrados'
                ], 404);
            }

            $detailsProduct->delete();

            return response()->json([
                'success' => true,
                'message' => 'Detalhes do produto removidos com sucesso'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover detalhes do produto',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
