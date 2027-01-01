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
            $setting->whatsapp_api_token = env('FONNTE_TOKEN') ?: env('WA_API_TOKEN');
        }

        return view('admin.settings.index', compact('setting'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_api_token' => 'nullable|string|max:500',
            'auto_reminder' => 'nullable|boolean',
            'reminder_days_before' => 'nullable|integer|min:0|max:30',
        ]);

        $setting = Setting::first() ?? new Setting();

        $setting->whatsapp_api_token = trim((string) ($validated['whatsapp_api_token'] ?? ''));
        $setting->auto_reminder = $request->has('auto_reminder');
        $setting->reminder_days_before = (int) ($validated['reminder_days_before'] ?? 0);

        $setting->save();

        return redirect()->route('admin.pengaturan.index')->with('success', 'Pengaturan WhatsApp Fonnte berhasil disimpan.');
    }

    public function testWa(Request $request)
    {
        $validated = $request->validate([
            'test_phone' => 'required|string|max:30',
            'test_message' => 'nullable|string|max:1000',
        ]);

        $result = WhatsAppService::sendTestMessage(
            $validated['test_phone'],
            $validated['test_message'] ?? null
        );

        if ($result['ok']) {
            $idNote = $result['message_id'] ? ' (ID Pesan: ' . $result['message_id'] . ')' : '';
            return redirect()->route('admin.pengaturan.index')->with('success', $result['message'] . $idNote);
        }

        return redirect()->route('admin.pengaturan.index')->with('error', $result['message']);
    }
}
