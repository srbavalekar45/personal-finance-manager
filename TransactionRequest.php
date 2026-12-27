<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $required = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'category_id' => [$required, 'integer', 'exists:categories,id'],
            'date' => [$required, 'date_format:Y-m-d'],
            'description' => [$required, 'string', 'max:255'],
            'amount' => [$required, 'numeric', 'gt:0', 'max:9999999999'],
            'payment_method' => ['sometimes', 'in:UPI,Card,Cash,Bank transfer'],
        ];
    }
}
