<?php

namespace App\Http\Controllers;

use App\Exceptions\Product\ProductNotFoundException;
use App\Exceptions\Product\UnableToCreateProductException;

use App\Models\Products;
use App\Services\ProductValidationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ProductsController extends Controller
{
    protected $validationService;

    public function __construct(ProductValidationService $validationService)
    {
        $this->validationService = $validationService;
    }

    public function index(Request $request)
    {
        try {
            $query = Products::query();

            if ($request->has('name')) {
                $query->where('name', 'like', '%' . $request->name . '%');
            }

            if ($request->has('brand')) {
                $query->where('brand', 'like', '%' . $request->brand . '%');
            }

            $perPage = $request->get('per_page', 10);
            $products = $query->paginate($perPage);

            return response()->json([
                'message' => 'Produtos listados com sucesso',
                'data' => $products
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao listar produtos: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao listar produtos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'code' => 'required|string|unique:products,code',
                'name' => 'required|string',
                'brand' => 'required|string',
                'weight' => 'required|numeric',
                'unit' => 'required|string',
                'derivation' => 'required|string',
                'categories' => 'required|string',
                'ncm' => 'required|string',
                'ncm_description' => 'required|string',
                'cest' => 'required|string',
                'cest_description' => 'required|string',
                'fiscal_origin' => 'required|string',
                'pis' => 'required|string',
                'pis_description' => 'required|string',
                'cofins' => 'required|string',
                'cofins_description' => 'required|string',
                'gender' => 'required|string',
                'collections' => 'required|string',
                'bundles' => 'required|string',
                'supplier_code' => 'required|string',
                'notes' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Erro de validação',
                    'errors' => $validator->errors()
                ], 422);
            }

            $this->validationService->validateNCM($request->ncm);
            $this->validationService->validateCEST($request->cest);
            $this->validationService->validatePIS($request->pis);
            $this->validationService->validateCOFINS($request->cofins, $request->cofins_description);


            $product = Products::create($request->all());

            return response()->json([
                'message' => 'Produto criado com sucesso',
                'data' => $product,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Erro ao criar produto: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao criar produto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($code)
    {
        try {
            $product = $this->validationService->findProductOrFail($code);

            return response()->json([
                'message' => 'Produto encontrado com sucesso',
                'data' => $product
            ]);
        } catch (ProductNotFoundException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], $e->getCode());
        } catch (\Exception $e) {
            Log::error('Erro ao buscar produto: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao buscar produto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $code)
    {
        try {
            $product = $this->validationService->findProductOrFail($code);

            $validator = Validator::make($request->all(), [
                'name' => 'string',
                'brand' => 'string',
                'weight' => 'numeric',
                'unit' => 'string',
                'derivation' => 'string',
                'categories' => 'string',
                'ncm' => 'string',
                'ncm_description' => 'string',
                'cest' => 'string',
                'cest_description' => 'string',
                'fiscal_origin' => 'string',
                'pis' => 'string',
                'pis_description' => 'string',
                'cofins' => 'string',
                'cofins_description' => 'string',
                'gender' => 'string',
                'collections' => 'string',
                'bundles' => 'string',
                'supplier_code' => 'string',
                'notes' => 'string',
            ]);

            $this->validationService->validateNCM($request->ncm);
            $this->validationService->validateCEST($request->cest);
            $this->validationService->validatePIS($request->pis);
            $this->validationService->validateCOFINS($request->cofins, $request->cofins_description);

            $product->update($request->all());

            return response()->json([
                'message' => 'Produto atualizado com sucesso',
                'data' => $product,
            ]);
        } catch (ProductNotFoundException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], $e->getCode());
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar produto: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao atualizar produto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($code)
    {
        try {
            $product = $this->validationService->findProductOrFail($code);

            $derivationsCount = $product->derivations()->count();
            if ($derivationsCount > 0) {
                return response()->json([
                    'message' => 'Não é possível excluir o produto pois existem derivações associadas',
                    'derivations_count' => $derivationsCount
                ], 422);
            }

            $product->delete();

            return response()->json([
                'message' => 'Produto excluído com sucesso'
            ]);
        } catch (ProductNotFoundException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], $e->getCode());
        } catch (\Exception $e) {
            Log::error('Erro ao excluir produto: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao excluir produto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getNCM(Request $request)
    {
        try {
            $page = $request->get('page', 1);
            $code = $request->get('code');
            $description = $request->get('description');

            $ncmList = [
                ['code' => '01012100', 'description' => 'Cavalos reprodutores de raça pura'],
                ['code' => '01012900', 'description' => 'Outros cavalos'],
            ];

            return response()->json([
                'data' => $ncmList,
                'page' => $page,
                'total' => count($ncmList)
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao buscar NCM: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao buscar NCM',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
