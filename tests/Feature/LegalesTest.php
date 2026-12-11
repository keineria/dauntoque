<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/** Política de privacidad y términos por país, plazo de entrega y enlaces desde el sitio y la compra. */
class LegalesTest extends TestCase
{
    use RefreshDatabase;

    public function test_cada_version_tiene_privacidad_y_terminos_con_los_datos_del_responsable(): void
    {
        config(['legal.responsable' => 'Comercio de Prueba', 'legal.documento' => 'NIT 900.000.000-1', 'legal.correo' => 'datos@dauntoque.com']);
        $carpeta = sys_get_temp_dir() . '/sitio-legal-' . uniqid();
        $this->artisan('sitio:generar', ['--destino' => $carpeta, '--base' => '', '--indexar' => true])->assertSuccessful();
        $leer = fn (string $ruta) => File::exists("$carpeta/$ruta/index.html") ? File::get("$carpeta/$ruta/index.html") : null;
        $privCo = $leer('es-co/privacidad');
        $termCo = $leer('es-co/terminos');
        $termUsEs = $leer('es-us/terminos');
        $privEn = $leer('en-us/privacy');
        $termEn = $leer('en-us/terms');
        $inicio = $leer('es-co');
        $tarjeta = $leer('es-co/tarjetas/crystal');
        $mapa = File::get("$carpeta/sitemap.xml");
        File::deleteDirectory($carpeta);

        foreach ([$privCo, $termCo, $termUsEs, $privEn, $termEn] as $pagina) {
            $this->assertNotNull($pagina);
            $this->assertStringContainsString('Comercio de Prueba, ', $pagina);
            $this->assertStringContainsString('datos@dauntoque.com', $pagina);
            $this->assertStringNotContainsString(':responsable', $pagina);
            $this->assertStringNotContainsString(':correo', $pagina);
        }
        // Colombia: Ley 1581, SIC, retracto y renovación en pesos; USA: dólares y leyes estatales
        $this->assertStringContainsString('Ley 1581 de 2012', $privCo);
        $this->assertStringContainsString('Superintendencia de Industria y Comercio', $termCo);
        $this->assertStringContainsString('$120.000 COP', $termCo);
        $this->assertStringContainsString('3 a 7 días hábiles', $termCo);
        $this->assertStringContainsString('$55 USD', $termUsEs);
        $this->assertStringContainsString('We do not sell your data', $privEn);
        $this->assertStringContainsString('3 to 7 business days', $termEn);
        // Canónica, hreflang a la versión en inglés, enlaces del pie y mapa del sitio
        $this->assertStringContainsString('<link rel="canonical" href="https://dauntoque.com/es-co/privacidad/">', $privCo);
        $this->assertStringContainsString('hreflang="en-US" href="https://dauntoque.com/en-us/privacy/"', $privCo);
        $this->assertStringContainsString('href="/es-co/terminos/"', $inicio);
        $this->assertStringContainsString('href="/es-co/privacidad/"', $tarjeta);
        $this->assertStringContainsString('https://dauntoque.com/en-us/terms/', $mapa);
        // Plazo de entrega en la oferta de schema.org
        $this->assertStringContainsString('"deliveryTime"', $tarjeta);
    }

    public function test_los_atajos_llevan_a_las_paginas_legales_y_no_se_pueden_usar_como_perfil(): void
    {
        $this->get('/privacidad')->assertRedirect('/es-co/privacidad/');
        $this->get('/terminos')->assertRedirect('/es-co/terminos/');
        $this->get('/privacy')->assertRedirect('/en-us/privacy/');
        $this->get('/terms')->assertRedirect('/en-us/terms/');
        $this->assertContains('privacidad', config('perfiles.reservados'));
        $this->assertContains('terms', config('perfiles.reservados'));
    }

    public function test_la_compra_enlaza_los_terminos_y_el_plazo_de_entrega(): void
    {
        $this->get('/comprar')->assertOk()
            ->assertSee('href="/es-co/terminos/"', false)
            ->assertSee('3 a 7 días hábiles');
    }
}
