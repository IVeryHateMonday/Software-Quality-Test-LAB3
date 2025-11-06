<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class BookUpdate extends FormRequest
{
    /**
     * Чи авторизований користувач робити запит
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валідації для оновлення книги
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'quantity' => 'sometimes|integer|min:0',
            'description' => 'sometimes|nullable|string|max:1000',
        ];
    }

    /**
     * Відповідь у форматі JSON при помилках валідації
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status' => 'error',
                'message' => 'Помилка валідації даних при оновленні книги',
                'errors' => $validator->errors(),
            ], 422)
        );
    }

    /**
     * Повідомлення про помилки
     */
    public function messages(): array
    {
        return [
            'title.string' => 'Назва книги має бути текстом.',
            'title.max' => 'Назва книги не може перевищувати 255 символів.',

            'price.numeric' => 'Ціна має бути числом.',
            'price.min' => 'Ціна не може бути від’ємною.',

            'quantity.integer' => 'Кількість має бути цілим числом.',
            'quantity.min' => 'Кількість не може бути від’ємною.',

            'description.string' => 'Опис має бути текстом.',
            'description.max' => 'Опис не може перевищувати 1000 символів.',
        ];
    }
}
