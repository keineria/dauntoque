{{-- Regreso del pago de una app cuando la pasarela todavía no lo confirma --}}
@if(request()->boolean('pago'))
    <section class="dt-panel" role="status" style="margin-bottom:18px;border-color:var(--primary-line)">
        <b>Estamos confirmando tu pago.</b>
        <p class="dt-sub">Apenas se confirme, el año nuevo se suma solo y te llega el comprobante al correo. <a href="{{ request()->url() }}" style="color:var(--link)">Actualizar</a></p>
    </section>
@endif
