@extends('layouts.app')

@section('contenido')
    @php
        $nombresDias = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 0 => 'Domingo'];
        $local = fn ($d) => $d->copy()->setTimezone($zona);
    @endphp

    <div class="dt-head">
        <div>
            <h1 class="dt-h1">Servicios y horario</h1>
            <p class="dt-sub">
                @if($app->vigente())
                    Activa hasta el {{ $app->vence_en->copy()->setTimezone($zona)->format('d/m/Y') }}.
                @else
                    Tu agenda venció: renueva para volver a recibir reservas.
                @endif
            </p>
        </div>
        <a class="dt-btn" href="/dashboard/agenda">← Volver a la agenda</a>
    </div>

    @if($errors->any())
        <div class="dt-panel" style="border-color:rgba(239,68,68,.5);margin-bottom:18px;color:var(--bad-t)">{{ $errors->first() }}</div>
    @endif

    {{-- Servicios --}}
    <section class="dt-panel" id="servicios" x-data="{ editar: null, nuevo: {{ $servicios->isEmpty() ? 'true' : 'false' }} }">
        <div class="dt-panel-h">
            <h2>Servicios</h2>
            <button class="dt-btn pri" type="button" @click="nuevo = true; editar = null">+ Agregar servicio</button>
        </div>
        @forelse($servicios as $s)
            <div style="border-top:1px solid var(--border);padding:12px 0">
                <div style="display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap">
                    <div>
                        <b>{{ $s->nombre }}</b>
                        @if($s->requiere_aprobacion)<span class="dt-chip">Requiere tu aprobación</span>@endif<br>
                        <span class="dt-sub" style="margin:0">{{ $s->duracion_min }} min{{ $s->colchon_min ? ' + ' . $s->colchon_min . ' min de descanso' : '' }}{{ \App\Services\Agenda\Agenda::precio($s->precio, $s->user_id) ? ' · ' . \App\Services\Agenda\Agenda::precio($s->precio, $s->user_id) . ' ' . $moneda : '' }}</span>
                    </div>
                    <div style="display:flex;gap:6px">
                        <button class="dt-btn" type="button" @click="editar = editar === {{ $s->id }} ? null : {{ $s->id }}; nuevo = false">Editar</button>
                        <form method="POST" action="/dashboard/agenda/servicios/{{ $s->id }}" onsubmit="return confirm('¿Quitar este servicio de tu agenda? Las citas ya tomadas no cambian.')">@csrf @method('DELETE')<button class="dt-btn danger" type="submit">Quitar</button></form>
                    </div>
                </div>
                <div x-show="editar === {{ $s->id }}" x-cloak>@include('dashboard.partials.agenda-servicio', ['s' => $s])</div>
            </div>
        @empty
            <p class="dt-sub">Crea lo que tus clientes pueden reservar, por ejemplo "Corte de cabello · 40 min".</p>
        @endforelse
        <div x-show="nuevo" x-cloak style="border-top:1px solid var(--border);padding-top:12px">@include('dashboard.partials.agenda-servicio', ['s' => null])</div>
    </section>

    {{-- Horario semanal --}}
    <section class="dt-panel" id="horario">
        <div class="dt-panel-h"><h2>Horario semanal</h2><span class="dt-sub" style="margin:0;font-size:12px">Hasta dos franjas por día, por ejemplo mañana y tarde</span></div>
        <form method="POST" action="/dashboard/agenda/horario" x-data>
            @csrf
            @if(!array_filter($horario))
                <button type="button" class="dt-btn" style="margin:0 0 14px" @click="$dispatch('horario-oficina')">Usar lunes a viernes, 8 a 12 y 2 a 6</button>
            @endif
            @foreach($nombresDias as $n => $nombre)
                @php $f = $horario[$n] ?? []; @endphp
                <div x-data="{ abierto: {{ $f ? 'true' : 'false' }}, dos: {{ count($f) > 1 ? 'true' : 'false' }} }" @if($n >= 1 && $n <= 5) @horario-oficina.window="abierto = true; dos = true" @endif class="ag-dia" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;padding:10px 0;border-top:1px solid var(--border)">
                    <label style="display:flex;gap:8px;align-items:center;width:130px;font-weight:700;cursor:pointer">
                        <input type="checkbox" name="abierto[{{ $n }}]" value="1" x-model="abierto"> {{ $nombre }}
                    </label>
                    <span class="dt-sub" style="margin:0" x-show="!abierto">Cerrado</span>
                    <div x-show="abierto" class="ag-franjas">
                        <span class="ag-franja">
                            <input class="dt-input" type="time" name="dias[{{ $n }}][0][desde]" value="{{ $f[0]['desde'] ?? '08:00' }}">
                            <span class="dt-sub" style="margin:0">a</span>
                            <input class="dt-input" type="time" name="dias[{{ $n }}][0][hasta]" value="{{ $f[0]['hasta'] ?? '12:00' }}">
                        </span>
                        <template x-if="dos">
                            <span class="ag-franja">
                                <input class="dt-input" type="time" name="dias[{{ $n }}][1][desde]" value="{{ $f[1]['desde'] ?? '14:00' }}">
                                <span class="dt-sub" style="margin:0">a</span>
                                <input class="dt-input" type="time" name="dias[{{ $n }}][1][hasta]" value="{{ $f[1]['hasta'] ?? '18:00' }}">
                                <button type="button" class="dt-ico" @click="dos = false" aria-label="Quitar franja">✕</button>
                            </span>
                        </template>
                        <button type="button" class="dt-btn" x-show="!dos" @click="dos = true">+ Otra franja</button>
                    </div>
                </div>
            @endforeach
            <button class="dt-btn pri" type="submit" style="margin-top:12px">Guardar horario</button>
        </form>
    </section>

    {{-- Cierres --}}
    <section class="dt-panel" id="bloqueos">
        <div class="dt-panel-h"><h2>Cerrar días</h2><span class="dt-sub" style="margin:0;font-size:12px">Vacaciones, festivos o una tarde libre</span></div>
        @php $hoy = now($zona)->format('Y-m-d'); $manana = now($zona)->addDay()->format('Y-m-d'); @endphp
        <form method="POST" action="/dashboard/agenda/bloqueos" class="ag-cierre" x-data="{ desde: '', hasta: '', horas: false }">
            @csrf
            <div class="todo" style="display:flex;flex-wrap:wrap;gap:8px">
                <button type="button" class="dt-btn" @click="desde = hasta = @js($hoy)">Hoy</button>
                <button type="button" class="dt-btn" @click="desde = hasta = @js($manana)">Mañana</button>
            </div>
            <label><span class="dt-label">Desde el día</span><input class="dt-input" type="date" name="desde_fecha" required min="{{ $hoy }}" x-model="desde" @change="if (!hasta || hasta < desde) hasta = desde"></label>
            <label><span class="dt-label">Hasta el día</span><input class="dt-input" type="date" name="hasta_fecha" required min="{{ $hoy }}" x-model="hasta"></label>
            <label class="todo" style="display:flex;gap:10px;align-items:center;cursor:pointer"><input type="checkbox" x-model="horas"> Cerrar solo unas horas</label>
            <template x-if="horas"><label><span class="dt-label">Desde las</span><input class="dt-input" type="time" name="desde_hora" required></label></template>
            <template x-if="horas"><label><span class="dt-label">Hasta las</span><input class="dt-input" type="time" name="hasta_hora" required></label></template>
            <label class="todo"><span class="dt-label">Motivo (opcional, solo tú lo ves)</span><input class="dt-input" name="motivo" maxlength="120" placeholder="Vacaciones"></label>
            <div class="todo"><button class="dt-btn pri" type="submit">Cerrar esos días</button></div>
        </form>
        <style>
            .ag-franjas { display:flex; flex-wrap:wrap; gap:8px 18px; align-items:center; }
            .ag-franja { display:grid; grid-template-columns:minmax(0, 132px) auto minmax(0, 132px) 40px; gap:8px; align-items:center; }
            .ag-franja .dt-input { padding:0 10px; }
            @media (max-width: 640px) { .ag-dia > label { width:100% !important; } .ag-franjas { width:100%; } .ag-franja { width:100%; grid-template-columns:minmax(0, 1fr) auto minmax(0, 1fr) 40px; } .ag-franja ::-webkit-calendar-picker-indicator { display:none; } }
            .ag-cierre { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:12px; align-items:end; max-width:560px; margin-bottom:14px; } .ag-cierre .todo { grid-column:1 / -1; }
        </style>
        @foreach($bloqueos as $b)
            <div style="display:flex;justify-content:space-between;gap:10px;align-items:center;padding:10px 0;border-top:1px solid var(--border)">
                <span>{{ $local($b->desde)->locale('es')->translatedFormat('D j M, g:i a') }} → {{ $local($b->hasta)->locale('es')->translatedFormat('D j M, g:i a') }}@if($b->motivo) · <span class="dt-sub">{{ $b->motivo }}</span>@endif</span>
                <form method="POST" action="/dashboard/agenda/bloqueos/{{ $b->id }}">@csrf @method('DELETE')<button class="dt-btn" type="submit">Abrir otra vez</button></form>
            </div>
        @endforeach
    </section>

    {{-- Reglas: ya vienen con valores que funcionan, por eso van plegadas (se abren solas si el enlace trae #reglas) --}}
    <details class="dt-panel ag-mas" id="reglas" x-data x-init="if (location.hash === '#reglas') $el.open = true">
        <summary>Reglas de reserva y mensajes</summary>
        <form method="POST" action="/dashboard/agenda/reglas" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px">
            @csrf
            <div><span class="dt-label">Zona horaria</span>
                <select class="dt-input" name="zona_horaria">@foreach(config('agenda.zonas') as $z => $nombre)<option value="{{ $z }}" @selected($ajustes->zona_horaria === $z)>{{ $nombre }}</option>@endforeach</select>
            </div>
            <div><span class="dt-label">Mostrar horas cada</span>
                <select class="dt-input" name="intervalo_min">@foreach(config('agenda.intervalos') as $i)<option value="{{ $i }}" @selected($ajustes->intervalo_min == $i)>{{ $i }} minutos</option>@endforeach</select>
            </div>
            <div><span class="dt-label">Reservar con al menos</span>
                <select class="dt-input" name="antelacion_min">@foreach([0 => 'Sin mínimo', 30 => '30 minutos', 60 => '1 hora', 120 => '2 horas', 240 => '4 horas', 720 => '12 horas', 1440 => '1 día', 2880 => '2 días'] as $v => $t)<option value="{{ $v }}" @selected($ajustes->antelacion_min == $v)>{{ $t }} de anticipación</option>@endforeach</select>
            </div>
            <div><span class="dt-label">Abrir la agenda</span>
                <select class="dt-input" name="dias_adelante">@foreach([7, 14, 30, 60, 90] as $v)<option value="{{ $v }}" @selected($ajustes->dias_adelante == $v)>{{ $v }} días hacia adelante</option>@endforeach</select>
            </div>
            <div><span class="dt-label">El cliente puede mover o cancelar hasta</span>
                <select class="dt-input" name="limite_cancelar_horas">@foreach([0 => 'La hora de la cita', 1 => '1 hora antes', 2 => '2 horas antes', 4 => '4 horas antes', 12 => '12 horas antes', 24 => '24 horas antes', 48 => '48 horas antes'] as $v => $t)<option value="{{ $v }}" @selected($ajustes->limite_cancelar_horas == $v)>{{ $t }}</option>@endforeach</select>
            </div>
            <div style="grid-column:1/-1"><span class="dt-label">Tu política de cancelación (opcional)</span>
                <textarea class="dt-input" name="politica_cancelacion" rows="3" maxlength="600" placeholder="Ejemplo: si no llegas ni avisas, la próxima cita se paga por adelantado.">{{ $ajustes->politica_cancelacion }}</textarea>
                <p class="dt-sub" style="font-size:12px">Tus clientes la ven antes de reservar y en su cita, junto al límite para mover o cancelar que elegiste arriba.</p>
            </div>
            <div style="grid-column:1/-1"><span class="dt-label">Mensaje del botón de WhatsApp</span>
                <textarea class="dt-input" name="mensaje_whatsapp" rows="3" maxlength="500">{{ $ajustes->mensaje_whatsapp ?: config('agenda.mensaje_whatsapp') }}</textarea>
                <p class="dt-sub" style="font-size:12px">Se usa en el botón WhatsApp de cada cita. Escribe {nombre}, {servicio}, {fecha}, {hora} y {enlace} donde quieras esos datos.</p>
            </div>
            <div><button class="dt-btn pri" type="submit">Guardar reglas</button></div>
        </form>
    </details>

    {{-- Google Calendar --}}
    <details class="dt-panel ag-mas" id="google" x-data x-init="if (location.hash === '#google') $el.open = true">
        <summary>Google Calendar{{ $ajustes->conGoogle() ? ' · conectado' : '' }}</summary>
        @if(!$google)
            <p class="dt-sub">La conexión con Google Calendar aún no está habilitada en el portal. Pronto podrás activarla aquí.</p>
        @elseif($ajustes->conGoogle())
            <p style="margin:0 0 12px">Conectado{{ $ajustes->google_correo ? ' con ' . $ajustes->google_correo : '' }}. Tus citas aparecen en tu calendario y tus eventos ocupados bloquean la agenda.</p>
            <form method="POST" action="/dashboard/agenda/google/desconectar">@csrf<button class="dt-btn danger" type="submit">Desconectar</button></form>
        @else
            <p class="dt-sub" style="margin:0 0 12px">Tus citas confirmadas se guardan en tu Google Calendar y lo que ya tienes ocupado ahí no se puede reservar.</p>
            <a class="dt-btn pri" href="/dashboard/agenda/google/conectar">Conectar Google Calendar</a>
        @endif
    </details>
@endsection
