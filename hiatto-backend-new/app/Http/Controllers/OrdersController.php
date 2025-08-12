<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Orders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrdersController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Orders::query();

            if ($request->has('order_date') && !empty($request->order_date)) {
                $date = \DateTime::createFromFormat('d/m/Y', $request->order_date);
                if ($date) {
                    $query->whereDate('order_date', $date->format('Y-m-d'));
                }
            }
            if ($request->has('code') && !empty($request->code)) {
                $query->where('code', 'like', '%' . $request->code . '%');
            }
            if ($request->has('client_cpf') && !empty($request->client_cpf)) {
                $cpfLimpo = preg_replace('/\D/', '', $request->client_cpf);
                $query->where('client_cpf', 'like', '%' . $cpfLimpo . '%');
            }
            if ($request->has('client_name') && !empty($request->client_name)) {
                $query->where('client_name', 'like', '%' . $request->client_name . '%');
            }
            if ($request->has('situation') && !empty($request->situation)) {
                $situationMap = [
                    "Aprovado" => "aprovado",
                    "Em Aberto" => "em_aberto",
                    "Faturamento" => "faturado",
                    "Preparando Envio" => "preparando_envio",
                    "Cancelamento" => "cancelado",
                ];
                $backendSituation = $situationMap[$request->situation] ?? $request->situation;
                $query->where('situation', $backendSituation);
            }

            $limit = $request->input('limit', 10);
            $orders = $query->paginate($limit);

            $orders->getCollection()->transform(function ($order) {
                if ($order->derivacoes && is_string($order->derivacoes)) {
                    $order->derivacoes = json_decode($order->derivacoes, true);
                }
                return $order;
            });

            return response()->json($orders);
        } catch (\Exception $e) {
            Log::error('Erro ao listar pedidos', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_params' => $request->all()
            ]);

            return response()->json([
                'message' => 'Erro ao listar pedidos',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(OrderRequest $request, $code_order)
    {
        try {
            Log::info('Iniciando atualização de pedido', [
                'code' => $code_order,
                'request_data' => $request->all()
            ]);

            $order = Orders::where('code', $code_order)->first();

            if (!$order) {
                Log::warning('Pedido não encontrado para atualização', ['code' => $code_order]);
                return response()->json([
                    'message' => 'Pedido não encontrado',
                ], 404);
            }

            // Processar derivações - agora aceita tanto array de strings quanto array de objetos
            $derivacoes = $request->derivacoes;
            if (is_array($derivacoes)) {
                // Verificar se é array de objetos (novo formato) ou array de strings (formato antigo)
                if (!empty($derivacoes) && is_array($derivacoes[0])) {
                    // Novo formato: array de objetos com preço, quantidade, etc.
                    $derivacoes = array_filter($derivacoes, function ($item) {
                        return is_array($item) && !empty($item['codigo']) && !empty($item['nome']);
                    });
                } else {
                    // Formato antigo: array de strings - verificar se é string antes de usar trim
                    $derivacoes = array_filter($derivacoes, function ($item) {
                        return is_string($item) && !empty(trim($item));
                    });
                }
                $derivacoes = json_encode(array_values($derivacoes));
            }

            $updateData = [
                'code' => $request->code,
                'order_date' => $request->order_date,
                'client_name' => $request->client_name,
                'client_cpf' => $request->client_cpf,
                'situation' => $request->situation,
                'total_value' => $request->total_value ?? 0,
                'discount' => $request->discount ?? 0,
                'total_sale' => $request->total_sale ?? 0,
                'freight' => $request->freight ?? 0,
                'other_expenses' => $request->other_expenses ?? 0,
                'sale_date' => $request->sale_date,
                'delivery_forecast' => $request->delivery_forecast,
                'shipping_date' => $request->shipping_date,
                'derivacoes' => $derivacoes,
            ];

            Log::info('Dados preparados para atualização', [
                'update_data' => $updateData
            ]);

            $order->update($updateData);

            // Decodificar derivações para retorno
            if ($order->derivacoes && is_string($order->derivacoes)) {
                $order->derivacoes = json_decode($order->derivacoes, true);
            }

            Log::info('Pedido atualizado com sucesso', [
                'order_id' => $order->id,
                'order_code' => $order->code
            ]);

            return response()->json([
                'message' => 'Pedido atualizado com sucesso',
                'data' => $order,
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar pedido', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'code' => $code_order,
                'request_data' => $request->all()
            ]);

            return response()->json([
                'message' => 'Erro ao atualizar pedido',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(OrderRequest $request)
    {
        try {
            Log::info('Iniciando criação de pedido', [
                'request_data' => $request->all()
            ]);

            // Processar derivações - agora aceita tanto array de strings quanto array de objetos
            $derivacoes = $request->derivacoes;
            if (is_array($derivacoes)) {
                // Verificar se é array de objetos (novo formato) ou array de strings (formato antigo)
                if (!empty($derivacoes) && is_array($derivacoes[0])) {
                    // Novo formato: array de objetos com preço, quantidade, etc.
                    $derivacoes = array_filter($derivacoes, function ($item) {
                        return is_array($item) && !empty($item['codigo']) && !empty($item['nome']);
                    });
                } else {
                    // Formato antigo: array de strings - verificar se é string antes de usar trim
                    $derivacoes = array_filter($derivacoes, function ($item) {
                        return is_string($item) && !empty(trim($item));
                    });
                }
                $derivacoes = json_encode(array_values($derivacoes));
            }

            $orderData = [
                'code' => $request->code,
                'order_date' => $request->order_date,
                'client_name' => $request->client_name,
                'client_cpf' => $request->client_cpf,
                'situation' => $request->situation,
                'total_value' => $request->total_value ?? 0,
                'discount' => $request->discount ?? 0,
                'total_sale' => $request->total_sale ?? 0,
                'freight' => $request->freight ?? 0,
                'other_expenses' => $request->other_expenses ?? 0,
                'sale_date' => $request->sale_date,
                'delivery_forecast' => $request->delivery_forecast,
                'shipping_date' => $request->shipping_date,
                'derivacoes' => $derivacoes,
            ];

            Log::info('Dados preparados para criação', [
                'order_data' => $orderData
            ]);

            $order = Orders::create($orderData);

            // Decodificar derivações para retorno
            if ($order->derivacoes && is_string($order->derivacoes)) {
                $order->derivacoes = json_decode($order->derivacoes, true);
            }

            Log::info('Pedido criado com sucesso', [
                'order_id' => $order->id,
                'order_code' => $order->code
            ]);

            return response()->json([
                'message' => 'Pedido cadastrado com sucesso',
                'data' => $order,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Erro ao cadastrar pedido', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'message' => 'Erro ao cadastrar pedido',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($code)
    {
        try {
            $order = Orders::where('code', $code)->first();

            if (!$order) {
                return response()->json([
                    'message' => 'Pedido não encontrado',
                ], 404);
            }

            // Decodificar derivações para retorno
            if ($order->derivacoes && is_string($order->derivacoes)) {
                $order->derivacoes = json_decode($order->derivacoes, true);
            }

            return response()->json([
                'message' => 'Pedido encontrado com sucesso',
                'data' => $order,
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao buscar pedido', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'code' => $code
            ]);

            return response()->json([
                'message' => 'Erro ao buscar pedido',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($code)
    {
        try {
            $order = Orders::where('code', $code)->first();

            if (!$order) {
                return response()->json([
                    'message' => 'Pedido não encontrado',
                ], 404);
            }

            $order->delete();

            return response()->json([
                'message' => 'Pedido excluído com sucesso',
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao excluir pedido', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'code' => $code
            ]);

            return response()->json([
                'message' => 'Erro ao excluir pedido',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
