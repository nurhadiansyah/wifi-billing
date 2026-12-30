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

        $token = trim((string) ($setting?->whatsapp_api_token ?: env('META_WA_ACCESS_TOKEN') ?: env('WA_API_TOKEN')));
        $phoneNumberId = trim((string) ($setting?->whatsapp_phone_number_id ?: env('META_WA_PHONE_NUMBER_ID')));
        $apiVersion = trim((string) ($setting?->whatsapp_api_version ?: env('META_WA_API_VERSION', 'v21.0'))) ?: 'v21.0';
        $language = trim((string) ($setting?->whatsapp_template_language ?: 'id')) ?: 'id';

        return [
            'token' => $token,
            'phone_number_id' => $phoneNumberId,
            'api_version' => $apiVersion,
            'language' => $language,
            'template_invoice' => trim((string) ($setting?->whatsapp_template_invoice ?? '')),
            'template_paid' => trim((string) ($setting?->whatsapp_template_paid ?? '')),
            'template_broadcast' => trim((string) ($setting?->whatsapp_template_broadcast ?? '')),
            'verify_token' => trim((string) ($setting?->whatsapp_webhook_verify_token ?: env('META_WA_VERIFY_TOKEN'))),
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

    public static function sendText(string $target, string $message): array
    {
        $phone = self::normalizePhone($target);
        if (!$phone) {
            return ['ok' => false, 'message' => 'Nomor WhatsApp tujuan tidak valid.', 'message_id' => null];
        }

        return self::dispatch([
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $phone,
            'type' => 'text',
            'text' => [
                'preview_url' => false,
                'body' => $message,
            ],
        ]);
    }

    public static function sendTemplate(string $target, string $templateName, array $bodyParams = [], ?string $languageCode = null): array
    {
        $phone = self::normalizePhone($target);
        if (!$phone) {
            return ['ok' => false, 'message' => 'Nomor WhatsApp tujuan tidak valid.', 'message_id' => null];
        }

        $config = self::getConfig();
        $lang = $languageCode ?: $config['language'];

        $template = [
            'name' => $templateName,
            'language' => ['code' => $lang],
        ];

        if (!empty($bodyParams)) {
            $template['components'] = [
                [
                    'type' => 'body',
                    'parameters' => array_map(static function ($value) {
                        $clean = preg_replace('/[\r\n\t]+/', ' ', (string) $value);
                        $clean = preg_replace('/ {2,}/', ' ', trim($clean));
                        return [
                            'type' => 'text',
                            'text' => $clean !== '' ? $clean : '-',
                        ];
                    }, array_values($bodyParams)),
                ],
            ];
        }

        return self::dispatch([
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $phone,
            'type' => 'template',
            'template' => $template,
        ]);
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

        $config = self::getConfig();
        $amount = 'Rp ' . number_format($invoice->amount, 0, ',', '.');
        $dueDateObj = Carbon::parse($invoice->due_date);
        $dueDateStr = $dueDateObj->format('d/m/Y');
        $periodEndStr = $dueDateObj->copy()->addMonth()->format('d/m/Y');
        $packageName = $user->package ? $user->package->name : 'Paket Internet';

        if ($config['template_invoice'] !== '') {
            return self::sendTemplate($user->phone, $config['template_invoice'], [
                $user->name,
                $invoice->invoice_number,
                $amount,
                $dueDateStr,
                $packageName,
            ]);
        }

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

        return self::sendText($user->phone, $message);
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

        $config = self::getConfig();
        $amount = 'Rp ' . number_format($invoice->amount, 0, ',', '.');
        $dueDateObj = Carbon::parse($invoice->due_date);
        $dueDateStr = $dueDateObj->format('d/m/Y');
        $periodEndStr = $dueDateObj->copy()->addMonth()->format('d/m/Y');
        $packageName = $user->package ? $user->package->name : 'Paket Internet';
        $paymentDate = Carbon::now()->format('d/m/Y H:i');

        if ($config['template_paid'] !== '') {
            return self::sendTemplate($user->phone, $config['template_paid'], [
                $user->name,
                $invoice->invoice_number,
                $amount,
                $paymentDate,
            ]);
        }

        $message = "Halo Bapak/Ibu {$user->name},\n\n"
            . "Terima kasih, pembayaran tagihan internet DreamNet Indonesia Anda telah diterima:\n\n"
            . "No. Invoice: {$invoice->invoice_number}\n"
            . "Paket: {$packageName}\n"
            . "Periode: {$dueDateStr} s.d. {$periodEndStr}\n"
            . "Total Pembayaran: {$amount}\n"
            . "Tanggal Bayar: {$paymentDate}\n"
            . "Status: LUNAS\n\n"
            . "Terima kasih telah menggunakan layanan DreamNet Indonesia. Pesan ini dikirim otomatis.";

        return self::sendText($user->phone, $message);
    }

    public static function sendBroadcastMessage(string $target, string $message): array
    {
        $config = self::getConfig();

        if ($config['template_broadcast'] !== '') {
            return self::sendTemplate($target, $config['template_broadcast'], [$message]);
        }

        return self::sendText($target, $message);
    }

    public static function sendTestMessage(string $target, string $mode = 'hello_world', ?string $customMessage = null, ?string $customTemplate = null): array
    {
        if ($mode === 'hello_world') {
            return self::sendTemplate($target, 'hello_world', [], 'en_US');
        }

        if ($mode === 'template' && !empty($customTemplate)) {
            $params = !empty($customMessage) ? [$customMessage] : [];
            return self::sendTemplate($target, trim($customTemplate), $params);
        }

        $body = trim((string) $customMessage) ?: 'Pesan uji koneksi Meta WhatsApp Cloud API dari panel DreamNet Indonesia.';
        return self::sendText($target, $body);
    }

    private static function dispatch(array $payload): array
    {
        $config = self::getConfig();

        if ($config['token'] === '' || $config['phone_number_id'] === '') {
            $err = 'Phone Number ID atau Permanent Access Token Meta WhatsApp belum diisi di Pengaturan.';
            Log::warning('Meta WhatsApp Cloud API skipped: ' . $err);
            return ['ok' => false, 'message' => $err, 'message_id' => null];
        }

        $endpoint = "https://graph.facebook.com/{$config['api_version']}/{$config['phone_number_id']}/messages";

        try {
            $response = Http::withToken($config['token'])
                ->acceptJson()
                ->timeout(20)
                ->post($endpoint, $payload);

            $json = $response->json() ?? [];

            if ($response->successful()) {
                $messageId = $json['messages'][0]['id'] ?? null;
                Log::info('Meta WhatsApp Cloud API sent', [
                    'to' => $payload['to'] ?? null,
                    'type' => $payload['type'] ?? null,
                    'message_id' => $messageId,
                ]);
                return [
                    'ok' => true,
                    'message' => 'Pesan berhasil dikirim via Meta WhatsApp Cloud API.',
                    'message_id' => $messageId,
                ];
            }

            $metaError = $json['error']['message'] ?? ('HTTP ' . $response->status());
            $metaCode = $json['error']['code'] ?? null;
            $errText = $metaCode ? "Meta API Error ({$metaCode}): {$metaError}" : "Meta API Error: {$metaError}";

            Log::error('Meta WhatsApp Cloud API failed', [
                'to' => $payload['to'] ?? null,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return ['ok' => false, 'message' => $errText, 'message_id' => null];
        } catch (\Throwable $e) {
            Log::error('Meta WhatsApp Cloud API exception: ' . $e->getMessage());
            return [
                'ok' => false,
                'message' => 'Gagal terhubung ke server Meta Graph API: ' . $e->getMessage(),
                'message_id' => null,
            ];
        }
    }
}
