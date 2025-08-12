<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request. //
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $code_order = $this->route('code_order');
        $rules = [
            'code' => 'required|string|unique:orders,code,' . $code_order . ',code',
            'order_date' => 'required|date',
            'client_name' => 'required|string|max:255',
            'client_cpf' => 'required|string|min:11|max:14',
            'situation' => 'required|in:aprovado,em_analise,em_aberto,faturado,cancelado',
            'total_value' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'total_sale' => 'required|numeric|min:0',
            'freight' => 'nullable|numeric|min:0',
            'other_expenses' => 'nullable|numeric|min:0',
            'sale_date' => 'nullable|date',
            'delivery_forecast' => 'nullable|date',
            'shipping_date' => 'nullable|date',
            'derivacoes' => 'nullable|array',
            // Removida a validação 'derivacoes.*' => 'nullable|string|max:255' que causava o erro
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $currentCode = $this->route('code_order');
            $rules['code'] = 'required|string|max:30' . $currentCode . ',code';
        } else {
            $rules['code'] = 'required|string|max:30|unique:orders,code';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'O código do pedido é obrigatório.',
            'code.unique' => 'Este código de pedido já existe.',
            'code.max' => 'O código do pedido não pode ter mais de 30 caracteres.',
            'order_date.required' => 'A data do pedido é obrigatória.',
            'order_date.date' => 'A data do pedido deve ser uma data válida.',
            'client_name.required' => 'O nome do cliente é obrigatório.',
            'client_name.max' => 'O nome do cliente não pode ter mais de 255 caracteres.',
            'client_cpf.required' => 'O CPF do cliente é obrigatório.',
            'client_cpf.min' => 'O CPF deve ter pelo menos 11 dígitos.',
            'client_cpf.max' => 'O CPF não pode ter mais de 14 caracteres.',
            'situation.required' => 'A situação do pedido é obrigatória.',
            'situation.in' => 'A situação deve ser: aprovado, em_analise, em_aberto, faturado ou cancelado.',
            'total_value.numeric' => 'O valor total deve ser um número.',
            'total_value.min' => 'O valor total não pode ser negativo.',
            'total_sale.required' => 'O valor do pedido é obrigatório.',
            'total_sale.numeric' => 'O valor do pedido deve ser um número.',
            'total_sale.min' => 'O valor do pedido não pode ser negativo.',
            'discount.numeric' => 'O desconto deve ser um número.',
            'discount.min' => 'O desconto não pode ser negativo.',
            'freight.numeric' => 'O frete deve ser um número.',
            'freight.min' => 'O frete não pode ser negativo.',
            'other_expenses.numeric' => 'As outras despesas devem ser um número.',
            'other_expenses.min' => 'As outras despesas não podem ser negativas.',
            'sale_date.date' => 'A data da venda deve ser uma data válida.',
            'delivery_forecast.date' => 'A previsão de entrega deve ser uma data válida.',
            'shipping_date.date' => 'A data de envio deve ser uma data válida.',
            'derivacoes.array' => 'As derivações devem ser um array.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'code' => 'código do pedido',
            'order_date' => 'data do pedido',
            'client_name' => 'nome do cliente',
            'client_cpf' => 'CPF do cliente',
            'situation' => 'situação',
            'total_value' => 'valor total',
            'discount' => 'desconto',
            'total_sale' => 'valor do pedido',
            'freight' => 'frete',
            'other_expenses' => 'outras despesas',
            'sale_date' => 'data da venda',
            'delivery_forecast' => 'previsão de entrega',
            'shipping_date' => 'data de envio',
            'derivacoes' => 'derivações',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('client_cpf')) {
            $cpfOriginal = $this->client_cpf;
            $cpfLimpo = preg_replace('/\D/', '', $this->client_cpf);

            if (strlen($cpfLimpo) === 11) {
                $this->merge([
                    'client_cpf' => $cpfOriginal
                ]);
            }
        }

        $numericFields = ['total_value', 'discount', 'total_sale', 'freight', 'other_expenses'];
        foreach ($numericFields as $field) {
            if ($this->has($field) && is_string($this->$field) && $this->$field !== '') {
                $this->merge([
                    $field => (float) $this->$field
                ]);
            }
        }

        // CORREÇÃO: Verificar se as derivações são strings antes de usar trim()
        if ($this->has('derivacoes') && is_array($this->derivacoes)) {
            $derivacoesFiltradas = array_filter($this->derivacoes, function ($item) {
                // Verificar se é string antes de usar trim()
                if (is_string($item)) {
                    return !empty(trim($item));
                }
                // Se for array (novo formato), verificar se tem dados válidos
                if (is_array($item)) {
                    return !empty($item['codigo']) && !empty($item['nome']);
                }
                return false;
            });
            $this->merge([
                'derivacoes' => array_values($derivacoesFiltradas)
            ]);
        }
    }

    /**
     *
     * @param  \Illuminate\Validation\Validator 
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->has('client_cpf')) {
                $cpf = preg_replace('/\D/', '', $this->client_cpf);

                if (strlen($cpf) !== 11) {
                    $validator->errors()->add('client_cpf', 'O CPF deve ter exatamente 11 dígitos.');
                    return;
                }

                if (preg_match('/(\d)\1{10}/', $cpf)) {
                    $validator->errors()->add('client_cpf', 'O CPF informado é inválido.');
                    return;
                }

                if (!$this->validarCPF($cpf)) {
                    $validator->errors()->add('client_cpf', 'O CPF informado é inválido.');
                }
            }
        });
    }

    /**
     *
     * @param string $cpf
     * @return bool
     */
    private function validarCPF($cpf)
    {
        $soma = 0;
        for ($i = 0; $i < 9; $i++) {
            $soma += intval($cpf[$i]) * (10 - $i);
        }
        $resto = $soma % 11;
        $digito1 = ($resto < 2) ? 0 : 11 - $resto;

        if (intval($cpf[9]) !== $digito1) {
            return false;
        }

        $soma = 0;
        for ($i = 0; $i < 10; $i++) {
            $soma += intval($cpf[$i]) * (11 - $i);
        }
        $resto = $soma % 11;
        $digito2 = ($resto < 2) ? 0 : 11 - $resto;

        return intval($cpf[10]) === $digito2;
    }
}
