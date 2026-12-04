<?php

namespace Tests\Feature;

use App\Console\Commands\GenerarSitio;
use App\Models\Profile;
use App\Models\Tarjeta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/** SEO: datos estructurados y mapa de los perfiles públicos, robots.txt y metadatos del sitio de ventas. */
class SeoTest extends TestCase
{
    use RefreshDatabase;

    /** Cliente con su tarjeta activada (servicio vigente o vencido). */
    private function cliente(bool $vigente = true): User
    {
        $user = User::factory()->create();
        Tarjeta::create(['user_id' => $user->id, 'nfc_uid' => 'UID-' . $user->id, 'activada_en' => now()->subDays(10),
            'vence_en' => $vigente ? now()->addDays(300) : now()->subDay()]);

        return $user;
    }

    private function perfil(array $datos = []): Profile
    {
        return Profile::create($datos + [
            'user_id' => $this->cliente()->id, 'nickname' => 'sofia', 'tipo_perfil' => 'corporativo',
            'nombre' => 'Sofía Rojas', 'profesion' => 'Arquitecta', 'bio' => "Diseño casas\nque se viven.",
            'telefono' => '+57 300 111 2233', 'correo_contacto' => 'sofia@example.com',
            'redes_sociales' => [['id' => 'ig', 'usuario' => '@sofia.arq']],
        ]);
    }

    public function test_el_perfil_trae_datos_estructurados_y_contacto_sin_javascript(): void
    {
        $this->perfil();

        $html = $this->get('/sofia')->assertOk()->getContent();

        $this->assertStringContainsString('<title>Sofía Rojas · Arquitecta | DaUnToque</title>', $html);
        $this->assertStringContainsString('content="Arquitecta. Diseño casas que se viven."', $html);
        preg_match('#<script type="application/ld\+json">(.+?)</script>#s', $html, $m);
        $schema = json_decode($m[1], true);
        $this->assertSame('ProfilePage', $schema['@type']);
        $this->assertSame('Person', $schema['mainEntity']['@type']);
        $this->assertSame('Arquitecta', $schema['mainEntity']['jobTitle']);
        $this->assertSame(['https://instagram.com/sofia.arq'], $schema['mainEntity']['sameAs']);
        // Respaldo sin JavaScript con el nombre y los enlaces de contacto
        $this->assertMatchesRegularExpression('#<noscript>\s*<main class="pp-sinjs">.*<h1>Sofía Rojas</h1>.*https://wa\.me/573001112233.*</noscript>#s', $html);
    }

    public function test_el_perfil_de_empresa_se_marca_como_negocio(): void
    {
        $this->perfil(['tipo_perfil' => 'empresa']);

        preg_match('#<script type="application/ld\+json">(.+?)</script>#s', $this->get('/sofia')->getContent(), $m);

        $this->assertSame('LocalBusiness', json_decode($m[1], true)['mainEntity']['@type']);
    }

    public function test_el_mapa_de_perfiles_lista_solo_el_enlace_permanente_de_cada_cliente(): void
    {
        $perfil = $this->perfil();
        Profile::create(['user_id' => $perfil->user_id, 'nickname' => 'sofia-personal', 'tipo_perfil' => 'hobbies', 'nombre' => 'Sofi']);

        $xml = $this->get('/sitemap-perfiles.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();

        $this->assertStringContainsString('<loc>' . Profile::urlPublica('sofia') . '</loc>', $xml);
        $this->assertStringNotContainsString('sofia-personal', $xml);
        // Un perfil vacío (de prueba) no entra al mapa
        Profile::create(['user_id' => User::factory()->create()->id, 'nickname' => 'prueba-vacia', 'tipo_perfil' => 'corporativo', 'nombre' => 'Prueba']);
        \Illuminate\Support\Facades\Cache::forget('seo.mapa-perfiles');
        $this->assertStringNotContainsString('prueba-vacia', $this->get('/sitemap-perfiles.xml')->getContent());
        $this->assertNotFalse(simplexml_load_string($xml));
    }

    public function test_google_no_guarda_perfiles_de_prueba_sin_servicio_ni_de_la_lista(): void
    {
        $this->perfil();
        $this->perfil(['nickname' => 'Prueba', 'user_id' => $this->cliente()->id]);
        $this->perfil(['nickname' => 'sin-tarjeta', 'user_id' => User::factory()->create()->id]);
        $this->perfil(['nickname' => 'vencido', 'user_id' => $this->cliente(false)->id]);
        $this->perfil(['nickname' => 'del-admin', 'user_id' => User::factory()->create(['es_admin' => true])->id]);

        $xml = $this->get('/sitemap-perfiles.xml')->getContent();

        foreach (['sofia', 'del-admin'] as $sale) {
            $this->assertStringContainsString('<loc>' . Profile::urlPublica($sale) . '</loc>', $xml);
            $this->assertStringContainsString('content="index, follow, max-image-preview:large"', $this->get('/' . $sale)->getContent());
        }
        foreach (['Prueba', 'sin-tarjeta', 'vencido'] as $noSale) {
            $this->assertStringNotContainsString('<loc>' . Profile::urlPublica($noSale) . '</loc>', $xml);
            // El perfil se sigue viendo, pero Google no lo guarda
            $this->assertStringContainsString('<meta name="robots" content="noindex, follow">', $this->get('/' . $noSale)->assertOk()->getContent());
        }
    }

    public function test_robots_protege_lo_privado_y_anuncia_los_dos_mapas(): void
    {
        $robots = GenerarSitio::robots('https://dauntoque.com');

        foreach (['Disallow: /dashboard', 'Disallow: /admin', 'Disallow: /pedido/', 'Disallow: /cita/', 'Disallow: /activar/',
            'Sitemap: https://dauntoque.com/sitemap.xml', 'Sitemap: https://dauntoque.com/sitemap-perfiles.xml'] as $linea) {
            $this->assertStringContainsString($linea, $robots);
        }
        $this->assertContains('sitemap-perfiles.xml', config('perfiles.reservados'));
    }

    public function test_el_sitio_genera_guias_profesiones_y_ciudades_con_su_seo(): void
    {
        $carpeta = sys_get_temp_dir() . '/sitio-contenido-' . uniqid();
        $this->artisan('sitio:generar', ['--destino' => $carpeta, '--base' => '', '--indexar' => true])->assertSuccessful();
        $leer = fn (string $ruta) => File::exists("$carpeta/$ruta/index.html") ? File::get("$carpeta/$ruta/index.html") : null;
        $bogota = $leer('es-co/tarjeta-nfc-bogota');
        $guia = $leer('es-co/guias/que-es-una-tarjeta-nfc');
        $guiaEn = $leer('en-us/guides/what-is-an-nfc-business-card');
        $realtors = $leer('en-us/nfc-business-card-for-realtors');
        $bogotaUsa = $leer('es-us/tarjeta-nfc-bogota');
        $inicio = $leer('es-co');
        $inicioEn = $leer('en-us');
        $mapa = File::get("$carpeta/sitemap.xml");
        File::deleteDirectory($carpeta);

        // Cada página existe solo en sus versiones: Bogotá solo en Colombia
        $this->assertNotNull($bogota);
        $this->assertNull($bogotaUsa);
        $this->assertStringContainsString('<title>Tarjeta de presentación NFC en Bogotá | DaUnToque</title>', $bogota);
        $this->assertStringContainsString('<h1>Tarjeta de presentación NFC en Bogotá</h1>', $bogota);
        $this->assertStringContainsString('<link rel="canonical" href="https://dauntoque.com/es-co/tarjeta-nfc-bogota/">', $bogota);
        $this->assertStringNotContainsString('<link rel="alternate" hreflang="en-US"', $bogota);
        $this->assertStringContainsString('$299.900 COP', $bogota);
        // La guía enlaza sus versiones en los tres idiomas y trae artículo, preguntas y migas
        $this->assertStringContainsString('<link rel="alternate" hreflang="en-US" href="https://dauntoque.com/en-us/guides/what-is-an-nfc-business-card/">', $guia);
        $this->assertStringContainsString('<link rel="alternate" hreflang="x-default" href="https://dauntoque.com/en-us/guides/what-is-an-nfc-business-card/">', $guia);
        $this->assertStringContainsString('"@type":"Article"', $guia);
        $this->assertStringContainsString('"@type":"FAQPage"', $guia);
        $this->assertStringContainsString('"@type":"BreadcrumbList"', $guia);
        $this->assertStringContainsString('<html lang="en-US"', $guiaEn);
        $this->assertStringContainsString('"@type":"WebPage"', $realtors);
        preg_match_all('#<script type="application/ld\+json">(.+?)</script>#s', $bogota . $guia . $realtors, $bloques);
        foreach ($bloques[1] as $json) {
            $this->assertIsArray(json_decode($json, true));
        }
        // Enlaces internos desde el inicio (portada nueva y clásica) y entrada en el mapa del sitio
        $this->assertStringContainsString('href="/es-co/tarjeta-nfc-bogota/"', $inicio);
        $this->assertStringContainsString('href="/en-us/guides/what-is-an-nfc-business-card/"', $inicioEn);
        $this->assertStringNotContainsString('tarjeta-nfc-bogota', $inicioEn);
        $this->assertStringContainsString('<loc>https://dauntoque.com/es-co/tarjeta-nfc-medellin/</loc>', $mapa);
        $this->assertStringContainsString('<loc>https://dauntoque.com/en-us/guides/nfc-vs-paper-business-cards/</loc>', $mapa);
        $this->assertNotFalse(simplexml_load_string($mapa));
    }

    public function test_el_sitio_generado_trae_metadatos_completos(): void
    {
        $carpeta = sys_get_temp_dir() . '/sitio-seo-' . uniqid();
        $this->artisan('sitio:generar', ['--destino' => $carpeta, '--base' => '', '--indexar' => true])->assertSuccessful();
        $inicio = File::get($carpeta . '/es-co/index.html');
        $tarjeta = File::get($carpeta . '/es-co/tarjetas/crystal/index.html');
        $mapa = File::get($carpeta . '/sitemap.xml');
        $inicioUsa = File::get($carpeta . '/es-us/index.html');
        $hayLogo = File::exists($carpeta . '/media/logo-512.png') && File::exists($carpeta . '/media/favicon.svg');
        File::deleteDirectory($carpeta);

        $this->assertStringContainsString('<meta name="twitter:image"', $inicio);
        $this->assertStringContainsString('max-image-preview:large', $inicio);
        $this->assertStringContainsString('class="selector menu-movil"', $inicioUsa);
        $this->assertStringContainsString('"sameAs":["https://www.instagram.com/dauntoqueof/"', $inicio);
        $this->assertStringContainsString('"sameAs":["https://www.instagram.com/dauntoqueof/"', $inicioUsa);
        $this->assertStringContainsString('"merchantReturnDays":30', $tarjeta);
        $this->assertStringContainsString('"sku":"DT-NFC-CRYSTAL"', $tarjeta);
        $this->assertStringContainsString('<lastmod>' . now()->toDateString() . '</lastmod>', $mapa);
        // Título propio por país, H1 con la palabra clave, envío gratis en la oferta e icono en archivo real
        $this->assertStringContainsString('<title>Tarjeta de presentación NFC con IA en Colombia | DaUnToque</title>', $inicio);
        $this->assertStringContainsString('en EE. UU. | DaUnToque</title>', $inicioUsa);
        $this->assertStringContainsString('<h1>Tarjeta NFC Crystal</h1>', $tarjeta);
        $this->assertStringContainsString('"shippingDetails"', $tarjeta);
        $this->assertStringContainsString('<link rel="icon" href="/favicon.ico"', $inicio);
        $this->assertStringContainsString('/media/logo-512.png', $inicio);
        $this->assertTrue($hayLogo);
        // hreflang: el idioma sin país y x-default llevan a páginas que sí se indexan (no a la raíz)
        $this->assertStringContainsString('<link rel="alternate" hreflang="x-default" href="https://dauntoque.com/en-us/cards/crystal/">', $tarjeta);
        $this->assertStringContainsString('<link rel="alternate" hreflang="es" href="https://dauntoque.com/es-us/">', $inicio);
        $this->assertStringContainsString('hreflang="x-default" href="https://dauntoque.com/en-us/cards/crystal/"/>', $mapa);
        $this->assertStringNotContainsString('href="https://dauntoque.com/"', $mapa);
        // Todos los bloques de datos estructurados son JSON válido
        preg_match_all('#<script type="application/ld\+json">(.+?)</script>#s', $inicio . $tarjeta, $bloques);
        $this->assertGreaterThanOrEqual(5, count($bloques[1]));
        foreach ($bloques[1] as $json) {
            $this->assertIsArray(json_decode($json, true));
        }
    }
}
