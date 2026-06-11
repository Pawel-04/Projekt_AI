<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreContractorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'tax_id'    => 'nullable|string|max:20',
            'address'   => 'required|string|max:500',
            'phone'     => 'nullable|string|max:50',
            'email'     => 'nullable|email|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Nazwa kontrahenta jest wymagana.',
            'address.required'   => 'Adres jest wymagany.',
            'email.email'        => 'Podaj poprawny adres e-mail.',
        ];
    }
}
