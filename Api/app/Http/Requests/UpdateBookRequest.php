<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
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
        $bookId = $this->route('book')->id;
        return [
            'title' => 'sometimes|required|string|max:255',
            'authors' => 'sometimes|required|string|max:255',
            'genre' => 'sometimes|required|string|max:100',
            'code' => 'sometimes|required|string|unique:books,code,' . $bookId,
            'publication_year' => 'nullable|digits:4|integer|min:1000|max:' . date('Y'),
            'available_copies' => 'nullable|integer|min:0',
            'total_copies' => 'nullable|integer|min:0',
            'description' => 'nullable|string|max:1000',
            'cover_image' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'El título es obligatorio.',
            'authors.required' => 'Los autores son obligatorios.',
            'genre.required' => 'El género es obligatorio.',
            'code.required' => 'El código es obligatorio.',
            'code.unique' => 'Este código ya está registrado.',
            'publication_year.digits' => 'El año debe tener 4 dígitos.',
            'publication_year.max' => 'El año no puede ser mayor al año actual.',
        ];
    }
}
