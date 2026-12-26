{{-- Formulario de un servicio de la agenda (nuevo si $s es null): nombre, duración y precio a la vista; lo demás, plegado --}}
<form method="POST" action="/dashboard/agenda/servicios" class="ag-servicio">
    @csrf
    @if($s)<input type="hidden" name="id" value="{{ $s->id }}">@endif
    <label class="todo"><span class="dt-label">Nombre</span><input class="dt-input" name="nombre" required maxlength="80" value="{{ $s->nombre ?? '' }}" placeholder="Corte de cabello"></label>
    <label><span class="dt-label">Duración (min)</span><input class="dt-input" type="number" inputmode="numeric" name="duracion_min" required min="5" max="720" step="5" value="{{ $s->duracion_min ?? 30 }}"></label>
    <label><span class="dt-label">Precio {{ $moneda }} (opcional)</span><input class="dt-input" type="number" inputmode="decimal" name="precio" min="0" step="any" value="{{ isset($s->precio) ? (float) $s->precio : '' }}"></label>
    <details class="todo" @if($s && ($s->colchon_min || $s->descripcion || $s->requiere_aprobacion)) open @endif>
        <summary>Más opciones</summary>
        <div class="ag-servicio">
            <label class="todo"><span class="dt-label">Descripción</span><input class="dt-input" name="descripcion" maxlength="200" value="{{ $s->descripcion ?? '' }}" placeholder="Lo que incluye"></label>
            <label><span class="dt-label">Descanso después (min)</span><input class="dt-input" type="number" inputmode="numeric" name="colchon_min" min="0" max="240" step="5" value="{{ $s->colchon_min ?? 0 }}"></label>
            <label class="todo" style="display:flex;gap:10px;align-items:center;cursor:pointer">
                <input type="checkbox" name="requiere_aprobacion" value="1" @checked($s->requiere_aprobacion ?? false)>
                Pedir mi aprobación antes de confirmar las reservas de este servicio
            </label>
        </div>
    </details>
    <div class="todo"><button class="dt-btn pri" type="submit">{{ $s ? 'Guardar cambios' : 'Crear servicio' }}</button></div>
</form>
@once
    <style>
        .ag-servicio { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:12px; align-items:end; margin-top:12px; }
        .ag-servicio .todo { grid-column:1 / -1; }
        .ag-servicio summary, .ag-mas > summary { cursor:pointer; font-weight:600; }
        .ag-mas > summary { font-size:15px; font-weight:700; }
        .ag-mas > summary + * { margin-top:16px; }
    </style>
@endonce
