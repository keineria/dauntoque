@extends('layouts.app')

@section('contenido')
    <style>
        .bt-sw { display:inline-flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer; }
        .bt-sw input { width:38px; height:22px; appearance:none; border-radius:99px; background:rgba(255,255,255,.12); position:relative; cursor:pointer; transition:background .15s; flex:none; margin:0; }
        .bt-sw input::after { content:""; position:absolute; top:3px; left:3px; width:16px; height:16px; border-radius:50%; background:#fff; transition:transform .15s; }
        .bt-sw input:checked { background:#2563eb; }
        .bt-sw input:checked::after { transform:translateX(16px); }
        .bt-sw input:focus-visible { outline:none; box-shadow:0 0 0 3px rgba(59,130,246,.35); }
        .bt-kpis { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:12px; margin-bottom:18px; }
        @media (min-width: 900px) { .bt-kpis { grid-template-columns:repeat(4, minmax(0, 1fr)); } .bt-grid { grid-template-columns:minmax(0, 1fr) 360px; } .bt-campos { grid-template-columns:minmax(0, 1fr) minmax(0, 1.6fr); } }
        .bt-kpis > .bt-kpi.dt-panel { margin:0; padding:16px; }
        .bt-kpi b { display:block; font-size:26px; line-height:1.1; font-variant-numeric:tabular-nums; }
        .bt-campos { display:grid; gap:12px; }
        .bt-corta { display:flex; gap:8px; align-items:center; flex-wrap:wrap; }
        .bt-corta code { font-size:13px; padding:6px 10px; border-radius:8px; background:rgba(127,127,127,.12); word-break:break-all; }
        .bt-barras { display:flex; align-items:flex-end; gap:2px; height:56px; margin-top:6px; }
        .bt-barras span { flex:1; min-width:2px; border-radius:2px 2px 0 0; background:#3b82f6; opacity:.85; }
        .bt-barras span.cero { background:rgba(127,127,127,.22); height:2px !important; }
        .bt-cifras { display:flex; gap:14px; flex-wrap:wrap; font-size:13px; }
    </style>

    @if(!$app)
        <div class="dt-head">
            <div>
                <h1 class="dt-h1">Botón enlace personalizado</h1>
                <p class="dt-sub">Botones en tu perfil con el nombre y el enlace que quieras, y sabes cuántas personas los tocan.</p>
            </div>
        </div>
        <section class="dt-panel" style="max-width:720px">
            <div style="display:grid;gap:12px;font-size:14.5px">
                <div>✏️ <b>Tú le pones el nombre.</b> "Ver mi catálogo", "Escríbeme por WhatsApp", "Mi portafolio": lo que necesites.</div>
                <div>🔗 <b>Lleva al enlace que quieras.</b> Tu tienda, un formulario, un video, un PDF o tu WhatsApp.</div>
                <div>📈 <b>Lo mides.</b> Cada botón tiene su enlace corto (dauntoque.com/b/…) y ves los clics por día, desde tu perfil y desde donde lo compartas.</div>
                <div>🙈 <b>Lo prendes y apagas.</b> Oculta un botón sin perder sus números. Hasta {{ config('botones.maximo') }} botones.</div>
            </div>
            <form method="POST" action="/dashboard/botones/activar" style="margin-top:22px">
                @csrf
                <button class="dt-btn pri" type="submit" style="height:46px;padding:0 22px">Activar gratis</button>
            </form>
        </section>
    @else
        <div class="dt-head">
            <div>
                <h1 class="dt-h1">Botón enlace personalizado</h1>
                <p class="dt-sub">Tus botones salen en tu perfil justo después de la descripción. Cada clic pasa por su enlace corto y queda contado.</p>
            </div>
            @if($perfil)
                <a class="dt-btn" href="{{ $perfil }}" target="_blank" rel="noopener">Ver mi perfil</a>
            @endif
        </div>

        @php $r = $stats['resumen']; $origen = $r['perfil'] + $r['directo']; @endphp
        <div class="bt-kpis">
            <section class="dt-panel bt-kpi"><span class="dt-sub">Clics en total</span><b>{{ number_format($r['total'], 0, ',', '.') }}</b></section>
            <section class="dt-panel bt-kpi"><span class="dt-sub">Últimos 7 días</span><b>{{ number_format($r['semana'], 0, ',', '.') }}</b></section>
            <section class="dt-panel bt-kpi"><span class="dt-sub">Últimos {{ config('botones.dias_grafica') }} días</span><b>{{ number_format($r['mes'], 0, ',', '.') }}</b></section>
            <section class="dt-panel bt-kpi"><span class="dt-sub">Desde tu perfil</span><b>{{ $origen ? round($r['perfil'] * 100 / $origen) : 0 }}%</b></section>
        </div>

        <div class="bt-grid" style="display:grid;gap:18px;align-items:start">
            <div style="display:grid;gap:18px">
                @forelse($botones as $boton)
                    @php $s = $stats['botones'][$boton->id]; @endphp
                    <section class="dt-panel" style="margin:0;display:grid;gap:14px">
                        <form method="POST" action="/dashboard/botones/{{ $boton->id }}" style="display:grid;gap:12px">
                            @csrf
                            <div class="bt-campos">
                                <div>
                                    <label class="dt-label" for="nombre-{{ $boton->id }}">Texto del botón</label>
                                    <input class="dt-input" id="nombre-{{ $boton->id }}" name="nombre" maxlength="40" required value="{{ $boton->nombre }}">
                                </div>
                                <div>
                                    <label class="dt-label" for="url-{{ $boton->id }}">Enlace</label>
                                    <input class="dt-input" id="url-{{ $boton->id }}" name="url" type="text" inputmode="url" maxlength="500" required value="{{ $boton->url }}">
                                </div>
                            </div>
                            @foreach($errors->getBag('boton' . $boton->id)->all() as $error)
                                <p class="dt-sub" style="margin:0;color:#f87171" role="alert">{{ $error }}</p>
                            @endforeach
                            <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
                                <label class="bt-sw"><input type="checkbox" name="mostrar" value="1" @checked($boton->mostrar)> Mostrar en mi perfil</label>
                                <button class="dt-btn pri" type="submit" style="margin-left:auto">Guardar</button>
                            </div>
                        </form>

                        <div>
                            <span class="dt-label">Enlace corto para compartir</span>
                            <div class="bt-corta">
                                <code>{{ $boton->corta() }}</code>
                                <button type="button" class="dt-btn" data-copiar="{{ $boton->corta() }}" aria-label="Copiar el enlace corto de {{ $boton->nombre }}">Copiar</button>
                            </div>
                        </div>

                        <div>
                            <div class="bt-cifras">
                                <span><b>{{ number_format($boton->clics, 0, ',', '.') }}</b> en total</span>
                                <span><b>{{ $s['semana'] }}</b> esta semana</span>
                                <span><b>{{ $s['perfil'] }}</b> desde el perfil</span>
                                <span><b>{{ $s['directo'] }}</b> desde el enlace compartido</span>
                            </div>
                            <div class="bt-barras" role="img" aria-label="Clics por día de los últimos {{ count($s['serie']) }} días: {{ $s['mes'] }} en total">
                                @foreach($s['serie'] as $d)
                                    <span class="{{ $d['clics'] ? '' : 'cero' }}" style="height:{{ $d['clics'] ? max(6, round($d['clics'] * 100 / $s['maximo'])) : 0 }}%" title="{{ \Illuminate\Support\Carbon::parse($d['dia'])->format('d/m') }}: {{ $d['clics'] }} clics"></span>
                                @endforeach
                            </div>
                            <p class="dt-sub" style="margin:4px 0 0">Últimos {{ count($s['serie']) }} días. No contamos robots ni las vistas previas de WhatsApp.</p>
                        </div>

                        @unless($boton->mostrar)<p class="dt-sub" style="margin:0;color:#fbbf24">Oculto en tu perfil. El enlace corto sigue funcionando y contando.</p>@endunless

                        <form method="POST" action="/dashboard/botones/{{ $boton->id }}" onsubmit="return confirm('¿Borrar este botón? Su enlace corto dejará de funcionar y se pierden sus números.')">
                            @csrf @method('DELETE')
                            <button class="dt-btn" type="submit" style="color:#f87171">Borrar botón</button>
                        </form>
                    </section>
                @empty
                    <section class="dt-panel" style="margin:0">
                        <p class="dt-sub" style="margin:0">Aún no tienes botones. Crea el primero aquí al lado.</p>
                    </section>
                @endforelse
            </div>

            <section class="dt-panel" style="margin:0">
                <div class="dt-panel-h"><h2>Nuevo botón</h2></div>
                @if($botones->count() >= config('botones.maximo'))
                    <p class="dt-sub" style="margin:0">Ya tienes {{ config('botones.maximo') }} botones, el máximo. Borra uno para crear otro.</p>
                @else
                    <form method="POST" action="/dashboard/botones" style="display:grid;gap:14px">
                        @csrf
                        <div>
                            <label class="dt-label" for="nombre">Texto del botón</label>
                            <input class="dt-input" id="nombre" name="nombre" maxlength="40" required placeholder="Ver mi catálogo" value="{{ $errors->any() ? old('nombre') : '' }}">
                            @error('nombre')<p class="dt-sub" style="color:#f87171" role="alert">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="dt-label" for="url">Enlace</label>
                            <input class="dt-input" id="url" name="url" type="text" inputmode="url" maxlength="500" required placeholder="https://..." value="{{ $errors->any() ? old('url') : '' }}" aria-describedby="url-ayuda">
                            <p class="dt-sub" id="url-ayuda">Cualquier página web. Para WhatsApp: wa.me/57 y tu número.</p>
                            @error('url')<p class="dt-sub" style="color:#f87171" role="alert">{{ $message }}</p>@enderror
                        </div>
                        <input type="hidden" name="mostrar" value="1">
                        <button class="dt-btn pri" type="submit" style="justify-self:start">Crear botón</button>
                    </form>
                @endif
            </section>
        </div>

        <script>
            document.querySelectorAll('[data-copiar]').forEach((b) => b.addEventListener('click', async () => {
                const antes = b.textContent;
                try { await navigator.clipboard.writeText(b.dataset.copiar); b.textContent = '¡Copiado!'; }
                catch (e) { b.textContent = 'No se pudo copiar'; }
                setTimeout(() => { b.textContent = antes; }, 1800);
            }));
        </script>
    @endif
@endsection
