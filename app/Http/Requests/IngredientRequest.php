<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IngredientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if (request()->isMethod('post')) {
            return [
                'name'        => 'required|unique:ingredients,name|regex:/^[\pL\s\-]+$/u|max:255',
                'description' => 'nullable|string',
                'unit'        => 'required|string|max:50',
            ];
        } elseif (request()->isMethod('put')) {
            return [
                'name'        => 'required|regex:/^[\pL\s\-]+$/u|unique:ingredients,name,' . $this->route('ingredient') . '|max:255',
                'description' => 'nullable|string',
                'unit'        => 'required|string|max:50',
            ];
        }
        return [];
    }
}
