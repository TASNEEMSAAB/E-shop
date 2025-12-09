<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $categoryId = $this->route('category') ? $this->route('category')->id : null;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($categoryId)
            ],
            'description' => 'nullable|string|max:1000',
            'parent_id' => 'nullable|exists:categories,id',
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('categories')->ignore($categoryId)
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'اسم الفئة مطلوب',
            'name.unique' => 'اسم الفئة مستخدم مسبقاً',
            'name.max' => 'اسم الفئة يجب ألا يتجاوز 255 حرف',
            'description.max' => 'الوصف يجب ألا يتجاوز 1000 حرف',
            'parent_id.exists' => 'الفئة الرئيسية المحددة غير موجودة',
            'slug.required' => 'الرابط المختصر مطلوب',
            'slug.unique' => 'الرابط المختصر مستخدم مسبقاً',
            'slug.regex' => 'الرابط المختصر يجب أن يحتوي على أحرف صغيرة وأرقاق وشرطات فقط',
            'image.image' => 'الملف يجب أن يكون صورة',
            'image.mimes' => 'صيغة الصورة يجب أن تكون: jpeg, png, jpg, gif',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2MB'
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'اسم الفئة',
            'description' => 'الوصف',
            'parent_id' => 'الفئة الرئيسية',
            'slug' => 'الرابط المختصر',
            'image' => 'الصورة',
            'is_active' => 'الحالة'
        ];
    }
}