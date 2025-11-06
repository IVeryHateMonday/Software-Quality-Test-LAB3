<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;


class BookStore extends FormRequest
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
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',

        ];
    }
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status' => 'error',
                'message' => 'Помилка валідації даних',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
    public function messages(): array
    {
        return [
            'title.required' => 'Поле "Назва книги" є обов’язковим.',
            'title.string' => 'Назва книги має бути текстом.',
            'title.max' => 'Назва книги не може перевищувати 255 символів.',

            'price.required' => 'Поле "Ціна" є обов’язковим.',
            'price.numeric' => 'Ціна має бути числом.',
            'price.min' => 'Ціна не може бути від’ємною.',

            'quantity.required' => 'Поле "Кількість" є обов’язковим.',
            'quantity.integer' => 'Кількість має бути цілим числом.',
            'quantity.min' => 'Кількість не може бути від’ємною.',

            'description.string' => 'Опис має бути текстом.',
            'description.max' => 'Опис не може перевищувати 1000 символів.',
        ];
    }

}
