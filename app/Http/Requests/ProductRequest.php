<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product');

        return [
            'sku' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($productId),
            ],

            'name' => 'required|string|max:150',

            'slug' => [
                'nullable',
                'string',
                'max:150',
                Rule::unique('products', 'slug')->ignore($productId),
            ],

            'description' => 'nullable|string',
            'features'    => 'nullable|string',
            'details'     => 'nullable|string',

            'price'         => 'required|numeric',
            'compare_price' => 'nullable|numeric',
            'cost_price'    => 'nullable|numeric',
            'weight'        => 'nullable|numeric',
            'quantity'      => 'nullable|integer',

            'dimensions' => 'nullable|array',

            // الصورة الأساسية
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

            // المستخدم (اختياري – غالبًا من Auth)
            'user_add_id' => 'nullable|exists:users,id',

            // التصنيف
            'category_id' => 'nullable|exists:categories,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'اسم المنتج مطلوب.',
            'price.required'       => 'سعر المنتج مطلوب.',
            'sku.unique'           => 'SKU مستخدم بالفعل.',
            'slug.unique'          => 'Slug مستخدم بالفعل.',
            'category_id.exists'   => 'التصنيف غير موجود.',
            'main_image.image'     => 'يجب أن تكون الصورة صورة صحيحة.',
            'main_image.mimes'     => 'صيغة الصورة غير مدعومة.',
            'main_image.max'       => 'حجم الصورة يجب ألا يزيد عن 2 ميجا.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status'  => false,
                'message' => 'Validation errors',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}
