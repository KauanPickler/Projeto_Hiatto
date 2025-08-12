<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
            padding: 10px 0;
        }
        
        .info {
            margin-bottom: 20px;
            font-size: 11px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: middle;
        }
        
        th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .total-row {
            background-color: #f9f9f9;
            font-weight: bold;
        }
        
        .currency {
            text-align: right;
        }
        
        .footer {
            margin-top: 30px;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
        
        .empty-row {
            background-color: #fafafa;
        }
        
        .empty-cell {
            text-align: center;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
    </div>
    
    <div class="info">
        <p><strong>Produto:</strong> {{ $product_code }}</p>
        <p><strong>Data de geração:</strong> {{ $generated_at }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Código</th>
                <th style="width: 30%;">Descrição</th>
                <th style="width: 10%;">Estoque</th>
                <th style="width: 15%;">Preço de custo</th>
                <th style="width: 15%;">Custo de estoque</th>
                <th style="width: 15%;">Preço de venda</th>
                <th style="width: 15%;">Valor total do estoque</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr class="{{ empty($item->descricao) ? 'empty-row' : '' }}">
                    <td>{{ $item->codigo ?? '' }}</td>
                    <td>{{ $item->descricao ?? '' }}</td>
                    <td class="text-center">
                        @if(isset($item->estoque) && $item->estoque !== null)
                            {{ number_format($item->estoque, 0, ',', '.') }}
                        @else
                            <span class="empty-cell">-</span>
                        @endif
                    </td>
                    <td class="currency">
                        @if(isset($item->preco_custo) && $item->preco_custo > 0)
                            R$ {{ number_format($item->preco_custo, 2, ',', '.') }}
                        @else
                            <span class="empty-cell">-</span>
                        @endif
                    </td>
                    <td class="currency">
                        @if(isset($item->custo_estoque) && $item->custo_estoque > 0)
                            R$ {{ number_format($item->custo_estoque, 2, ',', '.') }}
                        @else
                            <span class="empty-cell">-</span>
                        @endif
                    </td>
                    <td class="currency">
                        @if(isset($item->preco_venda) && $item->preco_venda > 0)
                            R$ {{ number_format($item->preco_venda, 2, ',', '.') }}
                        @else
                            <span class="empty-cell">-</span>
                        @endif
                    </td>
                    <td class="currency">
                        @if(isset($item->valor_total_estoque) && $item->valor_total_estoque > 0)
                            R$ {{ number_format($item->valor_total_estoque, 2, ',', '.') }}
                        @else
                            <span class="empty-cell">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center empty-cell">
                        Nenhum item encontrado
                    </td>
                </tr>
            @endforelse
            
            <!-- Linha de Total -->
            <tr class="total-row">
                <td colspan="2" class="text-center"><strong>Total</strong></td>
                <td class="text-center">
                    <strong>{{ number_format($totals['total_estoque'] ?? 0, 0, ',', '.') }}</strong>
                </td>
                <td class="empty-cell">-</td>
                <td class="currency">
                    <strong>R$ {{ number_format($totals['total_custo_estoque'] ?? 0, 2, ',', '.') }}</strong>
                </td>
                <td class="empty-cell">-</td>
                <td class="currency">
                    <strong>R$ {{ number_format($totals['total_valor_estoque'] ?? 0, 2, ',', '.') }}</strong>
                </td>
            </tr>
        </tbody>
    </table>
    
    <div class="footer">
        <p>Relatório gerado automaticamente em {{ $generated_at }}</p>
    </div>
</body>
</html>
