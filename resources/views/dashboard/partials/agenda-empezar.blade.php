{{-- Arranque de la agenda: un servicio y el horario en una sola pantalla. Lo demás queda con valores que ya funcionan --}}
<section class="dt-panel ag-emp" x-data="{ nombre: @js(old('nombre', '')), min: @js((int) old('duracion_min', 30)), dias: @js(array_map('strval', old('dias', ['1', '2', '3', '4', '5']))), enviando: false }">
    <h2 style="margin:0;font-size:20px;font-weight:800;letter-spacing:-.02em">Abre tu agenda en un minuto</h2>
    <p class="dt-sub">Con esto tus clientes ya pueden reservar. Después agregas más servicios.</p>
    @if($errors->any())<p role="alert" style="color:var(--bad-t);margin:12px 0 0">{{ $errors->first() }}</p>@endif
    <form method="POST" action="/dashboard/agenda/empezar" @submit="enviando = true">
        @csrf
        <div>
            <label class="dt-label" for="em-nombre">¿Qué pueden reservar?</label>
            <input class="dt-input" id="em-nombre" name="nombre" x-model="nombre" required maxlength="80" placeholder="ej. Corte de cabello">
            <div class="ag-chips">
                @foreach(['Consulta' => 30, 'Asesoría' => 60, 'Clase' => 60, 'Visita' => 45] as $idea => $minutos)
                    <button type="button" class="dt-btn" @click="nombre = @js($idea); min = {{ $minutos }}">{{ $idea }}</button>
                @endforeach
            </div>
        </div>
        <div class="ag-dos">
            <div><label class="dt-label" for="em-min">¿Cuánto dura?</label>
                <select class="dt-input" id="em-min" name="duracion_min" x-model.number="min">
                    @foreach([15 => '15 minutos', 20 => '20 minutos', 30 => '30 minutos', 40 => '40 minutos', 45 => '45 minutos', 60 => '1 hora', 90 => '1 hora y media', 120 => '2 horas'] as $v => $t)<option value="{{ $v }}" @selected($v === (int) old('duracion_min', 30))>{{ $t }}</option>@endforeach
                </select>
            </div>
            <div><label class="dt-label" for="em-precio">Precio {{ $moneda }} (opcional)</label><input class="dt-input" id="em-precio" type="number" inputmode="decimal" name="precio" min="0" step="any" value="{{ old('precio') }}"></div>
        </div>
        <fieldset>
            <legend class="dt-label">¿Qué días atiendes?</legend>
            <div class="ag-semana">
                @foreach([1 => ['L', 'Lunes'], 2 => ['M', 'Martes'], 3 => ['X', 'Miércoles'], 4 => ['J', 'Jueves'], 5 => ['V', 'Viernes'], 6 => ['S', 'Sábado'], 0 => ['D', 'Domingo']] as $n => [$letra, $dia])
                    <label title="{{ $dia }}"><input type="checkbox" name="dias[]" value="{{ $n }}" x-model="dias" aria-label="{{ $dia }}"><span aria-hidden="true">{{ $letra }}</span></label>
                @endforeach
            </div>
        </fieldset>
        <div class="ag-dos">
            <div><label class="dt-label" for="em-desde">Abres a las</label><input class="dt-input" id="em-desde" type="time" name="desde" required value="{{ old('desde', '08:00') }}"></div>
            <div><label class="dt-label" for="em-hasta">Cierras a las</label><input class="dt-input" id="em-hasta" type="time" name="hasta" required value="{{ old('hasta', '18:00') }}"></div>
        </div>
        <label style="display:flex;gap:10px;align-items:center;cursor:pointer"><input type="checkbox" name="almuerzo" value="1" @checked($errors->isEmpty() || old('almuerzo'))> Cierro al mediodía, de 12 a 2</label>
        <button class="dt-btn pri" type="submit" :disabled="enviando || !dias.length" style="height:48px;justify-content:center" x-text="enviando ? 'Abriendo…' : 'Abrir mi agenda'">Abrir mi agenda</button>
    </form>
</section>
<style>
    .ag-emp { max-width:560px; margin-bottom:18px; }
    .ag-emp form { display:grid; gap:18px; margin:20px 0 0; }
    .ag-emp fieldset { border:0; margin:0; padding:0; min-width:0; }
    .ag-chips { display:flex; flex-wrap:wrap; gap:6px; margin-top:8px; }
    .ag-dos { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:12px; align-items:end; }
    .ag-semana { display:grid; grid-template-columns:repeat(7, minmax(0, 1fr)); gap:6px; }
    .ag-semana label { position:relative; cursor:pointer; }
    .ag-semana input { position:absolute; opacity:0; inset:0; width:100%; height:100%; margin:0; cursor:pointer; }
    .ag-semana span { display:grid; place-items:center; height:44px; border-radius:12px; border:1px solid var(--border); background:var(--sunken); font-weight:700; font-size:14px; color:var(--muted); }
    .ag-semana input:checked + span { background:var(--pri-bg); border-color:var(--pri-line); color:var(--on-pri); }
    .ag-semana input:focus-visible + span { box-shadow:var(--ring); }
</style>
