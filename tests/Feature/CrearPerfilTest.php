<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use App\Support\Galeria;
use App\Support\Nicknames;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** Recorrido de creación y edición del perfil: usuario sugerido, segundo perfil, primeros pasos y Datos del perfil. */
class CrearPerfilTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function crear(User $usuario, string $nickname, string $nombre, array $extra = []): TestResponse
    {
        return $this->actingAs($usuario)->postJson('/perfil/guardar', $extra + [
            'perfil_id' => 'null', 'nickname' => $nickname, 'nombre' => $nombre, 'tipo_perfil' => 'corporativo',
        ]);
    }

    public function test_sugiere_un_usuario_libre_a_partir_del_nombre(): void
    {
        $this->assertSame(['mariapena', 'maria.pena', 'maria-pena'], Nicknames::sugerir('María Peña'));

        $this->crear(User::factory()->create(), 'mariapena', 'María')->assertOk();
        $this->assertSame('maria.pena', Nicknames::sugerir('María Peña', 1)[0]);
        $this->assertNotContains('admin', Nicknames::sugerir('admin'));
        $this->assertSame([], Nicknames::sugerir('李'));
    }

    public function test_un_usuario_ocupado_responde_con_opciones_libres(): void
    {
        $usuario = User::factory()->create();
        $this->crear($usuario, 'ana', 'Ana')->assertOk();

        $respuesta = $this->getJson('/perfil/validar-nickname?nickname=ana')->assertOk()->assertJson(['disponible' => false]);
        $this->assertCount(3, $respuesta->json('sugerencias'));
        foreach ($respuesta->json('sugerencias') as $libre) {
            $this->assertNull(Nicknames::error($libre));
        }
        $this->getJson('/perfil/validar-nickname?nickname=otra-ana')->assertJson(['disponible' => true, 'sugerencias' => []]);
    }

    public function test_el_editor_propone_usuario_y_el_segundo_perfil_comparte_enlace(): void
    {
        $usuario = User::factory()->create(['name' => 'Ana Rojas']);
        $this->actingAs($usuario)->get('/editor')->assertOk()->assertViewHas('sugerido', 'anarojas')->assertViewHas('maestro', null);

        $id = $this->crear($usuario, 'anarojas', 'Ana Rojas')->assertOk()->json('id');
        $this->assertSame(Profile::first()->id, $id);
        $this->get('/editor')->assertOk()->assertViewHas('maestro', fn (Profile $maestro) => $maestro->id === $id);
    }

    public function test_inicio_guia_a_quien_no_tiene_perfil_y_muestra_lo_que_falta(): void
    {
        $usuario = User::factory()->create();
        $this->actingAs($usuario)->get('/dashboard')->assertOk()->assertSee('Crea tu perfil digital');

        $id = $this->crear($usuario, 'ana', 'Ana', ['telefono' => '+57 300 111 2233'])->json('id');
        $this->get('/dashboard')->assertOk()
            ->assertSee('Deja tu perfil listo')->assertSee('WhatsApp agregado')->assertSee('Sube tu foto')
            ->assertSee("/editor?id={$id}&amp;step=2", false);
    }

    public function test_datos_del_perfil_abre_cualquiera_de_mis_perfiles_pero_no_los_ajenos(): void
    {
        $usuario = User::factory()->create();
        $this->crear($usuario, 'ana', 'Ana Trabajo')->assertOk();
        $segundo = $this->crear($usuario, 'ana-moto', 'Ana Motera')->assertOk()->json('id');
        $ajeno = $this->crear(User::factory()->create(), 'pedro', 'Pedro Ajeno')->assertOk()->json('id');

        $this->actingAs($usuario);
        $this->get("/dashboard/configuracion?perfil={$segundo}")->assertOk()->assertViewHas('perfil', fn (Profile $p) => $p->id === $segundo);
        $this->get("/dashboard/configuracion?perfil={$ajeno}")->assertOk()->assertDontSee('Pedro Ajeno')
            ->assertViewHas('perfil', fn (Profile $p) => $p->user_id === $usuario->id);
    }

    public function test_la_galeria_guarda_maximo_seis_fotos_y_respeta_las_que_ya_habia(): void
    {
        $foto = fn (int $n): array => ['url' => "/storage/galeria/{$n}.jpg", 'titulo' => ''];
        $siete = array_map($foto, range(1, 7));

        // Un perfil antiguo con más fotos que el límite no pierde ninguna al guardar
        $this->assertCount(7, Galeria::guardar($siete, $siete));

        $gif = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
        $seis = array_slice($siete, 0, 6);
        $this->assertCount(Galeria::MAX_FOTOS, Galeria::guardar([...$seis, ['url' => $gif, 'titulo' => '']], $seis));
    }

    public function test_la_ia_escribe_con_las_ideas_y_avisa_si_no_responde(): void
    {
        config(['services.gemini.key' => 'llave']);
        $this->actingAs(User::factory()->create());
        Http::fake(['generativelanguage.googleapis.com/*' => Http::sequence()
            ->push(['candidates' => [['content' => ['parts' => [['text' => 'Llevo el salón hasta tu casa.']]]]]])
            ->push([], 500)]);

        $this->postJson('/api/ia/generar-bio', ['profesion' => 'Manicurista', 'ideas' => 'uñas a domicilio en Cali', 'tipo' => 'empresa'])
            ->assertOk()->assertJson(['bio' => 'Llevo el salón hasta tu casa.']);
        Http::assertSent(fn ($r) => str_contains($r['contents'][0]['parts'][0]['text'], 'uñas a domicilio en Cali')
            && str_contains($r['contents'][0]['parts'][0]['text'], 'primera persona del plural'));

        // Si la IA falla no se inventa un texto genérico
        $this->postJson('/api/ia/generar-bio', ['ideas' => 'uñas'])->assertStatus(503)->assertJson(['status' => 'error'])->assertJsonMissing(['bio']);
        $this->postJson('/api/ia/generar-bio', [])->assertStatus(422);
    }
}
