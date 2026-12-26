<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Respuesta al aviso de verificación en dos pasos: "recuérdame en un mes" o cerrarlo solo por esta sesión. */
class RecordarDosPasosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return ['cuando' => ['required', Rule::in(['mes', 'sesion'])]];
    }
}
