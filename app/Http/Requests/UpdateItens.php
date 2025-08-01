<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItens extends FormRequest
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
            "name" => "required|min:3|max:255|unique:itens,name",
            "description" => "nullable|min:3|max:255",  
            "quantity" => "required|integer|min:0", 
            "status" => "in:active,inactive",
            "department_id" => "required|integer|exists:departments,id", 
        ];
    }
}
