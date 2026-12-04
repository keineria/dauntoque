@extends('sitio.layout')
{{--
    Página de contenido: guía, profesión o ciudad (resources/sitio/contenidos.php).
    $acabado = clave de la página; $contenido = sus textos en el idioma de la versión.
--}}
@php
    $c = $contenido;
    $tipo = \App\Console\Commands\GenerarSitio::$contenidos[$acabado]['tipo'];
    $url = $canonica($codigo);
    $schemas = [];
    if ($tipo === 'guia') {
        $schemas[] = ['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $x($c['h1']), 'description' => $x($c['descripcion']),
            'inLanguage' => $version['hreflang'], 'mainEntityOfPage' => $url, 'datePublished' => $c['fecha'], 'dateModified' => $c['fecha'],
            'image' => [$dominio . $base . '/media/og-' . $version['idioma'] . '.jpg'],
            'author' => ['@id' => $dominio . '/#org'], 'publisher' => ['@id' => $dominio . '/#org']];
    } else {
        $schemas[] = ['@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => $x($c['titulo']), 'description' => $x($c['descripcion']), 'url' => $url,
            'inLanguage' => $version['hreflang'], 'isPartOf' => ['@id' => $dominio . '/#web'], 'about' => ['@type' => 'Product', 'name' => 'DaUnToque NFC',
                'brand' => ['@type' => 'Brand', 'name' => 'DaUnToque'], 'offers' => \App\Console\Commands\GenerarSitio::oferta($mercado, $url)]];
    }
    if (!empty($c['faq'])) {
        $schemas[] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn ($q) => [
            '@type' => 'Question', 'name' => $x($q[0]), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $x($q[1])],
        ], $c['faq'])];
    }
    $schemas[] = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'DaUnToque', 'item' => $dominio . '/' . $codigo . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $x($c['corto']), 'item' => $url],
    ]];
    // Otras páginas de contenido de esta versión: primero las del mismo tipo
    $otras = collect(\App\Console\Commands\GenerarSitio::contenidosDe($codigo))->except($acabado)
        ->sortBy(fn ($o) => $o['tipo'] === $tipo ? 0 : 1)->take(6);
@endphp

@section('titulo', $x($c['titulo']))
@section('descripcion', $x($c['descripcion']))
@section('schema')
    @foreach ($schemas as $s)
        <script type="application/ld+json">{!! json_encode($s, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endforeach
@endsection

@section('contenido')
    <section class="sec light">
        <div class="wrap">
            <nav class="migas-claro" aria-label="Breadcrumb"><a href="{{ $ir($codigo, 'inicio') }}">DaUnToque</a> / {{ $x($c['corto']) }}</nav>
            <div class="head">
                <span class="eyebrow">{{ $x($c['eyebrow']) }}</span>
                <h1>{{ $x($c['h1']) }}</h1>
                <p class="lead mut">{{ $x($c['sub']) }}</p>
                @if ($tipo === 'guia')<p class="nota">{{ $t['nav']['actualizado'] }}: <time datetime="{{ $c['fecha'] }}">{{ $c['fecha'] }}</time></p>@endif
                <div class="ctas" data-compra>
                    <a class="btn btn-pri" href="{{ $comprar() }}" @if($compraExterna) target="_blank" rel="noopener" @endif>{{ $t['nav']['comprar'] }} · {{ $mercado['precioTexto'] }} {{ $mercado['moneda'] }}</a>
                    <a class="btn btn-sec" href="{{ $ir($codigo, 'tarjeta', 'matte-black') }}">{{ $t['nav']['tarjetas'] }}</a>
                </div>
            </div>

            <article class="prosa">
                @foreach ($c['secciones'] as $sec)
                    <section>
                        <h2>{{ $x($sec['h']) }}</h2>
                        @foreach ($sec['p'] ?? [] as $parrafo)
                            <p>{{ $x($parrafo) }}</p>
                        @endforeach
                        @if (!empty($sec['lista']))
                            <ul>
                                @foreach ($sec['lista'] as $item)
                                    <li><svg width="18" height="18" aria-hidden="true"><use href="#ok"/></svg><span>{{ $x($item) }}</span></li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @endforeach

                @if (!empty($c['faq']))
                    <section>
                        <h2>{{ $t['nav']['preguntas'] }}</h2>
                        <div class="faq">
                            @foreach ($c['faq'] as $q)
                                <details><summary>{{ $x($q[0]) }}</summary><p>{{ $x($q[1]) }}</p></details>
                            @endforeach
                        </div>
                    </section>
                @endif

                <section>
                    <h2>{{ $x($c['cierre']) }}</h2>
                    <div class="ctas" data-compra>
                        <a class="btn btn-pri" href="{{ $comprar() }}" @if($compraExterna) target="_blank" rel="noopener" @endif>{{ $t['nav']['comprar'] }} · {{ $mercado['precioTexto'] }} {{ $mercado['moneda'] }}</a>
                        <a class="btn btn-wa" href="{{ $wa($t['waDuda']) }}" target="_blank" rel="noopener"><svg width="20" height="20" aria-hidden="true"><use href="#wa"/></svg>{{ $t['escribenos'] }}</a>
                    </div>
                </section>

                @if ($otras->isNotEmpty())
                    <section>
                        <h2>{{ $t['nav']['relacionados'] }}</h2>
                        <nav class="relacionados" aria-label="{{ $t['nav']['relacionados'] }}">
                            <a href="{{ $ir($codigo, 'tarjeta', 'matte-black') }}">{{ $t['acabados']['matte-black']['nombre'] }}</a>
                            <a href="{{ $ir($codigo, 'tarjeta', 'crystal') }}">{{ $t['acabados']['crystal']['nombre'] }}</a>
                            @foreach ($otras as $clave => $o)
                                <a href="{{ $ir($codigo, 'contenido', $clave) }}">{{ $x($o[$version['idioma']]['corto']) }}</a>
                            @endforeach
                        </nav>
                    </section>
                @endif
            </article>
        </div>
    </section>
@endsection
