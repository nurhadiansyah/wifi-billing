<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class BroadcastController extends Controller
{
    public function index()
    {
        $nasList = User::where('role', 'client')
            ->whereNotNull('router_nas')
            ->where('router_nas', '!=', '')
            ->distinct()
            ->pluck('router_nas');

        return view('admin.customers.broadcast', compact('nasList'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'nas' => 'required|string',
            'message' => 'required|string|max:4096',
        ]);

        $phones = User::where('role', 'client')
            ->where('status', 'aktif')
            ->where('router_nas', $request->nas)
            ->pluck('phone')
            ->all();

        if (empty($phones)) {
            return redirect()->back()->with('error', 'Tidak ada pelanggan aktif di NAS tersebut.');
        }

        $summary = WhatsAppService::sendBatchBroadcast($phones, $request->message, '5-10');
        $sentCount = $summary['sent'];
        $failedCount = $summary['failed'];
        $lastError = $summary['last_error'];

        if ($sentCount === 0 && $failedCount === 0) {
            return redirect()->back()->with('error', 'Pelanggan aktif di NAS tersebut belum memiliki nomor WhatsApp yang valid.');
        }

        if ($sentCount > 0 && $failedCount === 0) {
            return redirect()->back()->with('success', "Pesan broadcast berhasil dimasukkan ke antrean Fonnte untuk {$sentCount} pelanggan aktif di NAS {$request->nas} (jeda acak 5-10 detik antar pesan).");
        }

        if ($sentCount > 0) {
            return redirect()->back()->with('success', "Broadcast terkirim ke antrean Fonnte untuk {$sentCount} pelanggan di NAS {$request->nas}, namun {$failedCount} gagal ({$lastError}).");
        }

        return redirect()->back()->with('error', "Gagal mengirim broadcast ke NAS {$request->nas}. {$lastError}");
    }
}
