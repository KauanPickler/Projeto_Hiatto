<?php

namespace App\Services;

use App\Services\Magazord\MagazordService;
use Illuminate\Support\Facades\Log;

class ProductValidationService
{
    protected $magazordService;

    public function __construct(MagazordService $magazordService)
    {
        $this->magazordService = $magazordService;
    }

    /**
     * Valida se o NCM existe na API da Magazord.
     */
    public function validateNCM(string $ncm): bool
    {
        try{
        return $this->validateFiscalCode(
            fn($page) => $this->magazordService->getNCM($page),
            $ncm,
            'NCM'
        );
    }catch (\Exception $e) {
        Log::error("Erro ao validar NCM: " . $e->getMessage());
        throw new \Exception("Erro ao validar NCM: " . $e->getMessage());
    }
    }

    /**
     * Valida se o CEST existe na API da Magazord.
     */
    public function validateCEST(string $cest): bool
    {
        try{
        return $this->validateFiscalCode(
            fn($page) => $this->magazordService->getCEST($page),
            $cest,
            'CEST'
        );
    }catch (\Exception $e) {
        Log::error("Erro ao validar CEST: " . $e->getMessage());
        throw new \Exception("Erro ao validar CEST: " . $e->getMessage());
    }
    }

    /**
     * Valida se o COFINS existe na API da Magazord.
     */
    public function validateCOFINS(string $codigo, string $descricao)
{
    try{
    $response = $this->magazordService->getCofins();

    $items = data_get($response, 'data.items', []);


    $exists = collect($items)->contains(function ($item) use ($codigo, $descricao) {
        return $item['codigo'] === $codigo && $item['nome'] === $descricao;
    });

    if (!$exists) {
        throw new \Exception("COFINS inválido: código ou descrição não encontrado.");
    }
}catch (\Exception $e) {
    Log::error("Erro ao validar COFINS: " . $e->getMessage());
    throw new \Exception("Erro ao validar COFINS: " . $e->getMessage());
}
}

    /**
     * Valida se o PIS existe na API da Magazord.
     */
    public function validatePIS(string $pis): bool
    {
        try{
        return $this->validateFiscalCode(
            fn($page) => $this->magazordService->getPIS($page),
            $pis,
            'PIS'
        );
    }catch (\Exception $e) {
        Log::error("Erro ao validar PIS: " . $e->getMessage());
        throw new \Exception("Erro ao validar PIS: " . $e->getMessage());
    }
    }

    /**
     * Função genérica de validação para evitar repetição de código.
     */
    protected function validateFiscalCode(callable $fetchFunction, string $code, string $label): bool
{
    try {
        for ($page = 1; $page <= 5; $page++) {
            $response = $fetchFunction($page);

            $items = data_get($response, 'data.items', []);
            $found = collect($items)->where('codigo', $code)->count() > 0;

            if ($found) {
                return true;
            }
        }

        throw new \Exception("{$label} {$code} não encontrado na API.");
    } catch (\Exception $e) {
        Log::error("Erro ao validar {$label}: " . $e->getMessage());
        throw new \Exception("Erro ao validar {$label}: " . $e->getMessage());
    }
}

    /**
     * Exemplo de método adicional: encontrar produto ou lançar exceção.
     */
    public function findProductOrFail(string $code)
    {
        $product = \App\Models\Products::where('code', $code)->first();

        if (!$product) {
            throw new \App\Exceptions\Product\ProductNotFoundException("Produto com código {$code} não encontrado", 404);
        }

        return $product;
    }
}
