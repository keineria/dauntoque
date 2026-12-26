{{-- Paquetes de perfiles adicionales (config/perfiles.php). Se abre con this.$refs.paquetes.showModal() desde Mis perfiles --}}
@php $periodo = config('perfiles.paquete_dias') === null ? 'un solo pago' : 'al año'; @endphp
<dialog x-ref="paquetes" class="pq" aria-labelledby="pq-titulo" @click.self="$refs.paquetes.close()">
    <div class="pq-caja">
        <div style="display:flex;justify-content:space-between;gap:12px;align-items:flex-start">
            <div>
                <h2 id="pq-titulo" style="margin:0;font-size:20px;font-weight:800;letter-spacing:-.02em">Más perfiles para tu tarjeta</h2>
                <p class="dt-sub" style="margin:6px 0 0">Tu tarjeta ya incluye {{ config('perfiles.limite') }}. Agrega otros para cada negocio, idioma o evento, y elige cuál mostrar.</p>
            </div>
            <button type="button" class="dt-ico" @click="$refs.paquetes.close()" aria-label="Cerrar">✕</button>
        </div>
        <div class="pq-opciones">
            @foreach($paquetes as $o)
                <form method="POST" action="/dashboard/perfiles/paquetes" class="pq-op {{ $loop->last ? 'on' : '' }}" x-data="{ enviando: false }" @submit="enviando = true">
                    @csrf
                    <input type="hidden" name="total" value="{{ $o['total'] }}">
                    <b style="font-size:16px">{{ $o['total'] }} perfiles</b>
                    <span><b style="font-size:24px;letter-spacing:-.02em">{{ $o['precio'] }}</b> <span class="dt-sub">{{ $periodo }}</span></span>
                    <small class="dt-sub" style="margin:0">{{ $o['total'] - config('perfiles.limite') === 1 ? 'Agrega 1 perfil' : 'Agrega ' . ($o['total'] - config('perfiles.limite')) . ' perfiles' }} a los {{ config('perfiles.limite') }} que ya tienes.</small>
                    @if($pagosEnLinea)
                        <button type="submit" class="dt-btn pri" :disabled="enviando"><span x-text="enviando ? 'Abriendo el pago…' : @js(($o['actual'] ? 'Renovar' : 'Pagar') . ' con ' . $pasarela)">Pagar con {{ $pasarela }}</span></button>
                    @elseif($whatsapp)
                        <a class="dt-btn pri" target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/\D/', '', $whatsapp) }}?text={{ rawurlencode('Hola, quiero el paquete de ' . $o['total'] . ' perfiles para mi cuenta ' . $usuario->email . '.') }}">Pedir por WhatsApp</a>
                    @else
                        <a class="dt-btn pri" href="/dashboard/ayuda">Pedir a un asesor</a>
                    @endif
                </form>
            @endforeach
        </div>
        @if(config('perfiles.paquete_dias') !== null)
            <p class="dt-sub" style="margin:14px 0 0;font-size:12.5px">Si un año no renuevas, tus perfiles siguen guardados y conservas los {{ config('perfiles.limite') }} incluidos.</p>
        @endif
    </div>
</dialog>
<style>
    .pq { border:0; padding:0; background:transparent; color:var(--text); width:min(560px, calc(100vw - 28px)); max-height:calc(100dvh - 28px); margin:auto; }
    .pq::backdrop { background:rgba(0,0,0,.6); backdrop-filter:blur(6px); }
    .pq-caja { background:var(--card-solid); border:1px solid var(--border); border-radius:24px; padding:22px; }
    .pq-opciones { display:grid; gap:12px; margin-top:18px; }
    .pq-op { display:flex; flex-direction:column; gap:8px; margin:0; padding:16px; border:1px solid var(--border); border-radius:18px; background:var(--sunken); }
    .pq-op.on { border-color:var(--primary-line); background:var(--primary-soft); }
    .pq-op .dt-btn { height:44px; margin-top:auto; justify-content:center; }
    @media (min-width: 560px) { .pq-opciones { grid-template-columns:repeat({{ max(1, count($paquetes)) }}, minmax(0, 1fr)); } }
</style>
