<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Pago;
use App\Models\User;
use App\Support\Precios;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Carbon;

/** Comprobante de un paquete de perfiles: al cliente, o al correo de avisos (interno). */
class PerfilesActivados extends Mailable
{
    public function __construct(public Pago $pago, public User $cliente, public int $total, public ?Carbon $vence, public bool $interno = false) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->interno
            ? "Paquete de {$this->total} perfiles pagado: {$this->cliente->email}"
            : "Listo: tu cuenta DaUnToque ya tiene {$this->total} perfiles");
    }

    public function content(): Content
    {
        return new Content(view: 'mail.perfiles-activados', with: ['valor' => Precios::texto((float) $this->pago->monto, $this->pago->pais)]);
    }
}
