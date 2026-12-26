<?php

namespace Tests\Feature;

use App\Mail\AdicionalActivado;
use App\Mail\RenovacionConfirmada;
use App\Models\Ajuste;
use App\Models\AppAdicional;
use App\Models\Pago;
use App\Models\Profile;
use App\Models\Tarjeta;
use App\Models\User;
use App\Services\Agenda\Agenda;
use App\Services\PaquetesPerfiles;
use App\Services\PayPal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** Estados Unidos paga con PayPal y Colombia con Bold; lo comprado se activa solo al confirmarse el pago. */
class PagoPayPalTest extends TestCase
{
    use RefreshDatabase;

    private User $usuario;

    /** Estado que "tiene" la orden en PayPal */
    private string $orden = 'PAYER_ACTION_REQUIRED';

    private ?string $cobro = null;

    private string $valor = '4.99';

    private string $firma = 'SUCCESS';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Mail::fake();
        config(['pedidos.aviso_correo' => 'avisos@demo.test', 'services.bold.api_key' => 'llave-identidad', 'services.bold.secret' => 'secreta',
            'services.paypal' => ['client_id' => 'cliente', 'secret' => 'secreto', 'webhook_id' => 'WH-1', 'modo' => 'live', 'timeout' => 5]]);
        $this->usuario = User::factory()->create();
        Profile::create(['user_id' => $this->usuario->id, 'nickname' => 'ana', 'nombre' => 'Ana', 'pais' => 'US']);
        $this->actingAs($this->usuario);

        Http::fake(function ($r) {
            $ruta = parse_url($r->url(), PHP_URL_PATH);

            return match (true) {
                str_contains($r->url(), 'bold.co') => Http::response(['payload' => ['payment_link' => 'LNK_1', 'url' => 'https://checkout.bold.co/LNK_1']]),
                $ruta === '/v1/oauth2/token' => Http::response(['access_token' => 'tk'], $r->hasHeader('Authorization', 'Basic ' . base64_encode('malo:malo')) ? 401 : 200),
                $ruta === '/v1/notifications/verify-webhook-signature' => Http::response(['verification_status' => $this->firma]),
                $ruta === '/v1/notifications/webhooks' => $r->method() === 'GET' ? Http::response(['webhooks' => []]) : Http::response(['id' => 'WH-NUEVO'], 201),
                $ruta === '/v2/checkout/orders' => Http::response(['id' => 'ORDEN1', 'status' => 'PAYER_ACTION_REQUIRED', 'links' => [['rel' => 'self', 'href' => 'https://api'], ['rel' => 'payer-action', 'href' => 'https://www.paypal.com/checkoutnow?token=ORDEN1']]]),
                $ruta === '/v2/checkout/orders/ORDEN1/capture' => $this->cobrar(),
                default => Http::response($this->estado()),
            };
        });
    }

    private function cobrar()
    {
        $this->orden = 'COMPLETED';
        $this->cobro ??= 'COMPLETED';

        return Http::response($this->estado(), 201);
    }

    private function estado(): array
    {
        return ['id' => 'ORDEN1', 'status' => $this->orden, 'purchase_units' => [['payments' => ['captures' => $this->cobro
            ? [['id' => 'COBRO1', 'status' => $this->cobro, 'amount' => ['currency_code' => 'USD', 'value' => $this->valor]]] : []]]]];
    }

    private function aviso(string $tipo, array $recurso): TestResponse
    {
        return $this->call('POST', '/webhooks/paypal', [], [], [], [
            'CONTENT_TYPE' => 'application/json', 'HTTP_PAYPAL_AUTH_ALGO' => 'SHA256withRSA', 'HTTP_PAYPAL_CERT_URL' => 'https://api.paypal.com/cert',
            'HTTP_PAYPAL_TRANSMISSION_ID' => 'a-1', 'HTTP_PAYPAL_TRANSMISSION_SIG' => 'firma==', 'HTTP_PAYPAL_TRANSMISSION_TIME' => '2026-12-26T20:00:00Z',
        ], json_encode(['event_type' => $tipo, 'resource' => $recurso]));
    }

    private function comprarPaquete(): TestResponse
    {
        return $this->post('/dashboard/perfiles/paquetes', ['total' => 3]);
    }

    public function test_en_estados_unidos_el_paquete_se_paga_con_paypal_y_se_activa_al_volver(): void
    {
        $this->get('/dashboard/perfiles')->assertSee('Pagar con PayPal');
        $this->comprarPaquete()->assertRedirect('https://www.paypal.com/checkoutnow?token=ORDEN1');
        Http::assertSent(fn ($r) => str_ends_with($r->url(), '/v2/checkout/orders') && str_starts_with($r->url(), 'https://api-m.paypal.com')
            && $r['purchase_units'][0]['amount'] === ['currency_code' => 'USD', 'value' => '4.99'] && $r['intent'] === 'CAPTURE');
        $this->assertSame('pendiente', Pago::first()->estado);

        $this->orden = 'APPROVED';
        $this->get('/pagos/paypal/volver?token=ORDEN1&PayerID=X')->assertRedirect('/dashboard/perfiles')->assertSessionHas('status');
        $this->get('/pagos/paypal/volver?token=ORDEN1'); // recargar no suma otro año
        $this->aviso('PAYMENT.CAPTURE.COMPLETED', ['id' => 'COBRO1', 'custom_id' => 'pago-' . Pago::first()->id])->assertOk();

        $this->assertDatabaseHas('pagos', ['link_id' => 'ORDEN1', 'proveedor' => 'paypal', 'estado' => 'pagado', 'pago_proveedor_id' => 'COBRO1']);
        $this->assertSame(3, PaquetesPerfiles::limite($this->usuario->id));
        $this->assertSame(now()->addDays(365)->toDateString(), PaquetesPerfiles::vigente($this->usuario->id)['vence']->toDateString());
        Mail::assertSent(AdicionalActivado::class, 2);
        Mail::assertSent(AdicionalActivado::class, fn ($m) => $m->hasTo($this->usuario->email) && str_contains($m->render(), '$4.99 USD') && str_contains($m->render(), 'PayPal'));
    }

    public function test_en_colombia_se_paga_con_bold(): void
    {
        Profile::query()->update(['pais' => 'CO']);
        $this->get('/dashboard/perfiles')->assertSee('Pagar con Bold');
        $this->comprarPaquete()->assertRedirect('https://checkout.bold.co/LNK_1');
        Http::assertNotSent(fn ($r) => str_contains($r->url(), 'paypal.com'));
    }

    public function test_si_el_cliente_no_vuelve_el_aviso_de_paypal_cobra_y_activa(): void
    {
        $this->comprarPaquete();
        $this->orden = 'APPROVED';
        $this->aviso('CHECKOUT.ORDER.APPROVED', ['id' => 'ORDEN1'])->assertOk();
        $this->assertSame(3, PaquetesPerfiles::limite($this->usuario->id));
        $this->assertDatabaseHas('avisos_pago', ['proveedor' => 'paypal', 'resultado' => 'perfiles-3 · pagado']);
    }

    public function test_sin_pago_completo_no_se_activa_nada(): void
    {
        $this->comprarPaquete();
        // Volver sin aprobar, o inventar la dirección de regreso
        $this->get('/pagos/paypal/volver?token=ORDEN1')->assertRedirect('/dashboard/perfiles?paquete=1');
        $this->get('/pagos/paypal/volver?token=OTRA')->assertRedirect('/dashboard')->assertSessionHas('error');
        $this->get('/pagos/paypal/cancelar?token=ORDEN1')->assertRedirect('/dashboard/perfiles');

        // Cobro en revisión: queda pendiente
        $this->orden = 'APPROVED';
        $this->cobro = 'PENDING';
        $this->get('/pagos/paypal/volver?token=ORDEN1')->assertRedirect('/dashboard/perfiles?paquete=1');
        $this->assertSame('pendiente', Pago::first()->estado);

        // Un valor distinto al del pago tampoco vale
        $this->cobro = 'COMPLETED';
        $this->valor = '0.01';
        $this->get('/pagos/paypal/volver?token=ORDEN1');
        $this->assertSame(2, PaquetesPerfiles::limite($this->usuario->id));

        $this->cobro = 'DECLINED';
        $this->get('/pagos/paypal/volver?token=ORDEN1')->assertSessionHas('error');
        $this->assertSame('rechazado', Pago::first()->estado);
        Mail::assertNothingSent();
    }

    public function test_un_aviso_con_firma_falsa_se_rechaza(): void
    {
        $this->comprarPaquete();
        $this->orden = 'APPROVED';
        $this->firma = 'FAILURE';
        $this->aviso('CHECKOUT.ORDER.APPROVED', ['id' => 'ORDEN1'])->assertStatus(401);
        $this->postJson('/webhooks/paypal', ['event_type' => 'CHECKOUT.ORDER.APPROVED', 'resource' => ['id' => 'ORDEN1']])->assertStatus(401);
        $this->assertSame('pendiente', Pago::first()->estado);
    }

    public function test_la_agenda_se_renueva_y_el_ano_se_suma_al_final(): void
    {
        $app = Agenda::activar($this->usuario->id);
        $this->get('/dashboard/apps')->assertDontSee('Renovar ·');
        $this->post('/dashboard/apps/agenda/renovar')->assertNotFound(); // aún le queda casi todo el año

        $app->update(['vence_en' => now()->addDays(10)]);
        $this->get('/dashboard/agenda')->assertSee('Renovar · $39 USD')->assertSee('Pago seguro con PayPal');
        $this->get('/dashboard/apps')->assertSee('Renovar · $39 USD');
        $this->post('/dashboard/apps/agenda/renovar')->assertRedirectContains('paypal.com');
        $this->get('/dashboard/agenda?pago=1')->assertSee('Estamos confirmando tu pago');

        $this->orden = 'APPROVED';
        $this->valor = '39.00';
        $this->get('/pagos/paypal/volver?token=ORDEN1')->assertRedirect('/dashboard/agenda');
        $this->assertSame(now()->addDays(375)->toDateString(), $app->fresh()->vence_en->toDateString());
        Mail::assertSent(AdicionalActivado::class, fn ($m) => $m->hasTo($this->usuario->email) && str_contains($m->render(), 'Agenda de citas sigue activa'));
    }

    public function test_la_musica_vencida_se_renueva_desde_hoy_con_bold_en_colombia(): void
    {
        Profile::query()->update(['pais' => 'CO']);
        AppAdicional::create(['user_id' => $this->usuario->id, 'app' => 'musica', 'activada_en' => now()->subDays(400), 'vence_en' => now()->subDays(35)]);
        $this->get('/dashboard/musica')->assertOk()->assertSee('Renovar · $12.000 COP')->assertSee('Pago seguro con Bold');
        $this->post('/dashboard/apps/musica/renovar')->assertRedirect('https://checkout.bold.co/LNK_1');

        $cuerpo = json_encode(['type' => 'SALE_APPROVED', 'data' => ['payment_id' => 'P1', 'metadata' => ['reference' => 'LNK_1']]]);
        $this->call('POST', '/webhooks/bold', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_X_BOLD_SIGNATURE' => hash_hmac('sha256', base64_encode($cuerpo), 'secreta')], $cuerpo)->assertOk();
        $this->assertSame(now()->addDays(365)->toDateString(), AppAdicional::de($this->usuario->id, 'musica')->vence_en->toDateString());
    }

    public function test_la_renovacion_de_la_tarjeta_tambien_va_por_paypal(): void
    {
        $tarjeta = Tarjeta::create(['user_id' => $this->usuario->id, 'nfc_uid' => 'chip-1', 'activada_en' => now()->subDays(360), 'vence_en' => now()->addDays(5)]);
        $this->post("/renovar/{$tarjeta->id}")->assertRedirectContains('paypal.com');
        $this->orden = 'APPROVED';
        $this->valor = '55.00';
        $this->get('/pagos/paypal/volver?token=ORDEN1')->assertRedirect('/dashboard');
        $this->assertSame(now()->addDays(370)->toDateString(), $tarjeta->fresh()->vence_en->toDateString());
        Mail::assertSent(RenovacionConfirmada::class, 2);
    }

    public function test_en_modo_de_pruebas_solo_el_administrador_puede_pagar(): void
    {
        config(['services.paypal.modo' => 'sandbox']);
        $this->get('/dashboard/perfiles')->assertDontSee('Pagar con PayPal');
        $this->comprarPaquete()->assertRedirect('/dashboard/perfiles');
        $this->assertSame(0, Pago::count());

        $this->usuario->forceFill(['es_admin' => true])->save();
        $this->comprarPaquete()->assertRedirectContains('paypal.com');
        Http::assertSent(fn ($r) => str_starts_with($r->url(), 'https://api-m.sandbox.paypal.com'));
    }

    public function test_con_bold_en_pruebas_colombia_ve_whatsapp_y_no_un_pago_que_no_se_activaria(): void
    {
        Profile::query()->update(['pais' => 'CO']);
        config(['services.bold.secret' => '']);
        $this->get('/dashboard/perfiles')->assertDontSee('Pagar con Bold');
        $this->comprarPaquete()->assertRedirect('/dashboard/perfiles');
        $this->assertSame(0, Pago::count());
    }

    public function test_si_paypal_no_abre_el_pago_se_avisa_y_no_queda_registro(): void
    {
        config(['services.paypal.client_id' => 'malo', 'services.paypal.secret' => 'malo']);
        $this->comprarPaquete()->assertRedirect('/dashboard/perfiles')->assertSessionHas('error');
        $this->assertSame(0, Pago::count());
    }

    public function test_el_administrador_conecta_paypal_y_el_secreto_queda_cifrado(): void
    {
        config(['services.paypal.client_id' => null, 'services.paypal.secret' => null, 'services.paypal.webhook_id' => null]);
        $datos = ['paypal_modo' => 'live', 'paypal_cliente' => ' cliente-1 ', 'paypal_secreto' => 'secreto-1'];
        $this->post('/admin/pagos/paypal', $datos);
        $this->assertFalse(PayPal::configurado()); // un cliente no puede

        $this->usuario->forceFill(['es_admin' => true])->save();
        $this->post('/admin/pagos/paypal', ['paypal_cliente' => 'malo', 'paypal_secreto' => 'malo'] + $datos)->assertSessionHas('error');
        $this->assertFalse(PayPal::configurado());

        $this->post('/admin/pagos/paypal', $datos)->assertSessionHas('status');
        $this->assertTrue(PayPal::configurado());
        $this->assertSame('WH-NUEVO', PayPal::webhookId());
        $this->assertSame('secreto-1', Crypt::decryptString(Ajuste::valor('paypal_secreto')));
        $this->get('/admin/pagos')->assertOk()->assertSee('Conectado')->assertDontSee('secreto-1');
    }
}
