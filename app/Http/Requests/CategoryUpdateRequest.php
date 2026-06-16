<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CategoryUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //

            'parent_id' => [
                'nullable',
                'exists:categories,id'
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                'unique:categories,code'
            ],

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'level' => [
                'required',
                'integer',
                'between:1,3'
            ]
        ];
    }
}
