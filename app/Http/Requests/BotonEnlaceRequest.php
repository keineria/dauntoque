<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Services\Botones\Botones;
use Illuminate\Foundation\Http\FormRequest;

/** Nombre y enlace de un botón de la app "Botón con enlace". Solo enlaces web (http/https). */
class BotonEnlaceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Botones::app((int) $this->user()->id) !== null;
    }

    protected function prepareForValidation(): void
    {
        // Los errores al editar un botón salen en su propia tarjeta, no en el formulario de "Nuevo botón"
        if ($this->route('id')) {
            $this->errorBag = 'boton' . (int) $this->route('id');
        }
        $url = trim((string) $this->input('url'));
        // "wa.me/57..." o "miweb.com" sin https:// también sirven
        if ($url !== '' && !preg_match('#^[a-z][a-z0-9+.-]*://#i', $url)) {
            $url = 'https://' . $url;
        }
        $this->merge(['nombre' => trim((string) $this->input('nombre')), 'url' => $url]);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:40'],
            'url' => ['required', 'string', 'max:500', 'url:http,https'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el texto del botón.',
            'nombre.max' => 'El texto del botón puede tener hasta 40 caracteres.',
            'url.required' => 'Pega el enlace al que lleva el botón.',
            'url.url' => 'Ese enlace no es válido. Pega una dirección web, por ejemplo https://wa.me/573001234567',
            'url.max' => 'El enlace es muy largo (máximo 500 caracteres).',
        ];
    }

    public function datos(): array
    {
        return ['nombre' => $this->input('nombre'), 'url' => $this->input('url'), 'mostrar' => $this->boolean('mostrar')];
    }
}
