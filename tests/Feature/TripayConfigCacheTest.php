<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TripayConfigCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_checkout_loads_tripay_channels_from_config_services(): void
    {
        config()->set('services.tripay', [
            'api_key' => 'tripay-live-key',
            'private_key' => 'tripay-private-key',
            'merchant_code' => 'T12345',
            'mode' => 'production',
        ]);

        $client = User::factory()->create(['role' => 'client', 'name' => 'Adi']);
        $invoice = Invoice::create([
            'user_id' => $client->id,
            'invoice_number' => 'INV-TRIPAY-001',
            'amount' => 150000,
            'due_date' => '2027-01-03',
            'status' => 'unpaid',
        ]);

        Http::fake([
            'https://tripay.co.id/api/merchant/payment-channel' => Http::response([
                'success' => true,
                'message' => 'Success',
                'data' => [
                    ['code' => 'QRIS', 'name' => 'QRIS', 'active' => true],
                    ['code' => 'BRIVA', 'name' => 'BRI Virtual Account', 'active' => true],
                ],
            ], 200),
        ]);

        $response = $this->get('/pay/' . $invoice->invoice_number);

        $response->assertOk();
        $response->assertSee('BRI Virtual Account');
        $response->assertDontSee('Sistem pembayaran sementara tidak tersedia.');

        Http::assertSent(fn ($req) => $req->url() === 'https://tripay.co.id/api/merchant/payment-channel'
            && $req->hasHeader('Authorization', 'Bearer tripay-live-key'));
    }

    public function test_tripay_callback_verifies_signature_from_config_services(): void
    {
        config()->set('services.tripay.private_key', 'secret-tripay-key');

        $client = User::factory()->create([
            'role' => 'client',
            'phone' => null,
            'tanggal_tagihan' => '2027-01-09',
        ]);
        $invoice = Invoice::create([
            'user_id' => $client->id,
            'invoice_number' => 'INV-CB-001',
            'amount' => 150000,
            'due_date' => '2027-01-09',
            'status' => 'unpaid',
            'tripay_reference' => 'DEV-T123',
        ]);

        $payload = json_encode([
            'merchant_ref' => 'INV-CB-001',
            'reference' => 'DEV-T123',
            'status' => 'PAID',
            'payment_method' => 'QRIS',
        ]);
        $signature = hash_hmac('sha256', $payload, 'secret-tripay-key');

        $this->call(
            'POST',
            '/tripay/callback',
            [],
            [],
            [],
            [
                'HTTP_X-CALLBACK-SIGNATURE' => $signature,
                'HTTP_X-CALLBACK-EVENT' => 'payment_status',
                'CONTENT_TYPE' => 'application/json',
            ],
            $payload
        )->assertOk()->assertJson(['success' => true]);

        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertSame('2027-02-09', $client->fresh()->tanggal_tagihan);
    }

    public function test_mark_as_paid_advances_billing_cycle_without_double_advancing(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Case 1: Manual invoice where tanggal_tagihan is still in January
        $client1 = User::factory()->create([
            'role' => 'client',
            'phone' => null,
            'tanggal_tagihan' => '2027-01-07',
        ]);
        $inv1 = Invoice::create([
            'user_id' => $client1->id,
            'invoice_number' => 'INV-MAN-001',
            'amount' => 150000,
            'due_date' => '2027-01-07',
            'status' => 'unpaid',
        ]);

        $this->actingAs($admin)
            ->put('/admin/tagihan/' . $inv1->id . '/lunas')
            ->assertRedirect(route('admin.tagihan.index'))
            ->assertSessionHas('success');

        $this->assertSame('paid', $inv1->fresh()->status);
        $this->assertSame('2027-02-07', $client1->fresh()->tanggal_tagihan);

        // Case 2: Cron-generated invoice where tanggal_tagihan was ALREADY moved to February
        $client2 = User::factory()->create([
            'role' => 'client',
            'phone' => null,
            'tanggal_tagihan' => '2027-02-02',
        ]);
        $inv2 = Invoice::create([
            'user_id' => $client2->id,
            'invoice_number' => 'INV-CRON-002',
            'amount' => 150000,
            'due_date' => '2027-01-02',
            'status' => 'unpaid',
        ]);

        $this->actingAs($admin)
            ->put('/admin/tagihan/' . $inv2->id . '/lunas')
            ->assertRedirect(route('admin.tagihan.index'));

        $this->assertSame('paid', $inv2->fresh()->status);
        $this->assertSame('2027-02-02', $client2->fresh()->tanggal_tagihan);
    }

    public function test_invoice_edit_to_paid_advances_billing_cycle(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = User::factory()->create([
            'role' => 'client',
            'tanggal_tagihan' => '2027-01-31',
        ]);
        $inv = Invoice::create([
            'user_id' => $client->id,
            'invoice_number' => 'INV-EDIT-003',
            'amount' => 150000,
            'due_date' => '2027-01-31',
            'status' => 'unpaid',
        ]);

        $this->actingAs($admin)
            ->put('/admin/tagihan/' . $inv->id, [
                'amount' => 150000,
                'due_date' => '2027-01-31',
                'status' => 'paid',
            ])
            ->assertRedirect(route('admin.tagihan.index'));

        $this->assertSame('paid', $inv->fresh()->status);
        $this->assertSame('2027-02-28', $client->fresh()->tanggal_tagihan);
    }
}
