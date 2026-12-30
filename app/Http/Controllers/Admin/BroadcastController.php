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

        $customers = User::where('role', 'client')
            ->where('status', 'aktif')
            ->where('router_nas', $request->nas)
            ->get();

        if ($customers->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada pelanggan aktif di NAS tersebut.');
        }

        $sentCount = 0;
        $failedCount = 0;
        $skippedNoPhone = 0;
        $lastError = null;

        foreach ($customers as $customer) {
            if (empty($customer->phone)) {
                $skippedNoPhone++;
                continue;
            }

            $result = WhatsAppService::sendBroadcastMessage($customer->phone, $request->message);
            if ($result['ok']) {
                $sentCount++;
            } else {
                $failedCount++;
                $lastError = $result['message'];
            }
        }

        if ($sentCount === 0 && $failedCount === 0) {
            return redirect()->back()->with('error', 'Pelanggan aktif di NAS tersebut belum memiliki nomor WhatsApp terdaftar.');
        }

        if ($sentCount > 0 && $failedCount === 0) {
            return redirect()->back()->with('success', "Pesan broadcast berhasil dikirim ke {$sentCount} pelanggan di NAS {$request->nas} via Meta WhatsApp Cloud API.");
        }

        if ($sentCount > 0) {
            return redirect()->back()->with('success', "Broadcast terkirim ke {$sentCount} pelanggan di NAS {$request->nas}, namun {$failedCount} gagal ({$lastError}).");
        }

        return redirect()->back()->with('error', "Gagal mengirim broadcast ke NAS {$request->nas}. {$lastError}");
    }
}
