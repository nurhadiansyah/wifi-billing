<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Package;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceGenerationStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_daily_cron_only_generates_invoices_for_active_clients(): void
    {
        $pkg = Package::create([
            'name' => 'Paket-Promo-15Mbps',
            'speed' => '15 Mbps',
            'price' => 150000,
        ]);

        Setting::create([
            'auto_reminder' => false,
            'reminder_days_before' => 2,
        ]);

        $today = Carbon::today();
        $dueDate = $today->copy()->addDays(2)->format('Y-m-d');

        $activeClient = User::factory()->create([
            'role' => 'client',
            'status' => 'aktif',
            'package_id' => $pkg->id,
            'tanggal_tagihan' => $dueDate,
        ]);

        $isolatedClient = User::factory()->create([
            'role' => 'client',
            'status' => 'diisolir',
            'package_id' => $pkg->id,
            'tanggal_tagihan' => $today->copy()->subDays(10)->format('Y-m-d'),
        ]);

        $this->artisan('billing:generate-daily')->assertExitCode(0);

        $this->assertSame(1, Invoice::where('user_id', $activeClient->id)->count());
        $this->assertSame(0, Invoice::where('user_id', $isolatedClient->id)->count());
        $this->assertSame(
            $today->copy()->subDays(10)->format('Y-m-d'),
            $isolatedClient->fresh()->tanggal_tagihan
        );
    }

    public function test_bulk_invoice_generation_skips_isolated_clients(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pkg = Package::create([
            'name' => 'Paket-Promo-20Mbps',
            'speed' => '20 Mbps',
            'price' => 200000,
        ]);

        $activeClient = User::factory()->create([
            'role' => 'client',
            'status' => 'aktif',
            'package_id' => $pkg->id,
        ]);

        $isolatedClient = User::factory()->create([
            'role' => 'client',
            'status' => 'diisolir',
            'package_id' => $pkg->id,
        ]);

        $response = $this->actingAs($admin)->post('/admin/tagihan/generate-bulk', [
            'due_date' => Carbon::today()->addDays(7)->format('Y-m-d'),
        ]);

        $response->assertRedirect(route('admin.tagihan.index'));
        $response->assertSessionHas('success');

        $this->assertSame(1, Invoice::where('user_id', $activeClient->id)->count());
        $this->assertSame(0, Invoice::where('user_id', $isolatedClient->id)->count());
    }

    public function test_scheduler_runs_billing_daily_in_process_without_subprocess(): void
    {
        $pkg = Package::create([
            'name' => 'Paket-Promo-15Mbps',
            'speed' => '15 Mbps',
            'price' => 150000,
        ]);

        Setting::create([
            'auto_reminder' => false,
            'reminder_days_before' => 0,
        ]);

        $client = User::factory()->create([
            'role' => 'client',
            'status' => 'aktif',
            'package_id' => $pkg->id,
            'tanggal_tagihan' => Carbon::today()->format('Y-m-d'),
        ]);

        $schedule = app(\Illuminate\Console\Scheduling\Schedule::class);
        $events = collect($schedule->events())->filter(
            fn ($e) => $e instanceof \Illuminate\Console\Scheduling\CallbackEvent
                && $e->description === 'billing:generate-daily'
        );

        $this->assertCount(1, $events);
        $event = $events->first();
        $this->assertSame('0 8 * * *', $event->expression);

        $event->run(app());

        $this->assertSame(1, Invoice::where('user_id', $client->id)->count());
    }
}
