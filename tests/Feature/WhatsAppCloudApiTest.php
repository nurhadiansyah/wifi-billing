<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Package;
use App\Models\Setting;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppCloudApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_meta_settings_with_long_token_and_send_test_message(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $longToken = 'EAAG' . str_repeat('AbCdEf123456', 28); // 340 chars

        $this->actingAs($admin)
            ->post('/admin/pengaturan', [
                'whatsapp_phone_number_id' => '987654321012345',
                'whatsapp_api_token' => $longToken,
                'whatsapp_api_version' => 'v21.0',
                'whatsapp_template_language' => 'id',
                'whatsapp_template_invoice' => 'tagihan_internet',
                'whatsapp_template_paid' => 'pembayaran_lunas',
                'whatsapp_template_broadcast' => 'info_gangguan',
                'whatsapp_webhook_verify_token' => 'secret-verify-123',
                'auto_reminder' => '1',
                'reminder_days_before' => 3,
            ])
            ->assertRedirect(route('admin.pengaturan.index'))
            ->assertSessionHas('success');

        $setting = Setting::first();
        $this->assertNotNull($setting);
        $this->assertSame($longToken, $setting->whatsapp_api_token);
        $this->assertSame('987654321012345', $setting->whatsapp_phone_number_id);
        $this->assertTrue($setting->auto_reminder);

        Http::fake([
            'https://graph.facebook.com/v21.0/987654321012345/messages' => Http::response([
                'messaging_product' => 'whatsapp',
                'messages' => [['id' => 'wamid.TEST12345']],
            ], 200),
        ]);

        $this->actingAs($admin)
            ->post('/admin/pengaturan/test-wa', [
                'test_phone' => '085256486282',
                'test_mode' => 'hello_world',
            ])
            ->assertRedirect(route('admin.pengaturan.index'))
            ->assertSessionHas('success');

        Http::assertSent(function ($request) use ($longToken) {
            return $request->url() === 'https://graph.facebook.com/v21.0/987654321012345/messages'
                && $request->hasHeader('Authorization', 'Bearer ' . $longToken)
                && $request['to'] === '6285256486282'
                && $request['type'] === 'template'
                && $request['template']['name'] === 'hello_world'
                && $request['template']['language']['code'] === 'en_US';
        });
    }

    public function test_invoice_reminder_and_nas_broadcast_use_meta_templates(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pkg = Package::create([
            'name' => 'Paket 15 Mbps',
            'speed' => '15 Mbps',
            'price' => 180000,
        ]);
        $client = User::factory()->create([
            'role' => 'client',
            'status' => 'aktif',
            'phone' => '081234567890',
            'router_nas' => 'NAS-MAKASSAR-1',
            'package_id' => $pkg->id,
        ]);
        $invoice = Invoice::create([
            'user_id' => $client->id,
            'invoice_number' => 'INV-META-001',
            'amount' => 180000,
            'due_date' => '2026-12-31',
            'status' => 'unpaid',
        ]);

        Setting::create([
            'whatsapp_api_token' => 'EAAG_TEST_TOKEN',
            'whatsapp_phone_number_id' => '111222333444',
            'whatsapp_api_version' => 'v21.0',
            'whatsapp_template_language' => 'id',
            'whatsapp_template_invoice' => 'tagihan_internet',
            'whatsapp_template_broadcast' => 'info_gangguan',
            'auto_reminder' => true,
            'reminder_days_before' => 0,
        ]);

        Http::fake([
            'https://graph.facebook.com/v21.0/111222333444/messages' => Http::response([
                'messages' => [['id' => 'wamid.OK']],
            ], 200),
        ]);

        $res = WhatsAppService::sendInvoiceReminder($invoice);
        $this->assertTrue($res['ok']);

        $this->actingAs($admin)
            ->post('/admin/broadcast/send', [
                'nas' => 'NAS-MAKASSAR-1',
                'message' => 'Pemeliharaan fiber pukul 23:00 WITA.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        Http::assertSentCount(2);
        Http::assertSent(fn ($req) => $req['template']['name'] === 'tagihan_internet' && count($req['template']['components'][0]['parameters']) === 5);
        Http::assertSent(fn ($req) => $req['template']['name'] === 'info_gangguan' && $req['template']['components'][0]['parameters'][0]['text'] === 'Pemeliharaan fiber pukul 23:00 WITA.');
    }

    public function test_whatsapp_webhook_verification_and_viewer_restriction(): void
    {
        Setting::create([
            'whatsapp_webhook_verify_token' => 'my-meta-verify-token',
        ]);

        $this->get('/whatsapp/webhook?hub_mode=subscribe&hub_verify_token=my-meta-verify-token&hub_challenge=CHALLENGE_999')
            ->assertOk()
            ->assertSee('CHALLENGE_999');

        $this->get('/whatsapp/webhook?hub_mode=subscribe&hub_verify_token=wrong&hub_challenge=CHALLENGE_999')
            ->assertForbidden();

        $viewer = User::factory()->create(['role' => 'viewer']);
        $this->actingAs($viewer)
            ->postJson('/admin/pengaturan/test-wa', [
                'test_phone' => '085256486282',
                'test_mode' => 'hello_world',
            ])
            ->assertForbidden();
    }
}
