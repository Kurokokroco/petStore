<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProductIndexRequest extends FormRequest
{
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
            'category' => [
                'nullable',
                'string',
                Rule::exists('categories', 'slug')->where('is_active', true),
            ],
            'min_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'sort' => ['nullable', Rule::in(['latest', 'price_asc', 'price_desc'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category.exists' => 'Kategori yang dipilih tidak tersedia.',
            'sort.in' => 'Urutan produk yang dipilih tidak tersedia.',
        ];
    }

    /**
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['min_price', 'max_price'])) {
                    return;
                }

                $minimumPrice = $this->input('min_price');
                $maximumPrice = $this->input('max_price');

                if (
                    $minimumPrice !== null
                    && $maximumPrice !== null
                    && (float) $minimumPrice > (float) $maximumPrice
                ) {
                    $validator->errors()->add('min_price', 'Harga minimum tidak boleh melebihi harga maksimum.');
                }
            },
        ];
    }
}
