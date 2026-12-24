@extends('layouts.app')

@section('contenido')
    @php
        $fmt = fn ($n) => number_format($n, 0, ',', '.');
        $publico = $fichas[0] ?? null;
    @endphp

    <div class="dt-head">
        <div>
            <h1 class="dt-h1">Inicio</h1>
            <p class="dt-sub">{{ $publico ? 'Tu perfil, tus números y tu tarjeta en un solo lugar.' : 'En tres pasos tienes tu tarjeta funcionando.' }}</p>
        </div>
        @if($publico)
            <a href="/dashboard/perfiles" class="dt-btn">Ver mis perfiles</a>
        @endif
    </div>

    @if(request()->boolean('renovacion'))
        <div class="dt-panel" role="status" style="margin-bottom:18px">Recibimos tu pago. Cuando Bold lo confirme, tu nuevo año aparece aquí (puede tardar unos minutos).</div>
    @endif

    <style>
        .in-bienvenida { display:grid; grid-template-columns:minmax(0, 1.3fr) minmax(0, 1fr); gap:28px; align-items:center; padding:30px; margin-bottom:18px; }
        .in-bienvenida h2 { margin:12px 0 4px; font-size:24px; font-weight:900; letter-spacing:-.025em; }
        .in-bienvenida .dt-btn { margin-top:20px; }
        .in-bienvenida ol { margin:0; padding:0; list-style:none; display:grid; gap:14px; }
        .in-bienvenida li { display:flex; gap:12px; align-items:center; color:var(--muted); }
        .in-bienvenida li.on { color:var(--text); }
        .in-bienvenida small, .in-pasos small { display:block; color:var(--muted); font-size:12.5px; }
        .in-bienvenida i, .in-pasos i { width:30px; height:30px; flex:none; border-radius:50%; display:grid; place-items:center; font-style:normal; font-size:13px; font-weight:800; border:1.5px solid var(--border); }
        .in-bienvenida .on i { background:var(--pri-bg); border-color:var(--pri-line); color:var(--on-pri); }
        .in-pasos { margin-bottom:18px; }
        .in-barra { height:6px; border-radius:9px; background:var(--soft-2); overflow:hidden; }
        .in-barra span { display:block; height:100%; border-radius:9px; background:var(--ok-t); }
        .in-pasos ul { margin:12px -8px -8px; padding:0; list-style:none; }
        .in-pasos li > * { display:flex; align-items:center; gap:12px; padding:9px 8px; border-radius:12px; color:var(--text); text-decoration:none; }
        .in-pasos li a:hover { background:var(--hover); }
        .in-pasos li span { flex:1; min-width:0; }
        .in-pasos .listo b { color:var(--muted); font-weight:600; }
        .in-pasos .listo i { background:rgba(34,197,94,.14); border-color:transparent; color:var(--ok-t); }
        @media (max-width: 760px) { .in-bienvenida { grid-template-columns:1fr; padding:22px; } .in-bienvenida .dt-btn { width:100%; } }
    </style>
    <script>
        // Lista "Deja tu perfil listo": se puede ocultar en este navegador
        function dtPasos(clave) {
            let ver = true;
            try { ver = localStorage.getItem(clave) !== 'oculto'; } catch (e) {}
            return { ver, ocultar() { this.ver = false; try { localStorage.setItem(clave, 'oculto'); } catch (e) {} } };
        }
        // Menú de compartir del celular; en el computador copia el enlace (devuelve true si lo copió)
        async function dtCompartir(url) {
            if (navigator.share && matchMedia('(pointer: coarse)').matches) { try { await navigator.share({ url }); } catch (e) {} return false; }
            try { await navigator.clipboard.writeText(url); return true; } catch (e) { window.prompt('Copia tu enlace:', url); return false; }
        }
    </script>

    @include('dashboard.partials.servicio', ['tarjetasServicio' => array_filter($tarjetas, fn ($t) => $t['estado'] !== 'activo')])

    {{-- Cuenta nueva: una sola tarea clara y qué viene después --}}
    @if(!$publico)
        <section class="dt-panel in-bienvenida">
            <div>
                <span class="dt-chip up">Paso 1 de 3</span>
                <h2>Crea tu perfil digital</h2>
                <p class="dt-sub">{{ session('nfc_pendiente') ? 'Tu tarjeta está lista para enlazarse. Crea tu perfil y queda activa.' : 'Es lo que ven tus clientes al tocar tu tarjeta. Con tu nombre ya puedes empezar; lo demás lo completas cuando quieras.' }}</p>
                <a href="/editor" class="dt-btn pri" style="height:46px;padding:0 24px">Crear mi perfil</a>
            </div>
            <ol>
                <li class="on"><i>1</i><span><b>Crea tu perfil</b><small>Tu foto, tus datos y tu diseño.</small></span></li>
                <li><i>{{ session('nfc_pendiente') ? '✓' : '2' }}</i><span><b>Activa tu tarjeta</b><small>{{ session('nfc_pendiente') ? 'Lista para enlazarse.' : 'Acércala a tu celular o escribe tu código.' }}</small></span></li>
                <li><i>3</i><span><b>Compártelo</b><small>Con un toque, con tu enlace o con tu QR.</small></span></li>
            </ol>
        </section>
    @elseif(collect($pasos)->contains('listo', false))
        @php $hechos = collect($pasos)->where('listo', true)->count(); $clave = 'dt_pasos_' . Auth::id(); @endphp
        <section class="dt-panel in-pasos" x-data="dtPasos('{{ $clave }}')" x-show="ver" aria-labelledby="h-pasos">
            <div class="dt-panel-h" style="margin-bottom:12px">
                <h2 id="h-pasos">Deja tu perfil listo</h2>
                <div style="display:flex;align-items:center;gap:10px">
                    <span class="dt-sub" style="margin:0;font-weight:700">{{ $hechos }} de {{ count($pasos) }}</span>
                    <button type="button" class="dt-ico" style="width:34px;height:34px" @click="ocultar()" aria-label="Ocultar esta lista" title="Ocultar esta lista"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
                </div>
            </div>
            <div class="in-barra" role="progressbar" aria-valuemin="0" aria-valuemax="{{ count($pasos) }}" aria-valuenow="{{ $hechos }}" aria-label="Avance de tu perfil"><span style="width:{{ round($hechos * 100 / count($pasos)) }}%"></span></div>
            <ul>
                @foreach($pasos as $paso)
                    <li class="{{ $paso['listo'] ? 'listo' : '' }}">
                        @if($paso['listo'])
                            <div><i aria-hidden="true">✓</i><span><b>{{ $paso['titulo'] }}</b></span></div>
                        @else
                            <a href="{{ $paso['enlace'] }}"><i aria-hidden="true">{{ $loop->iteration }}</i><span><b>{{ $paso['titulo'] }}</b><small>{{ $paso['detalle'] }}</small></span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Activar la tarjeta con el código del correo de compra (sirve desde un computador) --}}
    @if(!($publico['tieneChip'] ?? false) && !(!$publico && session('nfc_pendiente')))
        <section class="dt-panel" id="activar" style="margin-bottom:18px;scroll-margin-top:14px">
            <div class="dt-panel-h"><h2>Activa tu tarjeta</h2></div>
            <p class="dt-sub" style="margin:0 0 12px">Acerca la tarjeta a tu celular o escribe el código de activación que te llegó en el correo de tu compra.</p>
            <form method="POST" action="/tarjeta/activar" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-start">
                @csrf
                <div style="flex:1;min-width:200px;max-width:320px">
                    <label class="dt-label" for="activar-codigo" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Código de activación</label>
                    <input id="activar-codigo" name="codigo" type="text" value="{{ old('codigo') }}" maxlength="200" required autocomplete="off" autocapitalize="none" spellcheck="false"
                           placeholder="Ej.: k7mq-2xpa" class="dt-input" style="font-family:ui-monospace,Consolas,monospace" @error('codigo') aria-invalid="true" aria-describedby="activar-error" @enderror>
                    @error('codigo')<p id="activar-error" style="margin:6px 0 0;color:var(--bad-t);font-size:13px">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="dt-btn pri">Activar</button>
            </form>
        </section>
    @endif

    @if($publico)
        <section class="dt-panel" style="margin-bottom:18px" x-data="{ p: @js($publico) }">
            <div class="dt-panel-h">
                <h2>Perfil que se ve en público</h2>
                <span class="dt-chip {{ $publico['tieneChip'] ? 'up' : '' }}">{{ $publico['tieneChip'] ? 'Vinculado a tu tarjeta NFC' : 'Sin tarjeta NFC vinculada' }}</span>
            </div>
            <div style="display:grid;grid-template-columns:minmax(0,300px) minmax(0,1fr);gap:24px;align-items:center" class="dt-inicio">
                <div class="dt-thumb" style="cursor:default"><x-mini-perfil var="p" /></div>
                <div style="min-width:0">
                    <h3 style="margin:0;font-size:20px">{{ $publico['nombre'] ?: 'Sin nombre' }}</h3>
                    <p class="dt-sub" style="margin:2px 0 14px">{{ $publico['nombrePerfil'] }}</p>
                    <p style="margin:0 0 16px;font-family:ui-monospace,Consolas,monospace;font-size:13px;overflow-wrap:anywhere">{{ \App\Models\Profile::prefijoPublico() }}{{ $publico['nickname'] }}</p>
                    <div style="display:flex;flex-wrap:wrap;gap:8px">
                        <a href="/editor?id={{ $publico['id'] }}" class="dt-btn pri">Editar perfil</a>
                        <a href="/{{ $publico['nickname'] }}" target="_blank" class="dt-btn">Ver perfil público</a>
                        <button type="button" class="dt-btn" x-data="{ hecho: false }" x-text="hecho ? 'Enlace copiado ✓' : 'Compartir'"
                                @click="dtCompartir(@js(\App\Models\Profile::urlPublica($publico['nickname']))).then((copiado) => { hecho = copiado; setTimeout(() => hecho = false, 2200) })">Compartir</button>
                    </div>
                </div>
            </div>
        </section>
        <style>@media (max-width:640px){ .dt-inicio { grid-template-columns:1fr !important; } }</style>
    @endif

    @if($publico)
    <div class="dt-stats">
        <div class="dt-stat">
            <div class="ic" style="background:rgba(59,130,246,.18);color:var(--link)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></div>
            <b>{{ $fmt($stats['vistas']) }}</b><span>Vistas de perfil</span>
        </div>
        <div class="dt-stat">
            <div class="ic" style="background:rgba(139,92,246,.18);color:color-mix(in srgb, #8b5cf6 75%, var(--text))"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></div>
            <b>{{ $fmt($stats['vcf']) }}</b><span>Contactos guardados</span>
        </div>
        <div class="dt-stat">
            <div class="ic" style="background:rgba(37,211,102,.16);color:var(--ok-t)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.4 8.4 0 0 1-12.5 7.3L3 21l2.2-5.3A8.4 8.4 0 1 1 21 11.5z"/></svg></div>
            <b>{{ $fmt($stats['whatsapp']) }}</b><span>Chats de WhatsApp</span>
        </div>
        <div class="dt-stat">
            <div class="ic" style="background:rgba(168,85,247,.18);color:color-mix(in srgb, #a855f7 75%, var(--text))"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/></svg></div>
            <b>{{ $fmt($stats['pagos']) }}</b><span>Clics en pagos</span>
        </div>
    </div>
    @endif

    @if($publico)
        {{-- QR al mismo enlace que abre la tarjeta: sirve a quien no tiene NFC activo en el celular --}}
        @php($enlaceQr = \App\Models\Profile::urlPublica($publico['nickname']))
        <section class="dt-panel" style="margin-bottom:18px">
            <div class="dt-panel-h"><h2>Tu código QR</h2></div>
            <div style="display:flex;flex-wrap:wrap;gap:24px;align-items:center">
                <x-qr :url="$enlaceQr" :nombre="'qr-' . $publico['nickname']" />
                <div style="flex:1;min-width:220px">
                    <p style="margin:0 0 8px">Abre <b style="overflow-wrap:anywhere">{{ \App\Models\Profile::prefijoPublico() }}{{ $publico['nickname'] }}</b>, el mismo perfil que abre tu tarjeta.</p>
                    <p class="dt-sub" style="margin:0">Úsalo para quien no tenga el NFC activo en su celular: en el respaldo de tu tarjeta, en tu local, en tus redes o en una presentación. Si cambias de perfil activo, el QR sigue funcionando.</p>
                </div>
            </div>
        </section>
    @endif

    @include('dashboard.partials.servicio', ['tarjetasServicio' => array_filter($tarjetas, fn ($t) => $t['estado'] === 'activo')])

    {{-- Celebración al vincular una tarjeta NFC por primera vez --}}
    @if(session('nfc_success'))
        <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
        <div x-data="{ abierto: true }" x-show="abierto" style="position:fixed;inset:0;z-index:9999;display:grid;place-items:center;padding:16px;background:rgba(0,0,0,.6)">
            <div class="dt-panel" style="max-width:440px;width:100%;text-align:center;padding:32px 24px">
                <h2 style="margin:0 0 8px;font-size:22px">¡Tarjeta activada!</h2>
                <p class="dt-sub" style="margin:0 0 22px">Tu tarjeta DaUnToque quedó vinculada a tu perfil público.</p>
                <button @click="abierto = false" class="dt-btn pri" style="width:100%;height:42px">Comenzar a usar mi panel</button>
            </div>
        </div>
        <script>
            setTimeout(() => {
                const fin = Date.now() + 3000, base = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 10000 };
                const azar = (a, b) => Math.random() * (b - a) + a;
                const t = setInterval(() => {
                    const resta = fin - Date.now(); if (resta <= 0) return clearInterval(t);
                    const n = 50 * (resta / 3000);
                    confetti({ ...base, particleCount: n, origin: { x: azar(0.1, 0.3), y: Math.random() - 0.2 } });
                    confetti({ ...base, particleCount: n, origin: { x: azar(0.7, 0.9), y: Math.random() - 0.2 } });
                }, 250);
            }, 500);
        </script>
    @endif
@endsection
