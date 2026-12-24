<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Cita que agenda el dueño a mano: basta el correo o el WhatsApp del cliente. */
class CrearCitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, string> */
    public function rules(): array
    {
        return [
            'servicio_id' => 'required|integer',
            'fecha' => 'required|date_format:Y-m-d',
            'hora' => 'required|date_format:H:i',
            'nombre' => 'required|string|max:80',
            'whatsapp' => 'nullable|string|max:30|required_without:correo',
            'correo' => 'nullable|email|max:120',
            'nota' => 'nullable|string|max:500',
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'hora.required' => 'Elige la hora de la cita.',
            'whatsapp.required_without' => 'Escribe el WhatsApp o el correo del cliente para poder avisarle.',
            'correo.email' => 'Revisa el correo: debe verse como nombre@correo.com.',
        ];
    }
}
