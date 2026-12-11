<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Services\Botones\Botones;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

/** Nombre y enlace de un botón de la app "Botón enlace personalizado". Solo texto plano y enlaces web http/https: nada de código. */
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
        // Espacios repetidos fuera; el texto se guarda tal cual (sin convertir nada en HTML)
        $nombre = trim((string) preg_replace('/\s+/u', ' ', (string) $this->input('nombre')));
        $this->merge(['nombre' => $nombre, 'url' => $url]);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:40', function (string $campo, mixed $valor, Closure $falla): void {
                if (!Botones::nombreSeguro((string) $valor)) {
                    $falla('El texto del botón solo puede tener letras, números, emojis y signos comunes. No se permiten < > { } ` ni \\.');
                }
            }],
            'url' => ['required', 'string', 'max:500', 'url:http,https', function (string $campo, mixed $valor, Closure $falla): void {
                if (!Botones::urlSegura((string) $valor)) {
                    $falla('Solo se permiten enlaces web que empiecen por https:// o http://, con un dominio real (por ejemplo https://wa.me/573001234567). Sin código, espacios ni comillas.');
                }
            }],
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
