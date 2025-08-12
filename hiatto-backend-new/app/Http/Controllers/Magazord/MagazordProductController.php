<?php

namespace App\Http\Controllers\Magazord;

use App\Http\Controllers\Controller;
use App\Services\Magazord\ProductService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MagazordProductController extends Controller
{
    public PendingRequest $api;
    
    public function __construct()
    {
        $this->api = Http::withBasicAuth(
            config('services.magazord.token'),
            config('services.magazord.password')
        )
            ->acceptJson()
            ->baseUrl(config('services.magazord.base_url'));
    }

    public function store(ProductService $magazord, Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'codigo' => 'required|string',
                'nome' => 'required|string',
                'marca' => 'required|integer',
                'peso' => 'required|numeric',
                'unidadeMedida' => 'required|string',
                'origemFiscal' => 'required|integer',
                'derivacoes' => 'array',
                'categorias' => 'array',
                'ncm' => 'required|string',
                'cest' => 'nullable|string',
                'situacaoTributaria' => 'array',
                'produtoLoja' => 'required|array',
                'dataLancamento' => 'required|date',
            ]);

            $data = $magazord->addProduct($request);

            if ($data->has('error') && $data->get('error')) {
                return response()->json([
                    'message' => $data->get('message'),
                ], 400);
            }

            return response()->json([
                'message' => 'Produto criado com sucesso!',
                'data' => $data,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erro ao criar produto: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao criar produto: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(ProductService $magazord, $code_product): JsonResponse
    {
        try {
            $data = $magazord->deleteProduct($code_product);

            if ($data->has('error') && $data->get('error')) {
                return response()->json([
                    'message' => $data->get('message'),
                ], 400);
            }

            return response()->json([
                'message' => 'Produto excluído com sucesso!',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao excluir produto: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao excluir produto: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(ProductService $magazord, Request $request, $code_product): JsonResponse
    {
        try {
            $validated = $request->validate([
                'codigo' => 'required|string',
                'nome' => 'required|string',
                'marca' => 'required|integer',
                'peso' => 'required|numeric',
                'unidadeMedida' => 'required|string',
                'origemFiscal' => 'required|integer',
                'derivacoes' => 'array',
                'categorias' => 'array',
                'ncm' => 'required|string',
                'cest' => 'nullable|string',
                'situacaoTributaria' => 'array',
                'produtoLoja' => 'required|array',
                'dataLancamento' => 'required|date',
                'ativo' => 'boolean',
            ]);

            $data = $magazord->editProduct($request, $code_product);

            if ($data->has('error') && $data->get('error')) {
                return response()->json([
                    'message' => $data->get('message'),
                ], 400);
            }

            return response()->json([
                'message' => 'Produto atualizado com sucesso!',
                'data' => $data,
                'code_product' => $code_product,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar produto: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao atualizar produto: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function index(ProductService $magazord, Request $request): JsonResponse
    {
        try {
            $data = $magazord->listarProduct($request);

            if ($data->has('error') && $data->get('error')) {
                return response()->json([
                    'message' => $data->get('message'),
                ], 400);
            }

            return response()->json([
                'message' => 'Produtos listados com sucesso!',
                'data' => $data,
                'pagination' => [
                    'current_page' => $request->query('page', 1),
                    'per_page' => $request->query('limit', 10),
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao listar produtos: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao listar produtos: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    public function show(ProductService $magazord, string $code_product): JsonResponse
    {
        try {
            $data = $magazord->getProduct($code_product);

            if ($data->has('error') && $data->get('error')) {
                return response()->json([
                    'message' => $data->get('message'),
                ], 400);
            }

            return response()->json([
                'message' => 'Produto encontrado com sucesso.',
                'data' => $data,
            ]);
        } catch (Exception $e) {
            Log::error("Erro ao buscar produto [{$code_product}]: " . $e->getMessage());

            return response()->json([
                'message' => 'Erro interno ao buscar produto.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getDerivations(ProductService $magazord, string $code_product, Request $request): JsonResponse
    {
        try {
            $data = $magazord->getProductDerivations($code_product, $request);

            if ($data->has('error') && $data->get('error')) {
                return response()->json([
                    'message' => $data->get('message'),
                ], 400);
            }

            return response()->json([
                'message' => 'Derivações encontradas com sucesso.',
                'data' => $data,
            ]);
        } catch (Exception $e) {
            Log::error("Erro ao buscar derivações do produto [{$code_product}]: " . $e->getMessage());

            return response()->json([
                'message' => 'Erro interno ao buscar derivações.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getStock(ProductService $magazord, string $code_product): JsonResponse
    {
        try {
            $data = $magazord->getProductStock($code_product);

            if ($data->has('error') && $data->get('error')) {
                return response()->json([
                    'message' => $data->get('message'),
                ], 400);
            }

            return response()->json([
                'message' => 'Estoque encontrado com sucesso.',
                'data' => $data,
            ]);
        } catch (Exception $e) {
            Log::error("Erro ao buscar estoque do produto [{$code_product}]: " . $e->getMessage());

            return response()->json([
                'message' => 'Erro interno ao buscar estoque.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getBrands(ProductService $magazord): JsonResponse
    {
        try {
            $data = $magazord->getBrands();

            if ($data->has('error') && $data->get('error')) {
                return response()->json([
                    'message' => $data->get('message'),
                ], 400);
            }

            return response()->json([
                'message' => 'Marcas encontradas com sucesso.',
                'data' => $data,
            ]);
        } catch (Exception $e) {
            Log::error("Erro ao buscar marcas: " . $e->getMessage());

            return response()->json([
                'message' => 'Erro interno ao buscar marcas.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getCategories(ProductService $magazord): JsonResponse
    {
        try {
            $data = $magazord->getCategories();

            if ($data->has('error') && $data->get('error')) {
                return response()->json([
                    'message' => $data->get('message'),
                ], 400);
            }

            return response()->json([
                'message' => 'Categorias encontradas com sucesso.',
                'data' => $data,
            ]);
        } catch (Exception $e) {
            Log::error("Erro ao buscar categorias: " . $e->getMessage());

            return response()->json([
                'message' => 'Erro interno ao buscar categorias.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getStores(ProductService $magazord): JsonResponse
    {
        try {
            $data = $magazord->getStores();

            if ($data->has('error') && $data->get('error')) {
                return response()->json([
                    'message' => $data->get('message'),
                ], 400);
            }

            return response()->json([
                'message' => 'Lojas encontradas com sucesso.',
                'data' => $data,
            ]);
        } catch (Exception $e) {
            Log::error("Erro ao buscar lojas: " . $e->getMessage());

            return response()->json([
                'message' => 'Erro interno ao buscar lojas.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getUnitsOfMeasurement(ProductService $magazord): JsonResponse
    {
        try {
            $data = $magazord->getUnitsOfMeasurement();

            if ($data->has('error') && $data->get('error')) {
                return response()->json([
                    'message' => $data->get('message'),
                ], 400);
            }

            return response()->json([
                'message' => 'Unidades de medida encontradas com sucesso.',
                'data' => $data,
            ]);
        } catch (Exception $e) {
            Log::error("Erro ao buscar unidades de medida: " . $e->getMessage());

            return response()->json([
                'message' => 'Erro interno ao buscar unidades de medida.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    private function errorResponse(string $message): Collection
    {
        return collect([
            'error' => true,
            'message' => $message,
        ]);
    }
}

