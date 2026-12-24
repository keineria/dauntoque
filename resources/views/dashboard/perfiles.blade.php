@extends('layouts.app')

@section('contenido')
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="{{ \App\Support\Tipografias::urlGoogle() }}">
<div x-data="gestorPerfiles()" x-init="iniciar()">

    <div class="dt-head">
        <div>
            <h1 class="dt-h1">Mis perfiles</h1>
            <p class="dt-sub">Cada perfil tiene su propio estilo. Tu tarjeta y tu enlace abren el que tiene la etiqueta verde.</p>
        </div>
        <div class="dt-panel" style="display:flex;align-items:center;gap:14px;padding:8px 8px 8px 14px;min-height:56px">
            <div>
                <b style="font-size:13px;padding-right:8px"><span x-text="fichas.length"></span> de {{ $limite }} perfiles</b>
                <div style="width:90px;height:5px;border-radius:9px;background:var(--soft-2);overflow:hidden;margin-top:4px">
                    <div style="height:100%;background:var(--primary)" :style="{ width: Math.min(100, fichas.length * 100 / {{ $limite }}) + '%' }"></div>
                </div>
            </div>
            <button class="dt-btn pri" @click="nuevo()" x-show="fichas.length < {{ $limite }}">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>Nuevo perfil
            </button>
            @if($paquetes)
                <button class="dt-btn pri" @click="masPerfiles()" x-show="fichas.length >= {{ $limite }}" x-cloak>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Más perfiles
                </button>
            @endif
        </div>
    </div>

    {{-- Regreso del pago: el aviso de Bold puede tardar unos segundos en llegar --}}
    @if(request()->boolean('paquete'))
        <section class="dt-panel" role="status" style="margin-bottom:18px;border-color:var(--primary-line)">
            @if($paqueteActual)
                <b>Listo: ya puedes tener {{ $paqueteActual['total'] }} perfiles.</b>
                <p class="dt-sub">Toca «Nuevo perfil» para crear el siguiente.</p>
            @else
                <b>Estamos confirmando tu pago.</b>
                <p class="dt-sub">Suele tardar menos de un minuto. <a href="/dashboard/perfiles?paquete=1" style="color:var(--link)">Actualizar</a></p>
            @endif
        </section>
    @elseif($paqueteActual && $paqueteActual['vence'] && $paqueteActual['vence']->lt(now()->addDays(30)))
        <section class="dt-panel" style="margin-bottom:18px;border-color:rgba(245,158,11,.45);display:flex;flex-wrap:wrap;gap:12px;justify-content:space-between;align-items:center">
            <span>Tu paquete de {{ $paqueteActual['total'] }} perfiles vence el {{ $paqueteActual['vence']->format('d/m/Y') }}.</span>
            <button class="dt-btn pri" type="button" @click="masPerfiles()">Renovar</button>
        </section>
    @endif

    {{-- Fichas de perfiles --}}
    <section class="dt-panel" aria-labelledby="h-perfiles">
        <div class="dt-panel-h"><h2 id="h-perfiles">Perfiles</h2></div>

        <template x-if="fichas.length === 0">
            <button class="dt-new" style="max-width:320px;width:100%" @click="nuevo()">
                <div><b style="display:block;color:var(--text)">Crea tu primer perfil</b><small>Con tu nombre ya puedes empezar.</small></div>
            </button>
        </template>

        <div class="dt-tiles" x-show="fichas.length > 0">
            <template x-for="p in fichas" :key="p.id">
                <div class="dt-tile" :class="p.id === sel ? 'sel' : ''">
                    <button class="dt-thumb" @click="elegir(p.id)" :aria-label="'Elegir ' + p.nombrePerfil">
                        <x-mini-perfil var="p" />
                        <span class="dt-badge" x-show="p.publico">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg>
                            <span x-text="p.tieneChip ? 'En tu tarjeta' : 'Público'"></span>
                        </span>
                        <span class="dt-check" x-show="p.id === sel"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg></span>
                    </button>
                    <div style="display:flex;justify-content:space-between;gap:8px;align-items:flex-start">
                        <div style="min-width:0">
                            <b style="display:block;font-size:14px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" x-text="p.nombrePerfil"></b>
                            <small style="color:var(--muted);font-size:12px" x-text="'@' + p.nickname + ' · ' + nombreEstilo(p.tema)"></small>
                        </div>
                        <div style="display:flex;gap:4px;flex:none">
                            <a class="dt-ico" :href="'/editor?id=' + p.id" title="Editar datos" aria-label="Editar datos">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 20h4L19 9l-4-4L4 16z"/></svg>
                            </a>
                            <a class="dt-ico" x-show="p.publico" :href="'/' + p.nickname" target="_blank" title="Ver perfil público" aria-label="Ver perfil público">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            </a>
                            <div style="position:relative" x-data="{ abierto: false }">
                                <button class="dt-ico" @click="abierto = !abierto" @click.away="abierto = false" title="Más opciones" aria-label="Más opciones">
                                    <svg viewBox="0 0 24 24" fill="currentColor"><circle cx="5" cy="12" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="19" cy="12" r="1.8"/></svg>
                                </button>
                                <div x-show="abierto" x-cloak class="dt-pop" @keydown.escape.window="abierto = false">
                                    <button class="dt-btn" style="width:100%;justify-content:flex-start;border:0" @click="abierto = false; duplicar(p)">Duplicar</button>
                                    <button class="dt-btn danger" style="width:100%;justify-content:flex-start;border:0" @click="abierto = false; pedirEliminar(p)">Eliminar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- La acción más importante de esta pantalla, con su nombre a la vista y no solo un ícono --}}
                    <button type="button" class="dt-btn" x-show="!p.publico" @click="activar(p)" :disabled="activando" style="width:100%">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 8a8 8 0 0 1 0 8M9.5 6a12 12 0 0 1 0 12M13 4a16 16 0 0 1 0 16"/></svg>
                        <span x-text="activando ? 'Cambiando…' : 'Mostrar en mi tarjeta'">Mostrar en mi tarjeta</span>
                    </button>
                </div>
            </template>

            <button class="dt-new" x-show="fichas.length < {{ $limite }}" @click="nuevo()">
                <div style="display:flex;flex-direction:column;align-items:center;gap:6px;font-size:13px">
                    <span style="width:34px;height:34px;border-radius:50%;background:var(--card);border:1px solid var(--border);display:grid;place-items:center;font-size:18px;color:var(--text)">+</span>
                    Nuevo perfil
                    <small style="font-size:11.5px">Tu cuenta incluye {{ $limite }} perfiles</small>
                </div>
            </button>
            @if($paquetes && $limite < max(array_column($paquetes, 'total')))
                <button class="dt-new" x-show="fichas.length >= {{ $limite }}" x-cloak @click="masPerfiles()">
                    <div style="display:flex;flex-direction:column;align-items:center;gap:6px;font-size:13px">
                        <span style="width:34px;height:34px;border-radius:50%;background:var(--primary-soft);border:1px solid var(--primary-line);display:grid;place-items:center;font-size:18px;color:var(--link)">+</span>
                        <b style="color:var(--text)">Agrega más perfiles</b>
                        @foreach($paquetes as $o)
                            @if($o['total'] > $limite)<small style="font-size:11.5px">{{ $o['total'] }} perfiles por {{ $o['precio'] }}</small>@endif
                        @endforeach
                    </div>
                </button>
            @endif
        </div>
    </section>

    {{-- Diseño y estilo del perfil seleccionado --}}
    <template x-if="actual">
    <section class="dt-panel" aria-labelledby="h-estilo" style="margin-top:18px">
        <div class="dt-panel-h">
            <h2 id="h-estilo">Diseño de <span x-text="actual.nombrePerfil"></span></h2>
            <span class="dt-chip">Se guarda solo</span>
        </div>

        {{-- Temas listos: diseño, colores y botones ya combinados --}}
        <span class="dt-label">Temas listos</span>
        <div class="dt-styles" style="margin-bottom:24px">
            <template x-for="c in combos" :key="c.id">
                <div class="dt-tile" :class="esCombo(c) ? 'sel' : ''">
                    <button class="dt-thumb" @click="aplicarCombo(c)" :aria-label="'Tema ' + c.nombre">
                        <x-mini-perfil var="({ ...actual, tema: c.tema, color: c.color, forma: c.forma, estructura: c.diseno })" :solo="true" />
                        <span class="dt-check" x-show="esCombo(c)"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg></span>
                    </button>
                    <div><b style="font-size:13px" x-text="c.nombre"></b><small style="display:block;color:var(--muted);font-size:11.5px" x-text="c.desc"></small></div>
                </div>
            </template>
        </div>

        <span class="dt-label">Diseño de la tarjeta</span>
        <div class="dt-styles" style="margin-bottom:24px">
            <template x-for="d in disenos" :key="d.id">
                <div class="dt-tile" :class="(actual.estructura || 'clasica') === d.id ? 'sel' : ''">
                    <button class="dt-thumb" @click="cambiar({ layout_estructura: d.id }, 'estructura', d.id)" :aria-label="'Diseño ' + d.nombre">
                        <x-mini-perfil var="({ ...actual, estructura: d.id })" :solo="true" />
                        <span class="dt-check" x-show="(actual.estructura || 'clasica') === d.id"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg></span>
                    </button>
                    <div><b style="font-size:13px" x-text="d.nombre"></b><small style="display:block;color:var(--muted);font-size:11.5px" x-text="d.desc"></small></div>
                </div>
            </template>
        </div>

        <span class="dt-label">Estilo de color</span>
        <div class="dt-styles">
            <template x-for="e in estilos" :key="e.id">
                <div class="dt-tile" :class="actual.tema === e.id ? 'sel' : ''">
                    <button class="dt-thumb" @click="cambiar({ tema_base: e.id }, 'tema', e.id)" :aria-label="'Estilo ' + e.nombre">
                        <x-mini-perfil var="({ ...actual, tema: e.id })" :solo="true" />
                        <span class="dt-check" x-show="actual.tema === e.id"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg></span>
                    </button>
                    <div><b style="font-size:13px" x-text="e.nombre"></b><small style="display:block;color:var(--muted);font-size:11.5px" x-text="e.desc"></small></div>
                </div>
            </template>
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:24px;margin-top:20px;align-items:flex-end">
            <div>
                <span class="dt-label">Color de acento</span>
                <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                    <template x-for="c in colores" :key="c">
                        <button class="dt-sw" :class="(actual.color || '').toLowerCase() === c ? 'on' : ''" :style="'background:' + c" @click="cambiar({ color_primario: c }, 'color', c)" :aria-label="'Color ' + c"></button>
                    </template>
                    <label class="dt-sw" style="position:relative;overflow:hidden;background:conic-gradient(red,yellow,lime,cyan,blue,magenta,red)" title="Otro color">
                        <input type="color" :value="actual.color" @change="cambiar({ color_primario: $event.target.value }, 'color', $event.target.value)" style="position:absolute;inset:0;opacity:0;cursor:pointer" aria-label="Elegir otro color">
                    </label>
                </div>
            </div>
            <div>
                <span class="dt-label">Botones</span>
                <div class="dt-seg" role="group" aria-label="Forma de botones">
                    <button :class="['rounded-xl','rounded-2xl','rounded-md'].includes(actual.forma) ? 'on' : ''" @click="cambiar({ forma_botones: 'rounded-2xl' }, 'forma', 'rounded-2xl')">Suaves</button>
                    <button :class="actual.forma === 'rounded-full' ? 'on' : ''" @click="cambiar({ forma_botones: 'rounded-full' }, 'forma', 'rounded-full')">Píldora</button>
                    <button :class="['rounded-none','-skew-x-12'].includes(actual.forma) ? 'on' : ''" @click="cambiar({ forma_botones: 'rounded-none' }, 'forma', 'rounded-none')">Rectos</button>
                </div>
            </div>
            <a class="dt-btn" :href="'/editor?id=' + actual.id + '&step=6'">Más opciones de diseño</a>
        </div>

        <span class="dt-label" style="margin-top:24px">Tipografía</span>
        <div class="dt-fuentes">
            <button type="button" class="dt-fuente" :class="!actual.tipografia ? 'on' : ''" @click="cambiar({ tipografia: '' }, 'tipografia', '')">
                <b>Aa</b><span>Según el estilo</span>
            </button>
            <template x-for="f in tipografias" :key="f.id">
                <button type="button" class="dt-fuente" :class="actual.tipografia === f.id ? 'on' : ''" @click="cambiar({ tipografia: f.id }, 'tipografia', f.id)" :aria-label="'Tipografía ' + f.nombre">
                    <b :style="'font-family:' + f.titulo">Aa</b><span :style="'font-family:' + f.texto" x-text="f.nombre"></span>
                </button>
            </template>
        </div>
        <p class="dt-sub" style="margin-top:14px;font-size:12.5px">Los cambios se guardan solos y se aplican a la página pública de este perfil.</p>
    </section>
    </template>

    @include('dashboard.partials.paquetes-perfiles')

    {{-- Confirmación de borrado --}}
    <div x-show="aEliminar" x-cloak style="position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:80;display:grid;place-items:center;padding:16px">
        <div class="dt-panel" style="max-width:400px;width:100%" @click.away="aEliminar = null">
            <h2 style="margin:0 0 6px;font-size:16px">Eliminar perfil</h2>
            <p class="dt-sub" style="margin:0 0 18px">Se eliminará «<span x-text="aEliminar?.nombrePerfil"></span>» de forma permanente. Esta acción no se puede deshacer.</p>
            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button class="dt-btn" @click="aEliminar = null">Cancelar</button>
                <button class="dt-btn pri" style="background:var(--danger);border-color:var(--danger)" @click="eliminar()">Eliminar</button>
            </div>
        </div>
    </div>

    <div class="dt-toast" :class="toastError ? 'err' : ''" x-show="toast" x-transition x-cloak role="status" x-text="toast"></div>
</div>

<script>
    function gestorPerfiles() {
        return {
            fichas: @json($fichas),
            sel: null,
            aEliminar: null,
            activando: false, toast: '', toastError: false, toastT: null, guardarT: null,
            estilos: [
                { id: 'onyx', nombre: 'Ónix', desc: 'Negro y dorado' },
                { id: 'medianoche', nombre: 'Medianoche', desc: 'Azul profundo' },
                { id: 'rose', nombre: 'Rosé', desc: 'Ciruela y oro rosa' },
                { id: 'esmeralda', nombre: 'Esmeralda', desc: 'Verde y dorado' },
                { id: 'crystal', nombre: 'Crystal', desc: 'Vidrio sobre noche' },
                { id: 'matte', nombre: 'Mate', desc: 'Negro sin brillo' },
                { id: 'luxury', nombre: 'Luxury', desc: 'Dorado nocturno' },
                { id: 'corporativo', nombre: 'Corporativo', desc: 'Claro ejecutivo' },
                { id: 'sport', nombre: 'Sport', desc: 'Energía y trama' },
                { id: 'minimalista', nombre: 'Minimal', desc: 'Blanco limpio' },
            ],
            disenos: [
                { id: 'premium', nombre: 'Premium', desc: 'Ejecutivo y sobrio' },
                { id: 'boutique', nombre: 'Boutique', desc: 'Elegante, trabajos primero' },
                { id: 'clasica', nombre: 'Clásico', desc: 'Todo en una tarjeta' },
                { id: 'moderna', nombre: 'Moderno', desc: 'Secciones y acciones arriba' },
                { id: 'feria', nombre: 'Feria', desc: 'Tu foto en grande' },
                { id: 'enlaces', nombre: 'Enlaces', desc: 'Botones para tu bio' },
                { id: 'ejecutiva', nombre: 'Deportivo', desc: 'Franja de color al lado' },
            ],
            colores: ['#3b82f6', '#c8a96a', '#d4af37', '#e8a3b8', '#2eaa6e', '#38bdf8', '#7a3fd6', '#f5f5f4'],
            combos: @json(config('combos')),
            // Tipografías del perfil (config/tipografias.php); '' deja la letra del estilo
            tipografias: @json(\App\Support\Tipografias::paraVista()),
            // ¿El perfil tiene exactamente este tema listo?
            esCombo(c) {
                const p = this.actual;
                return !!p && (p.estructura || 'clasica') === c.diseno && p.tema === c.tema && (p.color || '').toLowerCase() === c.color && p.forma === c.forma;
            },
            // Aplica diseño, estilo, color y botones de una vez (un solo guardado)
            aplicarCombo(c) {
                const p = this.actual; if (!p) return;
                Object.assign(p, { estructura: c.diseno, tema: c.tema, color: c.color, forma: c.forma });
                this.cambiar({ layout_estructura: c.diseno, tema_base: c.tema, color_primario: c.color, forma_botones: c.forma }, 'tema', c.tema);
            },

            get actual() { return this.fichas.find(p => p.id === this.sel) || null; },

            iniciar() {
                this.sel = this.fichas[0]?.id ?? null;
            },
            nombreEstilo(id) { return (this.estilos.find(e => e.id === id) || { nombre: id }).nombre; },
            avisar(m, error = false) {
                this.toast = m; this.toastError = error;
                clearTimeout(this.toastT); this.toastT = setTimeout(() => this.toast = '', 2600);
            },
            elegir(id) { this.sel = id; },
            // El editor sin id crea un perfil nuevo y empieza por el paso del usuario
            nuevo() { window.location.href = '/editor'; },

            async llamar(url, metodo, cuerpo = null) {
                const r = await fetch(url, {
                    method: metodo,
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                    body: cuerpo,
                });
                return r.json();
            },

            // Cambia el estilo en la miniatura al instante y lo guarda un momento después
            cambiar(parcial, campo, valor) {
                const p = this.actual; if (!p) return;
                p[campo] = valor;
                p.diseno = { ...p.diseno, ...parcial };
                clearTimeout(this.guardarT);
                this.guardarT = setTimeout(() => this.guardarDiseno(p), 500);
            },
            async guardarDiseno(p) {
                const datos = new FormData();
                datos.append('perfil_id', p.id);
                datos.append('design_config', JSON.stringify(p.diseno));
                try {
                    const r = await this.llamar('/perfil/guardar', 'POST', datos);
                    r.status === 'success' ? this.avisar('Estilo guardado') : this.avisar(r.message || 'No se pudo guardar el estilo.', true);
                } catch (e) { this.avisar('Sin conexión con el servidor.', true); }
            },

            async activar(p) {
                this.activando = true;
                try {
                    const r = await this.llamar(`/perfil/${p.id}/activar`, 'POST');
                    if (r.status !== 'success') return this.avisar(r.message, true);
                    // El chip se muda con el perfil público, que siempre va de primero en la lista
                    const chip = this.fichas.some(x => x.tieneChip);
                    this.fichas = [p, ...this.fichas.filter(x => x.id !== p.id)].map(x => ({ ...x, publico: x.id === p.id, tieneChip: chip && x.id === p.id }));
                    this.avisar(`Listo: tu tarjeta y tu enlace ahora abren «${p.nombrePerfil}»`);
                } catch (e) { this.avisar('Sin conexión con el servidor.', true); }
                finally { this.activando = false; }
            },
            masPerfiles() { this.$refs.paquetes.showModal(); },
            async duplicar(p) {
                if (this.fichas.length >= {{ $limite }} && {{ $paquetes ? 'true' : 'false' }}) return this.masPerfiles();
                try {
                    const r = await this.llamar(`/perfil/${p.id}/duplicar`, 'POST');
                    if (r.status !== 'success') return this.avisar(r.message, true);
                    window.location.reload();
                } catch (e) { this.avisar('Sin conexión con el servidor.', true); }
            },
            pedirEliminar(p) {
                if (p.publico) return this.avisar('No puedes eliminar el perfil que se ve en público. Muestra otro primero.', true);
                this.aEliminar = p;
            },
            async eliminar() {
                const p = this.aEliminar; this.aEliminar = null;
                try {
                    const r = await this.llamar(`/perfil/${p.id}/eliminar`, 'DELETE');
                    if (r.status !== 'success') return this.avisar(r.message, true);
                    this.fichas = this.fichas.filter(x => x.id !== p.id);
                    this.sel = this.fichas[0]?.id ?? null;
                    this.avisar('Perfil eliminado');
                } catch (e) { this.avisar('Sin conexión con el servidor.', true); }
            },

        };
    }
</script>
@endsection