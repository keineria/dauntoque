<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\DosPasos;
use App\Support\Totp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** Aviso del panel que sugiere activar la verificación en dos pasos: al ingresar y, si dicen que no, al mes. */
class AvisoDosPasosTest extends TestCase
{
    use RefreshDatabase;

    private const AVISO = 'id="aviso-dos-pasos"';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function usuarioConPerfil(): User
    {
        $usuario = User::factory()->create();
        $this->actingAs($usuario)->postJson('/perfil/guardar', [
            'perfil_id' => 'null', 'nickname' => 'ana', 'nombre' => 'Ana', 'tipo_perfil' => 'corporativo',
        ])->assertOk();

        return $usuario;
    }

    /** Sale y vuelve a entrar con su clave; devuelve la pantalla de Inicio. */
    private function ingresar(User $usuario): TestResponse
    {
        auth()->logout();
        $this->flushSession();
        $this->post('/login', ['email' => $usuario->email, 'password' => 'password'])->assertRedirect();

        return $this->get('/dashboard')->assertOk();
    }

    public function test_al_ingresar_sugiere_activarla(): void
    {
        $usuario = $this->usuarioConPerfil();

        $this->ingresar($usuario)->assertSee(self::AVISO, false)->assertSee('Ahora no, recuérdame en un mes');
        $this->get('/dashboard/cuenta')->assertDontSee(self::AVISO, false);
    }

    public function test_si_la_rechaza_vuelve_a_salir_al_mes(): void
    {
        $usuario = $this->usuarioConPerfil();
        $this->ingresar($usuario);
        $this->postJson('/dashboard/cuenta/dos-pasos/recordar', ['cuando' => 'mes'])->assertOk();
        $this->get('/dashboard')->assertDontSee(self::AVISO, false);

        $this->travel(27)->days();
        $this->ingresar($usuario)->assertDontSee(self::AVISO, false);

        $this->travel(5)->days();
        $this->ingresar($usuario)->assertSee(self::AVISO, false);
    }

    public function test_si_solo_la_cierra_vuelve_en_el_proximo_ingreso(): void
    {
        $usuario = $this->usuarioConPerfil();
        $this->ingresar($usuario);
        $this->postJson('/dashboard/cuenta/dos-pasos/recordar', ['cuando' => 'sesion'])->assertOk();

        $this->get('/dashboard')->assertDontSee(self::AVISO, false);
        $this->ingresar($usuario)->assertSee(self::AVISO, false);
    }

    public function test_no_sale_con_la_verificacion_activa_y_al_apagarla_espera_un_mes(): void
    {
        $usuario = $this->usuarioConPerfil();
        DosPasos::activar($usuario, Totp::secreto());
        $this->actingAs($usuario->fresh())->get('/dashboard')->assertDontSee(self::AVISO, false);

        DosPasos::desactivar($usuario);
        $this->ingresar($usuario)->assertDontSee(self::AVISO, false);
        $this->travel(32)->days();
        $this->ingresar($usuario)->assertSee(self::AVISO, false);
    }

    public function test_primero_crea_su_perfil(): void
    {
        $this->post('/register', [
            'name' => 'Nueva', 'email' => 'nueva@demo.test', 'password' => 'clave-segura-1', 'password_confirmation' => 'clave-segura-1',
        ])->assertRedirect();
        $this->get('/dashboard')->assertOk()->assertDontSee(self::AVISO, false);

        $this->postJson('/perfil/guardar', ['perfil_id' => 'null', 'nickname' => 'nueva', 'nombre' => 'Nueva', 'tipo_perfil' => 'corporativo'])->assertOk();
        $this->get('/dashboard')->assertDontSee(self::AVISO, false);

        auth()->logout();
        $this->flushSession();
        $this->post('/login', ['email' => 'nueva@demo.test', 'password' => 'clave-segura-1']);
        $this->get('/dashboard')->assertSee(self::AVISO, false);
    }

    public function test_el_administrador_tambien_lo_ve_y_solo_acepta_respuestas_validas(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['es_admin' => true])->save();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee(self::AVISO, false);
        $this->postJson('/dashboard/cuenta/dos-pasos/recordar', ['cuando' => 'nunca'])->assertStatus(422);
        $this->assertNull($admin->fresh()->dos_pasos_recordar_en);
    }

    public function test_sin_sesion_no_se_puede_responder(): void
    {
        $this->post('/dashboard/cuenta/dos-pasos/recordar', ['cuando' => 'mes'])->assertRedirect('/login');
    }

    public function test_muchos_codigos_seguidos_avisan_en_la_misma_pantalla(): void
    {
        $usuario = $this->usuarioConPerfil();
        DosPasos::activar($usuario, Totp::secreto());
        auth()->logout();
        $this->flushSession();
        $this->post('/login', ['email' => $usuario->email, 'password' => 'password'])->assertRedirect('/dos-pasos');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/dos-pasos', ['codigo' => '000000'])->assertSessionHasErrors('codigo');
        }
        $this->post('/dos-pasos', ['codigo' => '000000'])->assertRedirect('/dos-pasos')
            ->assertSessionHasErrors(['codigo' => 'Demasiados intentos seguidos. Espera un minuto y escribe el código que muestre tu app en ese momento.']);
        $this->assertGuest();
    }
}
