<?php

namespace App\Http\Controllers;

use App\Models\Movimentacao;
use Illuminate\Http\Request;

class MovementController extends Controller
{
    // public function index(){
    //     $mov = Movimentacao::All();
    //     return response()->json([
    //         'items' => $mov,
    //     ]);
    // }
    public function index(Request $request)
    {
        try {
            $query = Movimentacao::query();


            if ($request->filled('codigo_produto')) {
                $query->where('product_code', 'like', '%' . $request->codigo_produto . '%');
            }


            if ($request->filled('name')) {
                $query->where('name', 'like', '%' . $request->name . '%');
            }

            if ($request->filled('tipo_movimentacao')) {
                $query->where('movement_type', $request->tipo_movimentacao);
            }


            if ($request->filled('codigo_romaneio')) {
                $query->where('shipment_code', 'like', '%' . $request->codigo_romaneio . '%');
            }


            if ($request->filled('data_inicial')) {
                $query->whereDate('created_at', '>=', $request->data_inicial);
            }


            if ($request->filled('data_final')) {
                $query->whereDate('created_at', '<=', $request->data_final);
            }


            $query->orderBy('created_at', 'desc');


            $perPage = $request->get('per_page', 10);
            $page = $request->get('page', 1);

            $movimentacoes = $query->paginate($perPage, ['*'], 'page', $page);


            $movimentacoesFormatadas = $movimentacoes->getCollection()->map(function ($movimentacao) {
                $tipoCodigo = strtolower($movimentacao->movement_type) === 'entrada' ? 1 : 2;
                return [
                    'id' => $movimentacao->id,
                    'codigo_romaneio' => $movimentacao->shipment_code,
                    'codigo_produto' => $movimentacao->product_code,
                    'nome_produto' => $movimentacao->name,
                    'data_criacao' => $movimentacao->created_at->format('d/m/Y H:i:s'),
                    'data_criacao_iso' => $movimentacao->created_at->toISOString(),
                    'tipo' => $tipoCodigo === 1 ? 'Entrada' : 'Saída',

                    'nota_fiscal' => $movimentacao->invoice,
                    'observacao' => $movimentacao->observation,
                ];
            });

            return response()->json([
                'message' => 'Movimentações encontradas com sucesso',
                'data' => [
                    'data' => $movimentacoesFormatadas,
                    'current_page' => $movimentacoes->currentPage(),
                    'last_page' => $movimentacoes->lastPage(),
                    'per_page' => $movimentacoes->perPage(),
                    'total' => $movimentacoes->total(),
                    'from' => $movimentacoes->firstItem(),
                    'to' => $movimentacoes->lastItem(),
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao buscar movimentações: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    /**
     * Formatar o tipo de movimentação para exibição
     */
    private function formatarTipoMovimentacao($tipo)
    {
        switch ($tipo) {
            case 1:
            case '1':
                return 'Entrada';
            case 2:
            case '2':
                return 'Saída';
            default:
                return 'Indefinido';
        }
    }

    public function store(Request $request)
    {
        try {

            $request->validate([
                'codigo_produto' => 'required|string|max:255',
                'name' => 'nullable|string|max:255',
                'tipo_movimentacao' => 'required|in:1,2',
                'nota_fiscal' => 'nullable|string|max:255',
                'observacao' => 'nullable|string|max:1000',
            ]);


            $anoAtual = now()->format('Y');
            $totalMovimentacoesAno = Movimentacao::whereYear('created_at', $anoAtual)->count();
            $proximoNumero = $totalMovimentacoesAno + 1;
            $numeroFormatado = str_pad($proximoNumero, $proximoNumero < 10 ? 6 : 5, '0', STR_PAD_LEFT);
            $codigoRomaneio = $anoAtual . $numeroFormatado;

            $movimentacao = Movimentacao::create([
                'shipment_code' => $codigoRomaneio,
                'product_code' => $request->codigo_produto,
                'name' => $request->name ?? '',
                'movement_type' => $request->tipo_movimentacao,
                'invoice' => $request->nota_fiscal,
                'observation' => $request->observacao,
            ]);

            return response()->json([
                'message' => 'Movimentação criada com sucesso',
                'data' => [
                    'id' => $movimentacao->id,
                    'codigo_romaneio' => $movimentacao->shipment_code,
                    'codigo_produto' => $movimentacao->product_code,
                    'nome_produto' => $movimentacao->name,
                    'tipo' => $this->formatarTipoMovimentacao($movimentacao->movement_type),
                    'data_criacao' => $movimentacao->created_at->format('d/m/Y H:i:s'),
                ]
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao criar movimentação: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $movimentacao = Movimentacao::findOrFail($id);

            return response()->json([
                'message' => 'Movimentação encontrada',
                'data' => [
                    'id' => $movimentacao->id,
                    'codigo_romaneio' => $movimentacao->shipment_code,
                    'codigo_produto' => $movimentacao->product_code,
                    'nome_produto' => $movimentacao->name,
                    'data_criacao' => $movimentacao->created_at->format('d/m/Y H:i:s'),
                    'tipo' => $this->formatarTipoMovimentacao($movimentacao->movement_type),
                    'tipo_codigo' => $movimentacao->movement_type,
                    'nota_fiscal' => $movimentacao->invoice,
                    'observacao' => $movimentacao->observation,
                ]
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Movimentação não encontrada',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao buscar movimentação: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $movimentacao = Movimentacao::findOrFail($id);


            $request->validate([
                'codigo_produto' => 'sometimes|required|string|max:255',
                'name' => 'sometimes|nullable|string|max:255',
                'tipo_movimentacao' => 'sometimes|required|in:1,2',
                'nota_fiscal' => 'nullable|string|max:255',
                'observacao' => 'nullable|string|max:1000',
            ]);

            $movimentacao->update([
                'product_code' => $request->get('codigo_produto', $movimentacao->product_code),
                'name' => $request->get('name', $movimentacao->name),
                'movement_type' => $request->get('tipo_movimentacao', $movimentacao->movement_type),
                'invoice' => $request->get('nota_fiscal', $movimentacao->invoice),
                'observation' => $request->get('observacao', $movimentacao->observation),
            ]);

            return response()->json([
                'message' => 'Movimentação atualizada com sucesso',
                'data' => [
                    'id' => $movimentacao->id,
                    'codigo_romaneio' => $movimentacao->shipment_code,
                    'codigo_produto' => $movimentacao->product_code,
                    'nome_produto' => $movimentacao->name,
                    'tipo' => $this->formatarTipoMovimentacao($movimentacao->movement_type),
                    'data_criacao' => $movimentacao->created_at->format('d/m/Y H:i:s'),
                ]
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Movimentação não encontrada',
            ], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao atualizar movimentação: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $movimentacao = Movimentacao::findOrFail($id);
            $movimentacao->delete();

            return response()->json([
                'message' => 'Movimentação deletada com sucesso',
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Movimentação não encontrada',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao deletar movimentação: ' . $e->getMessage(),
            ], 500);
        }
    }
}
