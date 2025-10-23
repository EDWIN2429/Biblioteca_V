<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLoanRequest extends FormRequest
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
            'book_ids' => 'required|array|min:1',
            'book_ids.*' => 'exists:books,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'book_ids.required' => 'Debe seleccionar al menos un libro para devolver.',
            'book_ids.array' => 'Los libros deben ser enviados como una lista.',
            'book_ids.min' => 'Debe seleccionar al menos un libro para devolver.',
            'book_ids.*.exists' => 'Uno o más libros seleccionados no existen.',
        ];
    }
}
