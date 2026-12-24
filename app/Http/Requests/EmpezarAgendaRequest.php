<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Primer arranque de la agenda: un servicio y el horario de la semana en una sola pantalla. */
class EmpezarAgendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, string> */
    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:80',
            'duracion_min' => 'required|integer|min:5|max:720',
            'precio' => 'nullable|numeric|min:0|max:999999999',
            'dias' => 'required|array|min:1',
            'dias.*' => 'integer|distinct|between:0,6',
            'desde' => 'required|date_format:H:i',
            'hasta' => 'required|date_format:H:i|after:desde',
            'almuerzo' => 'nullable|boolean',
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe qué pueden reservar tus clientes.',
            'dias.required' => 'Elige al menos un día de atención.',
            'hasta.after' => 'La hora de cierre debe ser después de la de apertura.',
        ];
    }
}
