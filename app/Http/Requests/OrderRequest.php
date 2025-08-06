<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => 'required|string',
            'order_type' => 'required|in:0,1',
            'order_date' => 'required|date',
            'products' => 'required|array',
//            'products.*.id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ];
    }

    public function messages():array
    {
        return [
            'company_name.required' => 'لطفاً نام شرکت را وارد کنید.',
            'order_type.required' => 'نوع سفارش (واردات یا صادرات) الزامی است.',
            'order_type.in' => 'نوع سفارش فقط می‌تواند واردات (0) یا صادرات (1) باشد.',
            'order_date.required' => 'تاریخ سفارش الزامی است.',
            'order_date.date' => 'تاریخ سفارش باید یک تاریخ معتبر باشد.',

            'products.required' => 'حداقل یک محصول باید انتخاب شود.',
            'products.array' => 'لیست محصولات باید به صورت آرایه ارسال شود.',

//            'products.*.id.required' => 'شناسه محصول الزامی است.',
//            'products.*.id.exists' => 'شناسه محصول وارد شده وجود ندارد.',

            'quantity.required' => 'تعداد محصول الزامی است.',
            'quantity.integer' => 'تعداد باید یک عدد صحیح باشد.',
            'quantity.min' => 'تعداد هر محصول باید حداقل ۱ باشد.',
        ];
    }

    public function all($keys = null)
    {
        return Request()->validate($this->rules(), $this->messages());
    }
}
