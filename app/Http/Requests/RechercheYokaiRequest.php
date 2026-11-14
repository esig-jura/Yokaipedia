<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RechercheYokaiRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'pays' => ['nullable', 'integer', 'exists:pays,id'],
            'danger' => ['nullable', 'integer', 'exists:dangers,id'],
            'tri' => ['nullable', 'in:nom_asc,nom_desc,danger_asc,danger_desc'],
        ];
    }
}
