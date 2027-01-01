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

class FonnteWhatsAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_fonnte_token_and_send_test_message(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $token = 'fonnte_dev_token_abc123456';

        $this->actingAs($admin)
            ->post('/admin/pengaturan', [
                'whatsapp_api_token' => $token,
                'auto_reminder' => '1',
                'reminder_days_before' => 2,
            ])
            ->assertRedirect(route('admin.pengaturan.index'))
            ->assertSessionHas('success');

        $setting = Setting::first();
        $this->assertNotNull($setting);
        $this->assertSame($token, $setting->whatsapp_api_token);
        $this->assertTrue($setting->auto_reminder);
        $this->assertSame(2, $setting->reminder_days_before);

        Http::fake([
            'https://api.fonnte.com/send' => Http::response([
                'status' => true,
                'detail' => 'success! message in queue',
                'id' => ['998877'],
            ], 200),
        ]);

        $this->actingAs($admin)
            ->post('/admin/pengaturan/test-wa', [
                'test_phone' => '085256486282',
                'test_message' => 'Halo tes Fonnte',
            ])
            ->assertRedirect(route('admin.pengaturan.index'))
            ->assertSessionHas('success');

        Http::assertSent(function ($request) use ($token) {
            return $request->url() === 'https://api.fonnte.com/send'
                && $request->hasHeader('Authorization', $token)
                && $request['target'] === '6285256486282'
                && $request['message'] === 'Halo tes Fonnte'
                && $request['countryCode'] === '62';
        });
    }

    public function test_fonnte_http_200_with_status_false_is_treated_as_error(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Setting::create(['whatsapp_api_token' => 'bad_token']);

        Http::fake([
            'https://api.fonnte.com/send' => Http::response([
                'status' => false,
                'reason' => 'device disconnected',
            ], 200),
        ]);

        $this->actingAs($admin)
            ->post('/admin/pengaturan/test-wa', [
                'test_phone' => '085256486282',
            ])
            ->assertRedirect(route('admin.pengaturan.index'))
            ->assertSessionHas('error', 'Fonnte Error: device disconnected');
    }

    public function test_invoice_reminder_payment_receipt_and_batched_nas_broadcast_use_fonnte(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pkg = Package::create([
            'name' => 'Paket-Promo-15Mbps',
            'speed' => '15 Mbps',
            'price' => 150000,
        ]);

        $client1 = User::factory()->create([
            'role' => 'client',
            'status' => 'aktif',
            'phone' => '081234567890',
            'router_nas' => 'CCRALEXANDER',
            'package_id' => $pkg->id,
        ]);
        User::factory()->create([
            'role' => 'client',
            'status' => 'aktif',
            'phone' => '83155971098',
            'router_nas' => 'CCRALEXANDER',
            'package_id' => $pkg->id,
        ]);
        User::factory()->create([
            'role' => 'client',
            'status' => 'diisolir',
            'phone' => '628999999999',
            'router_nas' => 'CCRALEXANDER',
            'package_id' => $pkg->id,
        ]);

        $invoice = Invoice::create([
            'user_id' => $client1->id,
            'invoice_number' => 'INV-FONNTE-001',
            'amount' => 150000,
            'due_date' => '2027-01-09',
            'status' => 'unpaid',
        ]);

        Setting::create([
            'whatsapp_api_token' => 'fonnte_live_token',
            'auto_reminder' => true,
            'reminder_days_before' => 2,
        ]);

        Http::fake([
            'https://api.fonnte.com/send' => Http::response([
                'status' => true,
                'detail' => 'success! message in queue',
                'id' => ['1001'],
            ], 200),
        ]);

        $reminder = WhatsAppService::sendInvoiceReminder($invoice);
        $this->assertTrue($reminder['ok']);

        $receipt = WhatsAppService::sendPaymentSuccessMessage($invoice);
        $this->assertTrue($receipt['ok']);

        $this->actingAs($admin)
            ->post('/admin/broadcast/send', [
                'nas' => 'CCRALEXANDER',
                'message' => 'Perbaikan jalur fiber pukul 23:00 WITA.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        Http::assertSentCount(3);
        Http::assertSent(fn ($req) => $req['target'] === '6281234567890' && str_contains($req['message'], 'INV-FONNTE-001'));
        Http::assertSent(fn ($req) => $req['target'] === '6281234567890' && str_contains($req['message'], 'Status: LUNAS'));
        Http::assertSent(fn ($req) => $req['target'] === '6281234567890,6283155971098' && $req['delay'] === '5-10');
    }

    public function test_viewer_cannot_trigger_test_wa_or_save_fonnte_settings(): void
    {
        $viewer = User::factory()->create(['role' => 'viewer']);

        $this->actingAs($viewer)
            ->postJson('/admin/pengaturan/test-wa', [
                'test_phone' => '085256486282',
            ])
            ->assertForbidden();

        $this->actingAs($viewer)
            ->postJson('/admin/pengaturan', [
                'whatsapp_api_token' => 'stolen',
            ])
            ->assertForbidden();
    }
}
