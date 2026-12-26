<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Services\PaquetesPerfiles;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Paquete de perfiles que se compra o se activa: el total de perfiles que deja la cuenta (3 o 5). */
class ComprarPaquetePerfilesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return ['total' => ['required', 'integer', Rule::in(PaquetesPerfiles::totales())]];
    }
}
