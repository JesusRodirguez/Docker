<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductsRequest extends FormRequest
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
        $IsUpdate = $this->isMethod('put') || $this->isMethod('Patch');
        return [
            'name' =>$IsUpdate ? 'sometimes|string|max=255' : 'required|string|max:255',
            'description' => 'nullable|string',
            'prince' => $IsUpdate ? 'sometimes|numeric|min:0' : 'required|string|min:0',
            'stock' => $IsUpdate ? 'sometimes|integer|min:0' : 'required|integer|min:0',
        ];
    }

    public function mensages() : array 
    {
        return[
            'name.required' => 'El nombre del producto es obligatorio.',
            'name.string' => 'El nombre del producto debe ser una cadena de texto.',
            'name.max' => 'El nombre del producto no puede exceder los 255 caracteres.',
            'description.string' => 'La descripción del producto debe ser una cadena de texto.',
            'price.required' => 'El precio del producto es obligatorio.',
            'price.numeric' => 'El precio del producto debe ser un número.',
            'price.min' => 'El precio del producto no puede ser negativo.',
            'stock.required' => 'La cantidad en stock es obligatoria.',
            'stock.integer' => 'La cantidad en stock debe ser un número entero.',
            'stock.min' => 'La cantidad en stock no puede ser negativa.',
        ];
    }
}
