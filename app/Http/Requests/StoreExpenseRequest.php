<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'expense_date'    => 'required|date',
            'document_number' => 'required|string|max:255',
            'amount'          => 'required|numeric|min:0.01',
            'contractor_id'   => [
                'nullable',
                Rule::exists('contractors', 'id')->where('user_id', Auth::id()),
            ],
            'category_id'     => [
                'required',
                Rule::exists('categories', 'id')->where('user_id', Auth::id()),
            ],
            'description'     => 'nullable|string',
        ];
    }
}
