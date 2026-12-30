<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first() ?? new Setting();

        if (!$setting->exists) {
            $setting->whatsapp_api_token = env('META_WA_ACCESS_TOKEN') ?: env('WA_API_TOKEN');
            $setting->whatsapp_phone_number_id = env('META_WA_PHONE_NUMBER_ID');
            $setting->whatsapp_api_version = env('META_WA_API_VERSION', 'v21.0');
            $setting->whatsapp_template_language = 'id';
            $setting->whatsapp_webhook_verify_token = env('META_WA_VERIFY_TOKEN');
        }

        return view('admin.settings.index', compact('setting'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_api_token' => 'nullable|string',
            'whatsapp_phone_number_id' => 'nullable|string|max:64',
            'whatsapp_api_version' => 'nullable|string|max:16',
            'whatsapp_template_language' => 'nullable|string|max:16',
            'whatsapp_template_invoice' => 'nullable|string|max:100',
            'whatsapp_template_paid' => 'nullable|string|max:100',
            'whatsapp_template_broadcast' => 'nullable|string|max:100',
            'whatsapp_webhook_verify_token' => 'nullable|string|max:100',
            'auto_reminder' => 'nullable|boolean',
            'reminder_days_before' => 'nullable|integer|min:0|max:30',
        ]);

        $setting = Setting::first() ?? new Setting();

        $setting->whatsapp_api_token = trim((string) ($validated['whatsapp_api_token'] ?? ''));
        $setting->whatsapp_phone_number_id = trim((string) ($validated['whatsapp_phone_number_id'] ?? ''));
        $setting->whatsapp_api_version = trim((string) ($validated['whatsapp_api_version'] ?? 'v21.0')) ?: 'v21.0';
        $setting->whatsapp_template_language = trim((string) ($validated['whatsapp_template_language'] ?? 'id')) ?: 'id';
        $setting->whatsapp_template_invoice = trim((string) ($validated['whatsapp_template_invoice'] ?? '')) ?: null;
        $setting->whatsapp_template_paid = trim((string) ($validated['whatsapp_template_paid'] ?? '')) ?: null;
        $setting->whatsapp_template_broadcast = trim((string) ($validated['whatsapp_template_broadcast'] ?? '')) ?: null;
        $setting->whatsapp_webhook_verify_token = trim((string) ($validated['whatsapp_webhook_verify_token'] ?? '')) ?: null;
        $setting->auto_reminder = $request->has('auto_reminder');
        $setting->reminder_days_before = (int) ($validated['reminder_days_before'] ?? 0);

        $setting->save();

        return redirect()->route('admin.pengaturan.index')->with('success', 'Pengaturan Meta WhatsApp Cloud API berhasil disimpan.');
    }

    public function testWa(Request $request)
    {
        $validated = $request->validate([
            'test_phone' => 'required|string|max:30',
            'test_mode' => 'required|in:hello_world,text,template',
            'test_template_name' => 'nullable|string|max:100',
            'test_message' => 'nullable|string|max:1000',
        ]);

        $result = WhatsAppService::sendTestMessage(
            $validated['test_phone'],
            $validated['test_mode'],
            $validated['test_message'] ?? null,
            $validated['test_template_name'] ?? null
        );

        if ($result['ok']) {
            $idNote = $result['message_id'] ? ' (ID Pesan: ' . $result['message_id'] . ')' : '';
            return redirect()->route('admin.pengaturan.index')->with('success', $result['message'] . $idNote);
        }

        return redirect()->route('admin.pengaturan.index')->with('error', $result['message']);
    }
}
