<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Package;
use App\Models\User;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('user')->latest();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'LIKE', "%{$search}%");
                    });
            });
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $invoices = $query->paginate(10);
        $customers = User::where('role', 'client')->get();
        $packages = Package::all();

        return view('admin.invoices.index', compact('invoices', 'customers', 'packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'due_date' => 'required|date',
        ]);

        $user = User::with('package')->findOrFail($request->user_id);

        if (!$user->package) {
            return redirect()->back()->with('error', 'Pelanggan belum memiliki paket WiFi.');
        }

        $invoiceNumber = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);

        Invoice::create([
            'user_id' => $request->user_id,
            'invoice_number' => $invoiceNumber,
            'amount' => $user->package->price,
            'due_date' => $request->due_date,
            'status' => 'unpaid',
        ]);

        return redirect()->route('admin.tagihan.index')->with('success', 'Tagihan berhasil dibuat.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:unpaid,paid',
        ]);

        $invoice = Invoice::with('user')->findOrFail($id);

        $invoice->update([
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'status' => $request->status,
        ]);

        if ($request->status === 'paid') {
            $invoice->advanceUserBillingCycle();
        }

        return redirect()->route('admin.tagihan.index')->with('success', 'Data tagihan berhasil diperbarui.');
    }

    public function generateBulk(Request $request)
    {
        $request->validate([
            'due_date' => 'required|date',
        ]);

        $clients = User::where('role', 'client')
            ->where('status', 'aktif')
            ->whereNotNull('package_id')
            ->with('package')
            ->get();

        if ($clients->isEmpty()) {
            return redirect()->route('admin.tagihan.index')->with('error', 'Tidak ada pelanggan aktif yang memiliki paket WiFi. Pastikan pelanggan berstatus aktif dan sudah diatur paketnya.');
        }

        $count = 0;
        foreach ($clients as $client) {
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . $client->id . '-' . rand(100, 999);

            Invoice::create([
                'user_id' => $client->id,
                'invoice_number' => $invoiceNumber,
                'amount' => $client->package->price,
                'due_date' => $request->due_date,
                'status' => 'unpaid',
            ]);
            $count++;
        }

        return redirect()->route('admin.tagihan.index')->with('success', "Berhasil membuat {$count} tagihan otomatis sesuai paket masing-masing pelanggan.");
    }

    public function markAsPaid($id)
    {
        $invoice = Invoice::with('user.package')->findOrFail($id);

        if ($invoice->status === 'paid') {
            return redirect()->route('admin.tagihan.index')->with('success', 'Tagihan tersebut sudah berstatus Lunas.');
        }

        $invoice->update([
            'status' => 'paid',
            'payment_method' => 'Manual (Cash/Transfer Langsung)',
        ]);

        $nextBillingDate = $invoice->advanceUserBillingCycle();

        WhatsAppService::sendPaymentSuccessMessage($invoice);

        $nextLabel = $nextBillingDate
            ? ' Tanggal tagihan berikutnya: ' . Carbon::parse($nextBillingDate)->format('d/m/Y') . '.'
            : '';

        return redirect()->route('admin.tagihan.index')->with('success', 'Status tagihan Lunas.' . $nextLabel);
    }

    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();

        return redirect()->route('admin.tagihan.index')->with('success', 'Tagihan berhasil dihapus.');
    }

    public function sendWaReminder(Request $request, $id)
    {
        $invoice = Invoice::with('user.package')->findOrFail($id);

        if ($invoice->status == 'paid') {
            return redirect()->back()->with('error', 'Tagihan sudah lunas, tidak perlu dikirim pengingat.');
        }

        if (!$invoice->user || empty($invoice->user->phone)) {
            return redirect()->back()->with('error', 'Pelanggan tidak memiliki nomor telepon (WhatsApp).');
        }

        $result = WhatsAppService::sendInvoiceReminder($invoice);

        if ($result['ok']) {
            return redirect()->back()->with('success', 'Pengingat WhatsApp berhasil dikirim ke ' . $invoice->user->name . '.');
        }

        return redirect()->back()->with('error', 'Gagal mengirim pengingat WhatsApp: ' . $result['message']);
    }

    public function sendBulkWaReminder(Request $request)
    {
        $invoices = Invoice::with('user.package')->where('status', 'unpaid')->get();

        if ($invoices->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada tagihan yang belum lunas.');
        }

        $sentCount = 0;
        $failedCount = 0;
        $lastError = null;

        foreach ($invoices as $invoice) {
            if (!$invoice->user || empty($invoice->user->phone)) {
                continue;
            }

            $result = WhatsAppService::sendInvoiceReminder($invoice);
            if ($result['ok']) {
                $sentCount++;
            } else {
                $failedCount++;
                $lastError = $result['message'];
            }
        }

        if ($sentCount > 0 && $failedCount === 0) {
            return redirect()->back()->with('success', "Berhasil mengirim pengingat WhatsApp ke {$sentCount} pelanggan.");
        }

        if ($sentCount > 0) {
            return redirect()->back()->with('success', "Terkirim ke {$sentCount} pelanggan, namun {$failedCount} gagal ({$lastError}).");
        }

        return redirect()->back()->with('error', 'Gagal mengirim pengingat massal: ' . ($lastError ?? 'Pelanggan belum memiliki nomor WhatsApp.'));
    }
}
