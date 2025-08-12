<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
        ];
    }
}
