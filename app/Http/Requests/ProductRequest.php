<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $productId = $this->route('product') ? $this->route('product')->product_id : null;

        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'required|numeric|min:0|max:9999999.99',
            'stock_quantity' => 'required|integer|min:0',
            'sku' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('products', 'sku')->ignore($productId, 'product_id')
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'value_name' => 'nullable|string|max:500',
            'is_active' => 'boolean'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'اسم المنتج مطلوب',
            'name.max' => 'اسم المنتج يجب ألا يتجاوز 255 حرف',
            'price.required' => 'السعر مطلوب',
            'price.numeric' => 'السعر يجب أن يكون رقماً',
            'price.min' => 'السعر يجب أن يكون أكبر من أو يساوي 0',
            'stock_quantity.required' => 'كمية المخزون مطلوبة',
            'stock_quantity.integer' => 'كمية المخزون يجب أن تكون رقماً صحيحاً',
            'stock_quantity.min' => 'كمية المخزون يجب أن تكون 0 أو أكثر',
            'sku.unique' => 'رقم SKU مستخدم مسبقاً',
            'image.image' => 'الملف يجب أن يكون صورة',
            'image.mimes' => 'صيغة الصورة يجب أن تكون: jpeg, png, jpg, gif, webp',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 5MB',
            'category_id.exists' => 'الفئة المحددة غير موجودة'
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'اسم المنتج',
            'description' => 'الوصف',
            'category_id' => 'الفئة',
            'price' => 'السعر',
            'stock_quantity' => 'كمية المخزون',
            'sku' => 'رقم SKU',
            'image' => 'الصورة',
            'value_name' => 'اسم القيمة',
            'is_active' => 'الحالة'
        ];
    }
}