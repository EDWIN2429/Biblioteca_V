<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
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
            'user_id' => 'required|exists:users,id',
            'book_ids' => 'required|array|min:1',
            'book_ids.*' => 'exists:books,id',
            'loan_date' => 'nullable|date',
            'return_date' => 'nullable|date|after:loan_date',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'El usuario es obligatorio.',
            'user_id.exists' => 'El usuario seleccionado no existe.',
            'book_ids.required' => 'Debe seleccionar al menos un libro.',
            'book_ids.array' => 'Los libros deben ser enviados como una lista.',
            'book_ids.min' => 'Debe seleccionar al menos un libro.',
            'book_ids.*.exists' => 'Uno o más libros seleccionados no existen.',
            'loan_date.date' => 'La fecha de préstamo debe tener un formato válido.',
            'return_date.date' => 'La fecha de devolución debe tener un formato válido.',
            'return_date.after' => 'La fecha de devolución debe ser posterior a la fecha de préstamo.',
        ];
    }
}
