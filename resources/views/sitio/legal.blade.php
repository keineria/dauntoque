@extends('sitio.layout')
{{--
    Política de privacidad o términos y condiciones de una versión (resources/sitio/legales.php).
    $acabado = 'privacidad' | 'terminos'; $legal = sus textos; $datosLegales = responsable, correo, precios…
--}}
@php
    $c = $legal;
    $l = fn (string $texto) => strtr($texto, $datosLegales);
    $otra = $acabado === 'privacidad' ? 'terminos' : 'privacidad';
    $schema = ['@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => $c['h1'], 'description' => $c['descripcion'],
        'url' => $canonica($codigo), 'inLanguage' => $version['hreflang'], 'isPartOf' => ['@id' => $dominio . '/#web'], 'dateModified' => $datosLegales[':fecha']];
@endphp

@section('titulo', $c['titulo'])
@section('descripcion', $c['descripcion'])
@section('schema')
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection

@section('contenido')
    <section class="sec light pagina-legal">
        <div class="wrap">
            <nav class="migas-claro" aria-label="Breadcrumb"><a href="{{ $ir($codigo, 'inicio') }}">DaUnToque</a> / {{ $c['corto'] }}</nav>
            <div class="head">
                <h1>{{ $c['h1'] }}</h1>
                <p class="lead mut">{{ $l($c['sub']) }}</p>
                <p class="nota">{{ $t['nav']['actualizado'] }}: <time datetime="{{ $datosLegales[':fecha'] }}">{{ $datosLegales[':fecha'] }}</time></p>
            </div>

            <article class="prosa">
                @foreach ($c['secciones'] as $sec)
                    <section>
                        <h2>{{ $sec['h'] }}</h2>
                        @foreach ($sec['p'] ?? [] as $parrafo)
                            <p>{{ $l($parrafo) }}</p>
                        @endforeach
                        @if (!empty($sec['lista']))
                            <ul>
                                @foreach ($sec['lista'] as $item)
                                    <li><svg width="18" height="18" aria-hidden="true"><use href="#ok"/></svg><span>{{ $l($item) }}</span></li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @endforeach
                <p><a href="{{ $ir($codigo, 'legal', $otra) }}">{{ $t['nav'][$otra] }}</a></p>
            </article>
        </div>
    </section>
@endsection
