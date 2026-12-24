<?php

namespace Tests\Feature;

use App\Mail\PerfilesActivados;
use App\Models\Pago;
use App\Models\Profile;
use App\Models\User;
use App\Services\PaquetesPerfiles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** Paquetes de 3 y 5 perfiles: precio por país, pago con Bold, límite y vencimiento. */
class PerfilesAdicionalesTest extends TestCase
{
    use RefreshDatabase;

    private User $usuario;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Mail::fake();
        config(['services.bold.api_key' => 'llave-identidad', 'services.bold.secret' => 'secreta', 'pedidos.aviso_correo' => 'avisos@demo.test']);
        $this->usuario = User::factory()->create();
        $this->crear('ana')->assertOk();
        $this->crear('ana-dos')->assertOk();
    }

    private function crear(string $nickname): TestResponse
    {
        return $this->actingAs($this->usuario)->postJson('/perfil/guardar', ['perfil_id' => 'null', 'nickname' => $nickname, 'nombre' => $nickname, 'tipo_perfil' => 'corporativo']);
    }

    private function comprar(int $total, string $link = 'LNK_P'): TestResponse
    {
        Http::fake(['integrations.api.bold.co/*' => Http::response(['payload' => ['payment_link' => $link, 'url' => "https://checkout.bold.co/$link"], 'errors' => []])]);

        return $this->actingAs($this->usuario)->post('/dashboard/perfiles/paquetes', ['total' => $total]);
    }

    private function avisoBold(string $link): TestResponse
    {
        $cuerpo = json_encode(['type' => 'SALE_APPROVED', 'subject' => 'PAY_1', 'data' => ['payment_id' => 'PAY_1', 'metadata' => ['reference' => $link]]]);

        return $this->call('POST', '/webhooks/bold', [], [], [], ['CONTENT_TYPE' => 'application/json',
            'HTTP_X_BOLD_SIGNATURE' => hash_hmac('sha256', base64_encode($cuerpo), 'secreta')], $cuerpo);
    }

    public function test_mis_perfiles_ofrece_los_paquetes_con_el_precio_del_pais(): void
    {
        Profile::query()->update(['pais' => 'US']);
        $this->get('/dashboard/perfiles')->assertOk()->assertSee('$4.99 USD')->assertSee('$7.99 USD');

        Profile::query()->update(['pais' => 'CO']);
        $this->get('/dashboard/perfiles')->assertSee('$15.900 COP')->assertSee('$24.900 COP');
    }

    public function test_el_pago_confirmado_habilita_el_tercer_perfil_una_sola_vez(): void
    {
        Profile::query()->update(['pais' => 'US']);
        $this->crear('ana-tres')->assertStatus(422);
        $this->comprar(3)->assertRedirect('https://checkout.bold.co/LNK_P');
        Http::assertSent(fn ($r) => $r['amount']['total_amount'] == 4.99 && $r['amount']['currency'] === 'USD');

        // Volver del pago sin la confirmación de Bold no da nada
        $this->get('/dashboard/perfiles?paquete=1')->assertSee('Estamos confirmando tu pago');
        $this->crear('ana-tres')->assertStatus(422);

        $this->avisoBold('LNK_P')->assertOk();
        $this->avisoBold('LNK_P')->assertOk(); // Bold puede repetir el aviso

        $this->assertSame(3, PaquetesPerfiles::limite($this->usuario->id));
        $this->assertSame(now()->addDays(365)->toDateString(), PaquetesPerfiles::vigente($this->usuario->id)['vence']->toDateString());
        $this->crear('ana-tres')->assertOk();
        $this->crear('ana-cuatro')->assertStatus(422);
        Mail::assertSent(PerfilesActivados::class, 2); // cliente y aviso interno
        Mail::assertSent(PerfilesActivados::class, fn ($m) => $m->hasTo($this->usuario->email) && str_contains($m->render(), '$4.99 USD'));
    }

    public function test_el_paquete_de_cinco_permite_cinco_y_al_vencer_no_borra_nada(): void
    {
        $this->comprar(5)->assertRedirect();
        $this->avisoBold('LNK_P');
        foreach (['ana-3', 'ana-4', 'ana-5'] as $nickname) {
            $this->crear($nickname)->assertOk();
        }
        $this->crear('ana-6')->assertStatus(422)->assertJson(['message' => 'Tu cuenta tiene 5 perfiles y ya los usaste. Edita o borra uno.']);

        $this->travel(366)->days();
        $quinto = Profile::where('nickname', 'ana-5')->first();
        $this->assertSame(5, Profile::count());
        $this->postJson("/perfil/{$quinto->id}/activar")->assertStatus(422);
        $this->postJson('/perfil/' . Profile::where('nickname', 'ana-dos')->value('id') . '/activar')->assertOk();
        $this->postJson("/perfil/{$quinto->id}/duplicar")->assertStatus(422);
    }

    public function test_solo_hay_paquetes_de_tres_y_cinco_y_un_pago_rechazado_no_da_perfiles(): void
    {
        $this->comprar(50)->assertSessionHasErrors('total');
        $this->assertSame(0, Pago::count());

        $this->comprar(3);
        $this->assertSame(2, PaquetesPerfiles::limite($this->usuario->id));
        $this->assertSame('pendiente', Pago::first()->estado);
    }

    public function test_renovar_antes_de_vencer_suma_el_ano_al_final(): void
    {
        PaquetesPerfiles::activar($this->usuario->id, 3);
        $this->travel(300)->days();
        $paquete = PaquetesPerfiles::activar($this->usuario->id, 3);
        $this->assertSame(now()->addDays(365 + 65)->toDateString(), $paquete->vence_en->toDateString());
    }

    public function test_el_administrador_activa_un_paquete_vendido_por_whatsapp(): void
    {
        $this->post("/admin/clientes/{$this->usuario->id}/perfiles", ['total' => 5]);
        $this->assertSame(2, PaquetesPerfiles::limite($this->usuario->id)); // el cliente no puede dárselo solo

        $admin = User::factory()->create();
        $admin->forceFill(['es_admin' => true])->save();
        $this->actingAs($admin)->get("/admin/clientes/{$this->usuario->id}")->assertOk()->assertSee('Activar 5');
        $this->actingAs($admin)->post("/admin/clientes/{$this->usuario->id}/perfiles", ['total' => 5])->assertRedirect();
        $this->assertSame(5, PaquetesPerfiles::limite($this->usuario->id));
    }
}
