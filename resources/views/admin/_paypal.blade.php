{{-- PayPal: el administrador pega las llaves una vez; se prueban, se guardan cifradas y los avisos se conectan solos --}}
@php $estadoPp = ! $paypal['conectado'] ? ['mal', 'Sin conectar'] : (! $paypal['avisos'] ? ['aviso', 'Faltan los avisos'] : ($paypal['pruebas'] ? ['aviso', 'En pruebas'] : ['ok', 'Conectado'])); @endphp
<section class="dt-panel" id="paypal" aria-labelledby="paypal-h">
    <div class="dt-panel-h"><h2 id="paypal-h">PayPal · Estados Unidos</h2><span class="ad-chip {{ $estadoPp[0] }}">{{ $estadoPp[1] }}</span></div>
    <p class="dt-sub" style="font-size:13px;line-height:1.6;margin:0 0 14px">
        Con PayPal pagan los clientes de Estados Unidos: perfiles adicionales, apps y renovación. Se activa solo cuando PayPal confirma.
        @if ($paypal['conectado'] && $paypal['pruebas']) Ahora está en modo de pruebas: solo tú, como administrador, ves el botón de pago. @endif
    </p>
    <form method="POST" action="/admin/pagos/paypal" style="display:grid;gap:12px" x-data="{ probando: false }" @submit="probando = true">
        @csrf
        <div><label class="dt-label" for="pp-modo">Modo</label>
            <select class="dt-input" id="pp-modo" name="paypal_modo">
                <option value="live" @selected(old('paypal_modo', $paypal['conectado'] && $paypal['pruebas'] ? 'sandbox' : 'live') === 'live')>Live (cobros reales)</option>
                <option value="sandbox" @selected(old('paypal_modo', $paypal['conectado'] && $paypal['pruebas'] ? 'sandbox' : 'live') === 'sandbox')>Sandbox (pruebas)</option>
            </select></div>
        <div><label class="dt-label" for="pp-cliente">Client ID</label>
            <input class="dt-input" id="pp-cliente" name="paypal_cliente" required maxlength="255" autocomplete="off" spellcheck="false" value="{{ old('paypal_cliente', $paypal['cliente']) }}">
            @error('paypal_cliente')<p class="dt-sub" style="color:var(--bad-t)" role="alert">{{ $message }}</p>@enderror</div>
        <div><label class="dt-label" for="pp-secreto">Secret</label>
            <input class="dt-input" id="pp-secreto" type="password" name="paypal_secreto" required maxlength="255" autocomplete="new-password" placeholder="{{ $paypal['conectado'] ? 'Guardado. Pégalo de nuevo solo para cambiarlo' : '' }}">
            @error('paypal_secreto')<p class="dt-sub" style="color:var(--bad-t)" role="alert">{{ $message }}</p>@enderror</div>
        <div class="ad-acciones">
            <button type="submit" class="dt-btn pri" :disabled="probando" x-text="probando ? 'Conectando…' : @js($paypal['conectado'] ? 'Probar y guardar cambios' : 'Conectar PayPal')">Conectar PayPal</button>
            <small class="dt-sub">Prueba las llaves, las guarda cifradas y conecta los avisos. No cobra nada.</small>
        </div>
    </form>
    <details style="margin-top:14px">
        <summary style="cursor:pointer;font-weight:600;font-size:13px;color:var(--link)">Dónde saco las llaves, paso a paso</summary>
        <ol class="dt-sub" style="font-size:13px;line-height:1.7;margin:10px 0 0;padding-left:20px">
            <li>Necesitas una cuenta <b>PayPal Business</b>. Entra con ella a <b>developer.paypal.com</b> → <b>Dashboard</b>.</li>
            <li>Arriba cambia de <b>Sandbox</b> a <b>Live</b> y abre <b>Apps &amp; Credentials</b>.</li>
            <li>Toca <b>Create App</b>, ponle de nombre <b>DaUnToque</b> y créala.</li>
            <li>Copia el <b>Client ID</b> y el <b>Secret</b> y pégalos aquí arriba, en modo Live. No los mandes por chat ni por correo.</li>
        </ol>
    </details>
    @if ($paypal['ultimos']->isNotEmpty())
        <p class="dt-sub" style="font-size:13px;margin:16px 0 6px">Últimos avisos de PayPal</p>
        <ul class="dt-sub" style="font-size:12.5px;line-height:1.7;margin:0;padding-left:18px">
            @foreach ($paypal['ultimos'] as $a)
                <li>{{ $a->created_at->timezone('America/Bogota')->format('d/m/Y h:i a') }} · {{ $a->tipo ?: 'sin tipo' }} · {{ $a->resultado }}</li>
            @endforeach
        </ul>
    @endif
</section>
