<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Llaves de la app de PayPal que pega el administrador en /admin/pagos. */
class ConectarPayPalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->esAdmin();
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'paypal_modo' => ['required', Rule::in(['live', 'sandbox'])],
            'paypal_cliente' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z0-9_-]+$/'],
            'paypal_secreto' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z0-9_-]+$/'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['paypal_modo' => 'modo', 'paypal_cliente' => 'Client ID', 'paypal_secreto' => 'Secret'];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['paypal_cliente' => trim((string) $this->input('paypal_cliente')), 'paypal_secreto' => trim((string) $this->input('paypal_secreto'))]);
    }
}
