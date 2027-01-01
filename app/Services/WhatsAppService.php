<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public static function getConfig(): array
    {
        $setting = Setting::first();

        $token = trim((string) ($setting?->whatsapp_api_token ?: env('FONNTE_TOKEN') ?: env('WA_API_TOKEN')));

        return [
            'token' => $token,
        ];
    }

    public static function normalizePhone(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if (empty($digits)) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return strlen($digits) >= 10 ? $digits : null;
    }

    public static function sendText(string $target, string $message, string $delay = '2'): array
    {
        $phone = self::normalizePhone($target);
        if (!$phone) {
            return ['ok' => false, 'message' => 'Nomor WhatsApp tujuan tidak valid.', 'message_id' => null];
        }

        return self::dispatch($phone, $message, $delay);
    }

    /**
     * Backward-compatible shorthand returning bool.
     */
    public static function sendMessage(string $target, string $message): bool
    {
        return self::sendText($target, $message)['ok'];
    }

    public static function sendInvoiceReminder(Invoice $invoice): array
    {
        $invoice->loadMissing('user.package');
        $user = $invoice->user;

        if (!$user || empty($user->phone)) {
            return ['ok' => false, 'message' => 'Pelanggan tidak memiliki nomor WhatsApp terdaftar.', 'message_id' => null];
        }

        $amount = 'Rp ' . number_format($invoice->amount, 0, ',', '.');
        $dueDateObj = Carbon::parse($invoice->due_date);
        $dueDateStr = $dueDateObj->format('d/m/Y');
        $periodEndStr = $dueDateObj->copy()->addMonth()->format('d/m/Y');
        $packageName = $user->package ? $user->package->name : 'Paket Internet';
        $payUrl = url('/pay/' . $invoice->invoice_number);

        $message = "Halo Bapak/Ibu {$user->name},\n\n"
            . "Tagihan internet DreamNet Indonesia Anda telah terbit dengan rincian berikut:\n\n"
            . "Nomor Invoice: {$invoice->invoice_number}\n"
            . "Paket: {$packageName}\n"
            . "Periode: {$dueDateStr} s.d. {$periodEndStr}\n"
            . "Jatuh Tempo: {$dueDateStr}\n"
            . "Total Tagihan: {$amount}\n\n"
            . "Pembayaran online (Virtual Account & QRIS): {$payUrl}\n\n"
            . "DreamNet Indonesia tidak menerima pembayaran tunai melalui teknisi atau perantara. Pesan ini dikirim otomatis.";

        return self::sendText($user->phone, $message, '2');
    }

    public static function sendPaymentSuccessMessage($invoice): array
    {
        if (!$invoice) {
            return ['ok' => false, 'message' => 'Data tagihan tidak ditemukan.', 'message_id' => null];
        }

        $invoice->loadMissing('user.package');
        $user = $invoice->user;

        if (!$user || empty($user->phone)) {
            return ['ok' => false, 'message' => 'Pelanggan tidak memiliki nomor WhatsApp terdaftar.', 'message_id' => null];
        }

        $amount = 'Rp ' . number_format($invoice->amount, 0, ',', '.');
        $dueDateObj = Carbon::parse($invoice->due_date);
        $dueDateStr = $dueDateObj->format('d/m/Y');
        $periodEndStr = $dueDateObj->copy()->addMonth()->format('d/m/Y');
        $packageName = $user->package ? $user->package->name : 'Paket Internet';
        $paymentDate = Carbon::now()->format('d/m/Y H:i');

        $message = "Halo Bapak/Ibu {$user->name},\n\n"
            . "Terima kasih, pembayaran tagihan internet DreamNet Indonesia Anda telah diterima:\n\n"
            . "No. Invoice: {$invoice->invoice_number}\n"
            . "Paket: {$packageName}\n"
            . "Periode: {$dueDateStr} s.d. {$periodEndStr}\n"
            . "Total Pembayaran: {$amount}\n"
            . "Tanggal Bayar: {$paymentDate}\n"
            . "Status: LUNAS\n\n"
            . "Terima kasih telah menggunakan layanan DreamNet Indonesia. Pesan ini dikirim otomatis.";

        return self::sendText($user->phone, $message, '2');
    }

    public static function sendBroadcastMessage(string $target, string $message): array
    {
        return self::sendText($target, $message, '5-10');
    }

    /**
     * Send one broadcast message to many recipients in chunks using Fonnte's native
     * comma-separated target queue with randomized anti-ban delay.
     */
    public static function sendBatchBroadcast(array $rawPhones, string $message, string $delay = '5-10', int $chunkSize = 50): array
    {
        $validPhones = [];
        $skipped = 0;

        foreach ($rawPhones as $raw) {
            $normalized = self::normalizePhone(is_string($raw) ? $raw : null);
            if ($normalized === null) {
                $skipped++;
                continue;
            }
            $validPhones[$normalized] = true;
        }

        $uniquePhones = array_keys($validPhones);
        if (empty($uniquePhones)) {
            return ['sent' => 0, 'failed' => 0, 'skipped' => $skipped, 'last_error' => null];
        }

        $sent = 0;
        $failed = 0;
        $lastError = null;

        foreach (array_chunk($uniquePhones, max(1, $chunkSize)) as $chunk) {
            $result = self::dispatch(implode(',', $chunk), $message, $delay);
            if ($result['ok']) {
                $sent += count($chunk);
            } else {
                $failed += count($chunk);
                $lastError = $result['message'];
            }
        }

        return [
            'sent' => $sent,
            'failed' => $failed,
            'skipped' => $skipped,
            'last_error' => $lastError,
        ];
    }

    public static function sendTestMessage(string $target, ?string $customMessage = null): array
    {
        $body = trim((string) $customMessage) ?: 'Pesan uji koneksi WhatsApp Fonnte dari panel DreamNet Indonesia.';
        return self::sendText($target, $body, '2');
    }

    private static function dispatch(string $targetList, string $message, string $delay = '2'): array
    {
        $config = self::getConfig();

        if ($config['token'] === '') {
            $err = 'Token Device Fonnte belum diisi di menu Pengaturan.';
            Log::warning('Fonnte WhatsApp skipped: ' . $err);
            return ['ok' => false, 'message' => $err, 'message_id' => null];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $config['token'],
            ])
                ->acceptJson()
                ->timeout(20)
                ->post('https://api.fonnte.com/send', [
                    'target' => $targetList,
                    'message' => $message,
                    'countryCode' => '62',
                    'delay' => $delay,
                ]);

            $json = $response->json() ?? [];
            $fonnteStatus = $json['status'] ?? false;

            if ($response->successful() && $fonnteStatus === true) {
                $rawId = $json['id'] ?? null;
                $messageId = is_array($rawId)
                    ? (isset($rawId[0]) ? (string) $rawId[0] : null)
                    : ($rawId !== null ? (string) $rawId : null);

                Log::info('Fonnte WhatsApp sent', [
                    'target_count' => substr_count($targetList, ',') + 1,
                    'message_id' => $messageId,
                    'detail' => $json['detail'] ?? null,
                ]);

                return [
                    'ok' => true,
                    'message' => 'Pesan berhasil dikirim ke antrean Fonnte.',
                    'message_id' => $messageId,
                ];
            }

            $reason = $json['reason'] ?? $json['detail'] ?? ('HTTP ' . $response->status());
            $errText = "Fonnte Error: {$reason}";

            Log::error('Fonnte WhatsApp failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return ['ok' => false, 'message' => $errText, 'message_id' => null];
        } catch (\Throwable $e) {
            Log::error('Fonnte WhatsApp exception: ' . $e->getMessage());
            return [
                'ok' => false,
                'message' => 'Gagal terhubung ke server Fonnte: ' . $e->getMessage(),
                'message_id' => null,
            ];
        }
    }
}
