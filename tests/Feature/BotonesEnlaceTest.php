<?php

namespace Tests\Feature;

use App\Models\BotonClic;
use App\Models\BotonEnlace;
use App\Models\Profile;
use App\Models\User;
use App\Services\Botones\Botones;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BotonesEnlaceTest extends TestCase
{
    use RefreshDatabase;

    private const NAVEGADOR = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148';

    private User $dueno;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->dueno = User::factory()->create();
        Profile::create(['user_id' => $this->dueno->id, 'nickname' => 'keiner', 'nombre' => 'Keiner', 'pais' => 'CO']);
    }

    private function boton(): BotonEnlace
    {
        Botones::activar($this->dueno->id);

        return Botones::crear($this->dueno->id, ['nombre' => 'Mi catálogo', 'url' => 'https://ejemplo.com/catalogo', 'mostrar' => true]);
    }

    public function test_se_activa_gratis_desde_ver_apps_y_sale_en_apps_activas(): void
    {
        $this->actingAs($this->dueno)->get('/dashboard/apps')->assertSee('Botón enlace personalizado')->assertSee('/dashboard/botones/activar');
        $this->post('/dashboard/botones/activar')->assertRedirect('/dashboard/botones');

        $this->assertTrue(Botones::vigente($this->dueno->id));
        $this->get('/dashboard/botones')->assertOk()->assertSee('Nuevo botón')->assertSee('href="/dashboard/botones"', false);
    }

    public function test_sin_activar_no_se_puede_crear(): void
    {
        $this->actingAs($this->dueno)->post('/dashboard/botones', ['nombre' => 'X', 'url' => 'https://a.com'])->assertForbidden();
    }

    public function test_crea_el_boton_con_codigo_unico_y_completa_https(): void
    {
        Botones::activar($this->dueno->id);
        $this->actingAs($this->dueno)->post('/dashboard/botones', ['nombre' => 'WhatsApp', 'url' => 'wa.me/573001234567', 'mostrar' => '1'])
            ->assertRedirect('/dashboard/botones')->assertSessionHasNoErrors();

        $boton = BotonEnlace::firstOrFail();
        $this->assertSame('https://wa.me/573001234567', $boton->url);
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{7}$/', $boton->codigo);
        $this->get('/dashboard/botones')->assertSee('/b/' . $boton->codigo);
    }

    public function test_rechaza_enlaces_que_no_son_web(): void
    {
        Botones::activar($this->dueno->id);
        $this->actingAs($this->dueno)->post('/dashboard/botones', ['nombre' => 'Malo', 'url' => 'javascript:alert(1)'])->assertSessionHasErrors('url');
        $this->assertSame(0, BotonEnlace::count());
    }

    public function test_no_guarda_codigo_ni_enlaces_peligrosos(): void
    {
        Botones::activar($this->dueno->id);
        $this->actingAs($this->dueno);
        foreach (['<script>alert(1)</script>', '<img src=x onerror=alert(1)>', '{{ config("app.key") }}', 'a`b`', 'x\\y'] as $nombre) {
            $this->post('/dashboard/botones', ['nombre' => $nombre, 'url' => 'https://ejemplo.com'])->assertSessionHasErrors('nombre');
        }
        foreach (['javascript:alert(1)', 'JaVaScRiPt:alert(1)', 'data:text/html,<b>x</b>', 'vbscript:x', 'file:///etc/passwd', 'ftp://ejemplo.com',
            'https://ejemplo.com/"onmouseover="alert(1)', 'https://ejemplo.com/<script>', 'https://user:clave@ejemplo.com', 'https://localhost/x',
            'https://127.0.0.1/admin', 'https://ejemplo.com/ a', url('/b/abc1234')] as $url) {
            $this->post('/dashboard/botones', ['nombre' => 'Bien', 'url' => $url])->assertSessionHasErrors('url');
        }
        $this->assertSame(0, BotonEnlace::count());

        $this->post('/dashboard/botones', ['nombre' => 'Café & pan 👋 (2x1)', 'url' => 'https://ejemplo.com/a?b=1&c=2'])->assertSessionHasNoErrors();
        $this->assertSame('Café & pan 👋 (2x1)', BotonEnlace::firstOrFail()->nombre);
    }

    public function test_al_editar_tambien_se_bloquea_el_codigo(): void
    {
        $boton = $this->boton();
        $this->actingAs($this->dueno)->post('/dashboard/botones/' . $boton->id, ['nombre' => 'Ok', 'url' => 'javascript:alert(1)'])
            ->assertSessionHasErrors('url', null, 'boton' . $boton->id);
        $this->assertSame('https://ejemplo.com/catalogo', $boton->fresh()->url);
    }

    public function test_no_redirige_a_un_enlace_inseguro_aunque_este_en_la_base(): void
    {
        $boton = $this->boton();
        $boton->forceFill(['url' => 'javascript:alert(1)'])->save();
        $this->withHeader('User-Agent', self::NAVEGADOR)->get('/b/' . $boton->codigo)->assertNotFound();
        $this->assertSame(0, $boton->fresh()->clics);
    }

    public function test_el_perfil_muestra_los_botones_visibles_con_su_enlace_corto(): void
    {
        $boton = $this->boton();
        $datos = $this->get('/keiner')->assertOk()->viewData('datos')['botones'];
        $this->assertSame([['nombre' => 'Mi catálogo', 'url' => url('/b/' . $boton->codigo) . '?d=p']], $datos);

        $boton->update(['mostrar' => false]);
        $this->assertNull($this->get('/keiner')->viewData('datos')['botones']);
    }

    public function test_el_enlace_corto_redirige_y_cuenta_por_origen(): void
    {
        $boton = $this->boton();

        $this->withHeader('User-Agent', self::NAVEGADOR)->get('/b/' . $boton->codigo . '?d=p')
            ->assertRedirect('https://ejemplo.com/catalogo')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        // Mismo visitante enseguida: no se cuenta dos veces
        $this->withHeader('User-Agent', self::NAVEGADOR)->get('/b/' . $boton->codigo . '?d=p')->assertRedirect();
        // Otro visitante desde el enlace compartido
        $this->withHeader('User-Agent', self::NAVEGADOR)->withServerVariables(['REMOTE_ADDR' => '10.0.0.9'])->get('/b/' . $boton->codigo)->assertRedirect();
        // Vista previa de WhatsApp: no cuenta
        $this->withHeader('User-Agent', 'WhatsApp/2.23.20.0 A')->withServerVariables(['REMOTE_ADDR' => '10.0.0.10'])->get('/b/' . $boton->codigo)->assertRedirect();

        $this->assertSame(2, $boton->fresh()->clics);
        $dia = BotonClic::where('boton_id', $boton->id)->firstOrFail();
        $this->assertSame(1, $dia->perfil);
        $this->assertSame(1, $dia->directo);

        $this->actingAs($this->dueno)->get('/dashboard/botones')->assertOk()->assertSee('desde el enlace compartido');
    }

    public function test_codigo_inexistente_da_404(): void
    {
        $this->get('/b/noexiste')->assertNotFound();
    }

    public function test_no_se_puede_editar_ni_borrar_el_boton_de_otro(): void
    {
        $boton = $this->boton();
        $otro = User::factory()->create();
        Botones::activar($otro->id);

        $this->actingAs($otro)->post('/dashboard/botones/' . $boton->id, ['nombre' => 'Hack', 'url' => 'https://malo.com'])->assertNotFound();
        $this->actingAs($otro)->delete('/dashboard/botones/' . $boton->id)->assertNotFound();
        $this->assertSame('Mi catálogo', $boton->fresh()->nombre);
    }

    public function test_tope_de_botones(): void
    {
        Botones::activar($this->dueno->id);
        foreach (range(1, config('botones.maximo')) as $i) {
            Botones::crear($this->dueno->id, ['nombre' => "B$i", 'url' => 'https://a.com', 'mostrar' => true]);
        }
        $this->actingAs($this->dueno)->post('/dashboard/botones', ['nombre' => 'Otro', 'url' => 'https://a.com'])->assertSessionHasErrors('nombre');
        $this->assertSame(config('botones.maximo'), BotonEnlace::count());
    }
}
