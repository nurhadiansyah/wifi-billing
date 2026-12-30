<?php

namespace App\Http\Controllers;

use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    public function verify(Request $request)
    {
        $config = WhatsAppService::getConfig();
        $mode = $request->query('hub_mode') ?? $request->query('hub.mode');
        $token = $request->query('hub_verify_token') ?? $request->query('hub.verify_token');
        $challenge = $request->query('hub_challenge') ?? $request->query('hub.challenge');

        if ($mode === 'subscribe' && $config['verify_token'] !== '' && hash_equals($config['verify_token'], (string) $token)) {
            return response((string) $challenge, 200)->header('Content-Type', 'text/plain');
        }

        return response('Forbidden', 403);
    }

    public function handle(Request $request)
    {
        $payload = $request->all();
        $entries = $payload['entry'] ?? [];

        foreach ($entries as $entry) {
            foreach (($entry['changes'] ?? []) as $change) {
                $value = $change['value'] ?? [];
                foreach (($value['statuses'] ?? []) as $status) {
                    Log::info('Meta WhatsApp delivery status', [
                        'message_id' => $status['id'] ?? null,
                        'recipient' => $status['recipient_id'] ?? null,
                        'status' => $status['status'] ?? null,
                        'errors' => $status['errors'] ?? null,
                    ]);
                }
            }
        }

        return response()->json(['status' => 'received'], 200);
    }
}
