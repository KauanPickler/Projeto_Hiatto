<?php

namespace App\Services\Magazord;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class MagazordService
{
    public PendingRequest $api;

    public PendingRequest $api_2;

    public function __construct()
    {
        $this->api = Http::withBasicAuth(
            config('services.magazord.token'),
            config('services.magazord.password')
        )
            ->acceptJson()
            ->baseUrl(config('services.magazord.base_url'));

            $this->api_2 = Http::withBasicAuth(
                config('services.magazord.token'),
                config('services.magazord.password')
            )
                ->acceptJson()
                ->timeout(90)
                ->baseUrl(config('services.magazord.base_url_1'));
    }
    //////Buscar Marcas//////
    public function getBrands(int $page = 1): Collection|Response
    {
        try {
            $response = $this->api->get('/site/marca', ['page' => $page]);
            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Error fetching brands from Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar marcas: ' . $e->getMessage());
        }
    }


    //////Buscar Unidade de Medida//////
    public function getUnitsOfMeasurement(): Collection|Response
    {
        try {
            $response = $this->api->get('/site/unidadeMedida');
            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Error fetching brands from Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar unidade Medida: ' . $e->getMessage());
        }
    }




    //////Buscar Lojas//////
    public function getStores(int $page = 1): Collection|Response
    {
        try {
            $response = $this->api->get('/site/loja', ['page' => $page]);
            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Error fetching stores from Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar lojas: ' . $e->getMessage());
        }
    }



    //////Buscar Categorias//////
    public function getCategories(int $page = 1): Collection|Response
{
    try {
        $response = $this->api->get('/site/categoria', ['page' => $page]);

        $items = collect(data_get($response->json(), 'data.items', []));

        $tree = $this->buildCategoryTree($items);

        return collect($tree);
    } catch (Exception $e) {
        Log::error('Error fetching categories from Magazord', ['error' => $e->getMessage()]);
        return $this->errorResponse('Erro ao buscar Categoria: ' . $e->getMessage());
    }
}

    //Gerar a árvore de categorias
    // Método recursivo para construir a árvore de categorias
    private function buildCategoryTree(Collection $items, $parentId = null): array
    {
        return $items
            ->filter(fn($item) => $item['pai'] === $parentId)
            ->map(function ($item) use ($items) {
                return [
                    'id' => $item['id'],
                    'nome' => $item['nome'],
                    'children' => $this->buildCategoryTree($items, $item['id']),
                ];
            })->values()->toArray();
    }


    //////Buscar Caracteristicas//////
    public function getCharacteristics(int $page = 1): Collection|Response
    {
        try {
            $response = $this->api->get('/site/caracteristica', ['page' => $page]);
            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Error fetching stores from Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar Caracteristicas: ' . $e->getMessage());
        }
    }



    //////Buscar NCM//////
    public function getNCM(int $page = 1, ?string $code = null): Collection|Response
    {
        try {
            $query = ['page' => $page];
    
            if ($code) {
                $query['codigo'] = $code;
            }
    
            $response = $this->api->get('/site/ncm', $query);
    
            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar NCM do Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar NCM: ' . $e->getMessage());
        }
    }
    

    //////Buscar CEST//////
    public function getCEST(int $page = 1): Collection|Response
    {
        try {
            $response = $this->api->get('/site/cest', ['page' => $page]);
            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Error fetching stores from Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar CEST: ' . $e->getMessage());
        }
    }



    //////Buscar PIS//////
    public function getPIS(int $page = 1): Collection|Response
    {
        try {
            $response = $this->api->get('/faturamento/situacao-tributaria', ['page' => $page, 'tipo' => 2]);
            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Error fetching stores from Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar PIS: ' . $e->getMessage());
        }
    }



    //////Buscar COFINS//////
    public function getCOFINS(int $page = 1): Collection|Response
    {
        try {
            $response = $this->api->get('/faturamento/situacao-tributaria', ['page' => $page, 'tipo' => 3]);
            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Error fetching stores from Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar COFINS: ' . $e->getMessage());
        }
    }



    //////Listar Produtos//////
    public function getOneProduct(Request $request): Collection|Response|JsonResponse
    {
        try {
            $code = $request->query('code');
            $response = $this->api->get("/site/produto/{$code}");

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Error fetching product from Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar produto: ' . $e->getMessage());
        }
    }



    //////Adicionar Caracteristicas//////
    public function addCharacteristics(string $productCode, string $genre, array $collections, array $combos): Collection|Response
    {
        try {
            $payload = [
                'caracteristicas' => [
                    [
                        'caracteristica' => 2,
                        'valor' => $genre,
                    ],
                    [
                        'caracteristica' => 18,
                        'valor' => $collections,
                    ],
                    [
                        'caracteristica' => 17,
                        'valor' => $combos,
                    ],
                ],
            ];

            $response = $this->api->post("/site/produto/{$productCode}/caracteristica", $payload);

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao adicionar características ao produto na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao adicionar características: ' . $e->getMessage());
        }
    }



    //////Produto por preço//////
    public function getProductPrices(Request $request, int $priceTable = 1): Collection|Response
    {
        try {
            $params = [
                'tabelaPreco' => $priceTable,
                'produto' => $request->query('code'),
            ];

            $response = $this->api->get('/listPreco', $params);

            $data = $response->json('data') ?? $response->json();

            return collect($data);
        } catch (Exception $e) {
            Log::error('Erro ao buscar preços do produto na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar preços do produto: ' . $e->getMessage());
        }
    }


    //////Criar derivação de produto//////
    public function createProductDerivation(
        string $productCode,
        string $codeDerivation,
        string $name,
        array $derivations,
        array $stores
    ): Collection|Response {
        try {
            $payload = [
                'codigo' => $codeDerivation,
                'nome' => $name,
                'derivacoes' => collect($derivations)->map(function ($item) {
                    return [
                        'derivacao' => $item['id'],
                        'valor' => $item['value'],
                    ];
                })->toArray(),
                'lojas' => $stores,
            ];

            $response = $this->api->post("/site/produto/{$productCode}/derivacao", $payload);

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao criar derivação do produto na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao criar derivação: ' . $e->getMessage());
        }
    }



    //////Ver todos os produtos de uma derivação//////
    public function findAllProductsXDerivations(array $filters = []): Collection|Response
    {
        try {
            $query = [
                'limit' => $filters['limit'] ?? 10,
                'page' => $filters['page'] ?? 1,
                'order' => $filters['order'] ?? null,
                'orderDirection' => $filters['orderDirection'] ?? null,
                'tipoProduto' => $filters['productType'] ?? null,
                'codigo' => $filters['code'] ?? null,
                'nome' => $filters['name'] ?? null,
                'ativo' => $filters['active'] ?? null,
            ];

            // Remove campos nulos
            $query = array_filter($query, fn($value) => !is_null($value));

            $response = $this->api->get('/site/produtoDerivacoes', $query);

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar produtos com derivações da Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar produtos com derivações: ' . $e->getMessage());
        }
    }



    //////ver as variantes de um produto//////
    public function findAllProductDerivations(string $code, int $limit = 10, int $page = 1): Collection|Response
    {
        try {
            $query = [
                'limit' => $limit,
                'page' => $page,
            ];

            $response = $this->api->get("/site/produto/{$code}/derivacao", $query);

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar derivações do produto na Magazord', [
                'code' => $code,
                'error' => $e->getMessage(),
            ]);

            return $this->errorResponse('Erro ao buscar derivações do produto: ' . $e->getMessage());
        }
    }




    //////ver as variantes de um produto por code//////
    public function findOneProductDerivation(string $productCode, string $derivationCode): Collection|Response
    {
        try {
            $response = $this->api->get("/site/produto/{$productCode}/derivacao/{$derivationCode}");

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar derivação específica do produto na Magazord', [
                'product_code' => $productCode,
                'derivation_code' => $derivationCode,
                'error' => $e->getMessage(),
            ]);

            return $this->errorResponse('Erro ao buscar derivação do produto: ' . $e->getMessage());
        }
    }



    //////Editar produto de uma derivação//////
    public function updateProductDerivation(
        string $productCode,
        string $derivationCode,
        string $name,
        array $derivations,
        array $stores,
        bool $active,
        ?string $alternativeCode = null
    ): Collection|Response {
        try {
            $payload = [
                'codigo' => $derivationCode,
                'nome' => $name,
                'derivacoes' => array_map(function ($derivation) {
                    return [
                        'derivacao' => $derivation['id'] ?? $derivation['derivation'] ?? null,
                        'valor' => $derivation['value'],
                    ];
                }, $derivations),
                'lojas' => $stores,
                'ativo' => $active,
                'codigoAlternativo' => $alternativeCode,
            ];

            // Remove null values (ex: 'codigoAlternativo' se for null)
            $payload = array_filter($payload, fn($value) => !is_null($value));

            $response = $this->api->put("/site/produto/{$productCode}/derivacao/{$derivationCode}", $payload);

            // Supondo que a resposta seja algo simples com mensagem de status
            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao atualizar derivação do produto na Magazord', [
                'product_code' => $productCode,
                'derivation_code' => $derivationCode,
                'error' => $e->getMessage(),
            ]);

            return $this->errorResponse('Erro ao atualizar derivação do produto: ' . $e->getMessage());
        }
    }



    //////Deletar produto de uma derivação//////
    public function removeProductDerivation(string $productCode, string $derivationCode): bool
    {
        try {
            $response = $this->api->delete("/site/produto/{$productCode}/derivacao/{$derivationCode}");

            // Supondo que o status 200 ou 204 indica sucesso na exclusão
            return $response->successful();
        } catch (Exception $e) {
            Log::error('Erro ao remover derivação do produto na Magazord', [
                'product_code' => $productCode,
                'derivation_code' => $derivationCode,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }



    //////Adicionar Preço//////
    public function addPrices(string $codeDerivation, float $oldPrice, float $salePrice): Collection
    {
        $payload = [
            [
                'produto' => $codeDerivation,
                'tabelaPreco' => 1,
                'precoAntigo' => $oldPrice,
                'precoVenda' => $salePrice,
            ],
        ];

        try {
            $response = $this->api->post('/preco', $payload);

            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao adicionar preços na Magazord', [
                'codeDerivation' => $codeDerivation,
                'oldPrice' => $oldPrice,
                'salePrice' => $salePrice,
                'error' => $e->getMessage(),
            ]);

            return $this->errorResponse('Erro ao adicionar preços: ' . $e->getMessage());
        }
    }



    //////Ver depositos//////
    public function getDeposits(): Collection|Response
    {
        try {
            $response = $this->api->get('/estoqueLocalizacao/deposito');
            return collect($response->json()['data'] ?? $response->json());
        } catch (Exception $e) {
            Log::error('Erro ao buscar depósitos na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar depósitos: ' . $e->getMessage());
        }
    }



    //////Mover estoque//////
    public function moveStock(
        string $codeDerivation,
        int $deposit,
        int|float $amount,
        int $operationType, // 1 ou 2
        string $observation,
        float $moveValue
    ): Collection|Response {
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

        try {
            $response = $this->api->post('/estoque', $payload);


            return collect($response->json());
        } catch (Exception $e) {
            Log::error('Erro ao movimentar estoque na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao movimentar estoque: ' . $e->getMessage());
        }
    }



    /////Achar produto por derivação no estoque//////
    public function getProductDerivationStock(string $codeDerivation)
    {
        $params = [
            'produto' => $codeDerivation,
        ];

        try {
            $response = $this->api->get('/listEstoque', [
                'query' => $params,
            ]);

            $data = $response->json('data');

            if (empty($data)) {
                return null;
            }

            // Supondo que Stock::fromMap é um método estático que transforma array em entidade Stock
            // return Stock::fromMap($data[0]);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $response = $e->getResponse();
            $status = $response ? $response->getStatusCode() : 500;
            $message = $response ? json_decode($response->getBody()->getContents(), true)['message'] ?? $e->getMessage() : $e->getMessage();

            throw new \Exception("Erro {$status}: {$message}", $status);
        }
    }



    /////Ver movimentação de estoque//////
    public function getStockMovement($filters = []): array
    {
        // Normalização dos filtros
        if ($filters instanceof Request) {
            $filters = $filters->all();
        } elseif (!is_array($filters)) {
            $filters = [];
        }
    
        // Configuração padrão da paginação
        $page = max(1, (int)($filters['page'] ?? 1));
        $limit = min(100, max(1, (int)($filters['limit'] ?? 10))); // Limite máximo de 100 itens por página
    
        // Preparação dos parâmetros para a API Magazord
        $params = [
            'offset' => ($page - 1) * $limit,
            'limit' => $limit,
            'movimentacaoInicial' => $filters['movementId'] ?? null,
            'dataHoraMovimentacaoInicial' => isset($filters['startDate']) 
                ? $this->convertISODateToMagazordFormat($filters['startDate']) 
                : null,
            'dataHoraMovimentacaoFinal' => isset($filters['endDate']) 
                ? $this->convertISODateToMagazordFormat($filters['endDate']) 
                : null,
            // Adicione outros filtros conforme necessário
        ];
    
        // Remove parâmetros nulos
        $params = array_filter($params, fn($value) => $value !== null);
    
        try {
            $response = $this->api_2
                ->timeout(120) // Aumentei o timeout para 2 minutos
                ->retry(3, 100) // Tentar 3 vezes com intervalo de 100ms
                ->get('/listMovimentacaoEstoque', $params); // Note que mudei para passar os params diretamente
    
            if (!$response->successful()) {
                throw new \Exception("API Magazord retornou status {$response->status()}");
            }
    
            $responseData = $response->json();
    
            // Estrutura padrão de retorno
            return [
                'success' => true,
                'data' => $responseData['data'] ?? [],
                'total' => $responseData['total'] ?? count($responseData['data'] ?? []),
                'page' => $page,
                'per_page' => $limit,
                'last_page' => isset($responseData['total']) 
                    ? ceil($responseData['total'] / $limit) 
                    : 1,
            ];
    
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $errorResponse = $this->handleGuzzleException($e);
            Log::error("Erro na requisição Magazord", $errorResponse['log_context']);
            
            return [
                'success' => false,
                'error' => $errorResponse['user_message'],
                'data' => [],
                'total' => 0
            ];
            
        } catch (\Exception $e) {
            Log::error("Erro inesperado ao acessar API Magazord", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'error' => "Erro interno ao processar a requisição",
                'data' => [],
                'total' => 0
            ];
        }
    }
    
    

    protected function handleGuzzleException(\GuzzleHttp\Exception\RequestException $e): array
    {
        $response = $e->getResponse();
        
        if (!$response) {
            return [
                'user_message' => "Não foi possível conectar ao servidor Magazord",
                'log_context' => [
                    'error' => $e->getMessage(),
                    'exception' => get_class($e),
                    'trace' => $e->getTraceAsString()
                ]
            ];
        }
    
        $statusCode = $response->getStatusCode();
        $responseBody = json_decode($response->getBody()->getContents(), true) ?: $response->getBody()->getContents();
    
        return [
            'user_message' => "Erro na API Magazord (Status $statusCode)",
            'log_context' => [
                'status_code' => $statusCode,
                'response' => $responseBody,
                'error' => $e->getMessage(),
                'exception' => get_class($e)
            ]
        ];
    }

    private function convertISODateToMagazordFormat(string $isoDate): string
    {

        $date = new \DateTime($isoDate);
        return $date->format('d/m/Y H:i:s');
    }

    //////Achar produto por caracteristica//////
    public function getProductCharacteristics(string $code): Collection|Response
    {
        try {
            $response = $this->api->get("/site/produto/{$code}/caracteristica");

            $data = $response->json('data') ?? $response->json();

            return collect($data);
        } catch (Exception $e) {
            Log::error('Erro ao buscar características do produto na Magazord', ['error' => $e->getMessage()]);
            return $this->errorResponse('Erro ao buscar características do produto: ' . $e->getMessage());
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
