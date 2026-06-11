<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreIncomeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Autoryzacją zajmuje się już nasz plik web.php
    }

    public function rules(): array
    {
        return [
            'contractor_id' => [
                'nullable',
                Rule::exists('contractors', 'id')->where('user_id', Auth::id()),
            ],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('user_id', Auth::id()),
            ],
            'sale_date'       => 'required|date',
            'document_number' => 'required|string|max:50',
            'description'     => 'nullable|string',

            // Walidacja dynamicznych pozycji na fakturze (tablica)
            'items'              => 'required|array|min:1',
            'items.*.name'       => 'required|string|max:255',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0.01',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Faktura musi zawierać co najmniej jedną pozycję.',
        ];
    }
}
