<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RecipeRequest extends FormRequest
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
                'name'              => 'required|unique:recipes,name|regex:/^[\pL\s\d\-\s]+$/u|max:255',
                'description'       => 'nullable|string',
                'instructions'      => 'nullable|string',
                'prep_time_minutes' => 'required|integer|min:1',
                'ingredients'                => 'nullable|array',
                'ingredients.*.selected'     => 'nullable',
                'ingredients.*.quantity'     => 'nullable|string|max:50',
                'ingredients.*.unit'         => 'nullable|string|max:50',
            ];
        } elseif (request()->isMethod('put')) {
            return [
                'name'              => 'required|regex:/^[\pL\s\d\-\s]+$/u|unique:recipes,name,' . $this->route('recipe') . '|max:255',
                'description'       => 'nullable|string',
                'instructions'      => 'nullable|string',
                'prep_time_minutes' => 'required|integer|min:1',
                'ingredients'                => 'nullable|array',
                'ingredients.*.selected'     => 'nullable',
                'ingredients.*.quantity'     => 'nullable|string|max:50',
                'ingredients.*.unit'         => 'nullable|string|max:50',
            ];
        }
        return [];
    }
}
