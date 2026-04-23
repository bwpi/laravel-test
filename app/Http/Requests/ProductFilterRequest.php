<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;

class ProductFilterRequest extends FormRequest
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
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:255'],
            'price_from' => ['nullable', 'numeric', 'min:0'],
            'price_to' => ['nullable', 'numeric', 'min:0'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'in_stock' => ['nullable', 'in:true,false,1,0'],
            'rating_from' => ['nullable', 'numeric', 'between:0,5'],
            'sort' => ['nullable', 'string', 'in:price_asc,price_desc,rating_desc,newest'],
            'per_page' => ['nullable', 'integer', 'between:5,100'],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $priceFrom = $this->input('price_from');
            $priceTo = $this->input('price_to');

            if ($priceFrom !== null && $priceTo !== null && (float)$priceFrom > (float)$priceTo) {
                $validator->errors()->add(
                    'price_range',
                    'Цена от не может быть больше цены до.'
                );
            }
        });
    }

    /**
     * Кастомные сообщения об ошибках.
     */
    public function messages(): array
    {
        return [
            'q.max' => 'Поисковый запрос не должен превышать 255 символов.',
            'price_from.numeric' => 'Цена от должна быть числом.',
            'price_to.numeric' => 'Цена до должна быть числом.',
            'category_id.exists' => 'Выбранная категория не существует.',
            'in_stock' => 'Параметр в наличии должен быть boolean (true/false или 1/0).',
            'rating_from.between' => 'Рейтинг должен быть от 0 до 5.',
            'sort' => 'Недопустимое значение сортировки. Допустимые: rice_asc, price_desc, rating_desc, newest',
            'per_page.between' => 'Количество записей на странице должно быть от 5 до 100.'            
        ];
    }
}
