<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Lo que el dueño le cuenta a la IA para que escriba su descripción. */
class GenerarBioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'profesion' => ['nullable', 'string', 'max:120'],
            'ideas' => ['nullable', 'string', 'max:1500', 'required_without:profesion'],
            'tipo' => ['nullable', Rule::in(config('perfiles.tipos'))],
        ];
    }

    /** @return array{profesion: string, ideas: string, tipo: string} */
    public function ideas(): array
    {
        return [
            'profesion' => $this->string('profesion')->toString() ?: 'profesional',
            'ideas' => mb_substr($this->string('ideas')->toString(), 0, 600),
            'tipo' => $this->string('tipo')->toString() ?: 'corporativo',
        ];
    }
}
