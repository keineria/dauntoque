<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\AppAdicional;
use App\Models\Pago;
use App\Models\User;
use App\Services\AppsPagas;
use App\Services\Cobros;
use App\Services\PaquetesPerfiles;
use App\Support\Precios;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Comprobante de un paquete de perfiles o de una app: al cliente, o al correo de avisos (interno). */
class AdicionalActivado extends Mailable
{
    public function __construct(public Pago $pago, public User $cliente, public bool $interno = false) {}

    public function envelope(): Envelope
    {
        $datos = $this->datos();

        return new Envelope(subject: $this->interno
            ? "Pago recibido: {$datos['producto']} · {$this->cliente->email}"
            : "Listo: {$datos['asunto']}");
    }

    public function content(): Content
    {
        return new Content(view: 'mail.adicional-activado', with: $this->datos() + [
            'valor' => Precios::texto((float) $this->pago->monto, $this->pago->pais),
            'pasarela' => Cobros::nombre($this->pago->proveedor),
            'vence' => AppAdicional::de($this->pago->user_id, AppsPagas::de($this->pago) ?? $this->pago->concepto)?->vence_en,
        ]);
    }

    /** @return array{producto: string, asunto: string, titulo: string, texto: string, boton: string, enlace: string} */
    private function datos(): array
    {
        if ($total = PaquetesPerfiles::totalDe($this->pago)) {
            return [
                'producto' => "paquete de $total perfiles", 'asunto' => "tu cuenta DaUnToque ya tiene $total perfiles", 'titulo' => "Ya tienes $total perfiles.",
                'texto' => 'Crea tus nuevos perfiles y elige en Mis perfiles cuál abre tu tarjeta.', 'boton' => 'Ir a Mis perfiles', 'enlace' => url('/dashboard/perfiles'),
            ];
        }
        $app = (string) AppsPagas::de($this->pago);
        $nombre = AppsPagas::NOMBRES[$app] ?? $this->pago->concepto;

        return [
            'producto' => $nombre, 'asunto' => "$nombre sigue activa por un año más", 'titulo' => "$nombre sigue activa.",
            'texto' => 'Todo quedó como lo tenías: no tienes que configurar nada.', 'boton' => "Abrir $nombre", 'enlace' => url("/dashboard/$app"),
        ];
    }
}
