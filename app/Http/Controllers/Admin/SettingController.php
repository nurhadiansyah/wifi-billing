<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        // Ambil data setting pertama, jika belum ada buatkan instance baru
        $setting = Setting::first() ?? new Setting();
        
        // Jika setting baru dibuat di memori dan belum ada tokennya, coba ambil dari env
        if (!$setting->exists && empty($setting->whatsapp_api_token)) {
            $setting->whatsapp_api_token = env('WA_API_TOKEN');
        }

        return view('admin.settings.index', compact('setting'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'whatsapp_api_token' => 'nullable|string',
            'auto_reminder' => 'nullable|boolean',
            'reminder_days_before' => 'nullable|integer|min:0',
        ]);

        $setting = Setting::first();
        
        if (!$setting) {
            $setting = new Setting();
        }

        $setting->whatsapp_api_token = $request->whatsapp_api_token;
        $setting->auto_reminder = $request->has('auto_reminder') ? true : false;
        $setting->reminder_days_before = $request->reminder_days_before ?? 0;
        
        $setting->save();

        return redirect()->route('admin.pengaturan.index')->with('success', 'Pengaturan berhasil disimpan!');
    }
}
