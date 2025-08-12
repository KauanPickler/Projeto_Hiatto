<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DerivationsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
        return [
            'code_derivation' => 'required|string|unique:product_derivations,code_derivation',
            'name' => 'required|string',
            'quantity' => 'required|integer',
            'color' => 'required|string',
            'size' => 'required|string',
            'cost_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
        ];
    }
}
