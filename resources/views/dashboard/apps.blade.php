@extends('layouts.app')

@section('contenido')
    <div class="dt-head">
        <div>
            <h1 class="dt-h1">Apps</h1>
            <p class="dt-sub">Súmale funciones a tu perfil. Activa solo lo que necesitas y apágalo cuando quieras.</p>
        </div>
    </div>

    @foreach($grupos as $titulo => $apps)
    @continue($apps->isEmpty())
    <h2 class="ap-titulo">{{ $titulo }} <span>{{ $apps->count() }}</span></h2>
    <div class="ap-grid">
        @foreach($apps as $a)
            @php $activa = $a['app'] ?? null; @endphp
            <section class="dt-panel {{ !empty($a['proximamente']) ? 'ap-pronto' : '' }}">
                <div style="display:flex;gap:12px;align-items:center">
                    <span class="ap-icono" aria-hidden="true">{{ $a['icono'] }}</span>
                    <div>
                        <b style="font-size:15px">{{ $a['nombre'] }}</b><br>
                        @if(!empty($a['proximamente']))
                            <span class="dt-chip">Próximamente</span>
                        @elseif($activa && $activa->vigente() && !empty($a['pendiente']))
                            <span class="dt-chip warn">Falta configurarla</span>
                        @elseif($activa && $activa->vigente())
                            <span class="dt-chip up">Activa</span>
                        @elseif($activa)
                            <span class="dt-chip down">Vencida</span>
                        @endif
                    </div>
                </div>
                <p class="dt-sub" style="margin:0;flex:1">{{ $a['resumen'] }}</p>
                @if(empty($a['proximamente']))
                    @if($activa)
                        <span class="dt-sub" style="margin:0;font-size:12px">{{ !empty($a['sin_vencimiento']) && $activa->vigente() ? 'Activa. Es gratis.' : ($activa->vigente() ? 'Activa hasta el ' . $activa->vence_en->format('d/m/Y') . '.' : 'Venció el ' . $activa->vence_en->format('d/m/Y') . '.') }}</span>
                        @if($a['renovar'] && $a['renovar']['enLinea']) @include('dashboard.partials.renovar-app', ['r' => $a['renovar']]) @endif
                        @if($activa->vigente() && !empty($a['pendiente']))
                            <a class="dt-btn pri" href="{{ $a['abrir'] }}">Terminar de configurar</a>
                            <span class="dt-sub" style="margin:0;font-size:12px">{{ $a['pendiente'] }}</span>
                        @else
                            <a class="dt-btn {{ $a['renovar'] ? '' : 'pri' }}" href="{{ $a['abrir'] }}">Abrir</a>
                        @endif
                    @else
                        <span class="dt-sub" style="margin:0;font-size:12px">{{ $a['precio'] }}</span>
                        <div style="display:flex;gap:8px">
                            <form method="POST" action="{{ $a['activar'] }}" style="flex:1">@csrf<button class="dt-btn pri" type="submit" style="width:100%;justify-content:center">Activar</button></form>
                            <a class="dt-btn" href="{{ $a['abrir'] }}">Ver más</a>
                        </div>
                    @endif
                @endif
            </section>
        @endforeach
    </div>
    @endforeach
    <style>
        .ap-titulo { display:flex; align-items:center; gap:8px; margin:26px 0 12px; font-size:15px; font-weight:800; letter-spacing:-.01em; }
        .ap-titulo:first-of-type { margin-top:0; }
        .ap-titulo span { font-size:11px; padding:2px 8px; border-radius:99px; background:var(--soft-2); color:var(--muted); }
        .ap-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:16px; }
        .ap-grid > .dt-panel { display:flex; flex-direction:column; gap:12px; margin:0; }
        .ap-grid > .ap-pronto { background:transparent; border-style:dashed; }
        .ap-icono { width:46px; height:46px; border-radius:14px; background:var(--soft-2); display:grid; place-items:center; font-size:24px; flex:none; }
    </style>
@endsection
