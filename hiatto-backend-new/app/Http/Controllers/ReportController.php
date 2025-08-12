<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailsProducts;
use Illuminate\Validation\ValidationException;

class ReportController extends Controller
{
    /**
     * Replica o preço de custo para todos os produtos com o mesmo product_code
     *
     * @param Request $request
     * @param string $productCode
     * @return \Illuminate\Http\JsonResponse
     */
    public function replicatePrice(Request $request, $productCode)
    {
        try {
            // Validação dos dados de entrada
            $request->validate([
                'cost_price' => 'required|numeric|min:0',
            ]);

            $newCostPrice = $request->input('cost_price');

            // Verifica se existem produtos com o product_code fornecido
            $existingProductsCount = DetailsProducts::where('product_code', $productCode)->count();

            if ($existingProductsCount === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum produto encontrado com o código fornecido.',
                    'product_code' => $productCode
                ], 404);
            }

            // Atualiza o preço de custo usando o método update
            $updatedRows = DetailsProducts::where('product_code', $productCode)->update(['cost_price' => $newCostPrice]);

            return response()->json([
                'success' => true,
                'message' => 'Preço de custo replicado com sucesso.',
                'product_code' => $productCode,
                'new_cost_price' => $newCostPrice,
                'updated_products' => $updatedRows
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dados de entrada inválidos.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
