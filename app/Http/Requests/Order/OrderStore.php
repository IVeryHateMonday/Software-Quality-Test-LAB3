<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class OrderStore extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => 'required|string',
            'book_id' => 'required|string',
            'customer_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status' => 'error',
                'message' => 'Помилка валідації замовлення',
                'errors' => $validator->errors(),
            ], 422)
        );
    }

    public function messages(): array
    {
        return [
            'book_id.required' => 'ID книги є обов’язковим.',
            'customer_name.required' => 'Ім’я покупця є обов’язковим.',
            'quantity.required' => 'Кількість є обов’язковою.',
        ];
    }
}
