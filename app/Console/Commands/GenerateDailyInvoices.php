<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Setting;
use App\Models\User;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class GenerateDailyInvoices extends Command
{
    protected $signature = 'billing:generate-daily';

    protected $description = 'Generate invoices automatically for active clients whose billing date matches today and send Fonnte WhatsApp reminders';

    public function handle(): int
    {
        $setting = Setting::first();
        $daysBefore = $setting ? ($setting->reminder_days_before ?? 0) : 0;

        $today = Carbon::today();
        $targetDate = $today->copy()->addDays($daysBefore);
        $targetDateString = $targetDate->format('Y-m-d');

        $clients = User::where('role', 'client')
            ->where('status', 'aktif')
            ->whereNotNull('package_id')
            ->whereNotNull('tanggal_tagihan')
            ->whereDate('tanggal_tagihan', '<=', $targetDateString)
            ->with('package')
            ->get();

        $generatedCount = 0;
        $waSentCount = 0;

        foreach ($clients as $client) {
            $exists = Invoice::where('user_id', $client->id)
                ->whereYear('due_date', $targetDate->year)
                ->whereMonth('due_date', $targetDate->month)
                ->exists();

            if (!$exists && $client->package) {
                $invoiceNumber = 'INV-' . $targetDate->format('Ymd') . '-' . $client->id . '-' . rand(100, 999);

                $invoice = Invoice::create([
                    'user_id' => $client->id,
                    'invoice_number' => $invoiceNumber,
                    'amount' => $client->package->price,
                    'due_date' => $targetDate->format('Y-m-d'),
                    'status' => 'unpaid',
                ]);

                $nextMonthDate = Carbon::parse($client->tanggal_tagihan)->addMonthNoOverflow()->format('Y-m-d');
                $client->update(['tanggal_tagihan' => $nextMonthDate]);

                $generatedCount++;

                if ($setting && $setting->auto_reminder) {
                    $result = WhatsAppService::sendInvoiceReminder($invoice);
                    if ($result['ok']) {
                        $waSentCount++;
                    }
                }
            }
        }

        $this->info("Generated {$generatedCount} invoices and sent {$waSentCount} WhatsApp reminders.");
        Log::info("CRON billing:generate-daily finished for {$today->format('Y-m-d')}: {$generatedCount} invoices, {$waSentCount} WA sent.");

        return 0;
    }
}
