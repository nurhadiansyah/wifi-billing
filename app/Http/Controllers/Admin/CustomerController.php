<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Package;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\SimpleExcel\SimpleExcelReader;

class CustomerController extends Controller
{
    // Menampilkan tabel pelanggan beserta daftar paket untuk pilihan di modal
    public function index(Request $request)
    {
        $query = User::where('role', 'client'); // atau sesuaikan dengan cara Anda memfilter role pelanggan

        // Jika admin mengetik sesuatu di kotak pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Jika admin memilih filter status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Jika admin memilih filter NAS
        if ($request->has('nas') && $request->nas != '') {
            $query->where('router_nas', $request->nas);
        }

        $customers = $query->with('package')->paginate(10);
        $packages  = Package::all();

        // Ambil daftar unik NAS untuk dropdown filter
        $nasOptions = User::where('role', 'client')->whereNotNull('router_nas')->where('router_nas', '!=', '')->distinct()->pluck('router_nas');

        return view('admin.customers.index', compact('customers', 'packages', 'nasOptions'));
    }

    // Memproses tambah pelanggan
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:15',
            'address' => 'nullable|string',
            'package_id' => 'nullable|exists:packages,id', // Validasi paket
            
            // --- TAMBAHAN KITA: Validasi Tanggal Tagihan ---
            'tanggal_tagihan' => 'required|date', 
            'router_user' => 'nullable|string|max:255',
            'router_password' => 'nullable|string|max:255',
            'router_profile' => 'nullable|string|max:255',
            'router_nas' => 'nullable|string|max:255',
            'activation_date' => 'nullable|date',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'package_id' => $request->package_id, // Simpan paket pelanggan
            
            // --- TAMBAHAN KITA: Simpan Tanggal Tagihan ---
            'tanggal_tagihan' => $request->tanggal_tagihan, 
            
            'router_user' => $request->router_user,
            'router_password' => $request->router_password,
            'router_profile' => $request->router_profile,
            'router_nas' => $request->router_nas,
            'activation_date' => $request->activation_date,
            
            'password' => bcrypt('password123'),
            'role' => 'client',
            'status' => 'aktif',
        ]);

        return redirect()->route('admin.pelanggan.index')->with('success', 'Data Pelanggan berhasil ditambahkan!');
    }

    // Memproses update pelanggan
    public function update(Request $request, $id)
    {
        $customer = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'phone' => 'required|string|max:25',
            'address' => 'nullable|string',
            'package_id' => 'nullable|exists:packages,id',
            'tanggal_tagihan' => 'required|date', 
            'status' => 'required|in:aktif,diisolir',
            'password' => 'nullable|string|min:6',
            'router_user' => 'nullable|string|max:255',
            'router_password' => 'nullable|string|max:255',
            'router_profile' => 'nullable|string|max:255',
            'router_nas' => 'nullable|string|max:255',
            'activation_date' => 'nullable|date',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'package_id' => $request->package_id,
            'tanggal_tagihan' => $request->tanggal_tagihan,
            'status' => $request->status, 
            'router_user' => $request->router_user,
            'router_password' => $request->router_password,
            'router_profile' => $request->router_profile,
            'router_nas' => $request->router_nas,
            'activation_date' => $request->activation_date,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = bcrypt($request->password);
        }

        $customer->update($updateData);

        return redirect()->route('admin.pelanggan.index')->with('success', 'Data Pelanggan berhasil diperbarui!');
    }

    // Menghapus pelanggan
    public function destroy($id)
    {
        $customer = User::findOrFail($id);
        $customer->delete();

        return redirect()->route('admin.pelanggan.index')->with('success', 'Data Pelanggan berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls,csv,txt',
            'default_status' => 'nullable|in:aktif,diisolir',
        ]);

        @set_time_limit(120);

        $file = $request->file('file_excel');
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv'], true)) {
            return back()->withErrors(['file_excel' => 'Format file harus .xlsx, .xls, atau .csv.']);
        }

        $defaultStatus = $request->input('default_status') ?: 'aktif';
        $berhasil = 0;
        $duplikat = 0;
        $namaDuplikat = [];

        // Compute bcrypt hash ONCE instead of per-row (eliminates N * ~300ms CPU bottleneck)
        $defaultPasswordHash = Hash::make('12345678');
        $now = Carbon::now();
        $today = Carbon::today();

        // Preload existing keys in one query for O(1) duplicate checks in memory
        $existingRouterUsers = [];
        $existingNames = [];
        $existingEmails = [];
        foreach (DB::table('users')->select('router_user', 'name', 'email')->cursor() as $u) {
            if (!empty($u->router_user)) {
                $existingRouterUsers[strtolower(trim((string) $u->router_user))] = true;
            }
            if (!empty($u->name)) {
                $existingNames[strtolower(trim((string) $u->name))] = true;
            }
            if (!empty($u->email)) {
                $existingEmails[strtolower(trim((string) $u->email))] = true;
            }
        }

        $reader = SimpleExcelReader::create($file->getRealPath(), $ext);

        // Auto-detect semicolon delimiter for CSV exported from Indonesian Excel
        if ($ext === 'csv') {
            $firstLine = '';
            $fh = @fopen($file->getRealPath(), 'r');
            if ($fh) {
                $firstLine = (string) fgets($fh);
                fclose($fh);
            }
            if (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
                $reader->useDelimiter(';');
            }
        }

        $batch = [];
        $flushBatch = function () use (&$batch): void {
            if (!empty($batch)) {
                DB::table('users')->insert($batch);
                $batch = [];
            }
        };

        DB::transaction(function () use (
            $reader,
            $defaultPasswordHash,
            $defaultStatus,
            $now,
            $today,
            &$existingRouterUsers,
            &$existingNames,
            &$existingEmails,
            &$batch,
            $flushBatch,
            &$berhasil,
            &$duplikat,
            &$namaDuplikat
        ) {
            $reader->getRows()->each(function (array $rawRow) use (
                $defaultPasswordHash,
                $defaultStatus,
                $now,
                $today,
                &$existingRouterUsers,
                &$existingNames,
                &$existingEmails,
                &$batch,
                $flushBatch,
                &$berhasil,
                &$duplikat,
                &$namaDuplikat
            ) {
                // Trim header names and strip UTF-8 BOM if present
                $row = [];
                $lowerRow = [];
                foreach ($rawRow as $k => $v) {
                    $cleanKey = trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $k));
                    $cleanVal = is_string($v) ? trim($v) : $v;
                    $row[$cleanKey] = $cleanVal;
                    $lowerRow[strtolower($cleanKey)] = $cleanVal;
                }

                $router_user = isset($row['user']) && $row['user'] !== '' ? (string) $row['user'] : null;
                $router_password = isset($row['password']) && $row['password'] !== '' ? (string) $row['password'] : null;
                $router_profile = isset($row['profile']) && $row['profile'] !== '' ? (string) $row['profile'] : null;
                $router_nas = isset($row['nas']) && $row['nas'] !== '' ? (string) $row['nas'] : null;
                $tgl_aktivasi = $row['Tanggal Aktivasi'] ?? null;
                $tgl_bayar = $row['Tanggal Pembayaran'] ?? null;
                $name = isset($row['name']) && $row['name'] !== '' ? (string) $row['name'] : null;
                $phone = isset($row['phone']) && $row['phone'] !== '' ? (string) $row['phone'] : null;
                $address = isset($row['address']) && $row['address'] !== '' ? (string) $row['address'] : null;
                $rawStatus = $lowerRow['status'] ?? $lowerRow['status akun'] ?? $lowerRow['status layanan'] ?? null;
                $status = $this->normalizeImportStatus($rawStatus, $defaultStatus);

                if (empty($name) && empty($router_user)) {
                    return;
                }

                // O(1) duplicate check by router_user or name
                $routerKey = $router_user !== null ? strtolower($router_user) : null;
                $nameKey = $name !== null ? strtolower($name) : null;

                if (($routerKey !== null && isset($existingRouterUsers[$routerKey]))
                    || ($nameKey !== null && isset($existingNames[$nameKey]))) {
                    $duplikat++;
                    $namaDuplikat[] = $name ?: $router_user;
                    return;
                }

                // Generate guaranteed-unique dummy email
                $cleanName = preg_replace('/[^a-zA-Z0-9]/', '', strtolower((string) ($name ?: 'pelanggan'))) ?: 'pelanggan';
                $baseLocal = $router_user !== null
                    ? (preg_replace('/[^a-zA-Z0-9._-]/', '', strtolower($router_user)) ?: $cleanName)
                    : $cleanName;
                $email = $baseLocal . '@client.com';
                $suffix = 1;
                while (isset($existingEmails[strtolower($email)])) {
                    $email = $baseLocal . $suffix . '@client.com';
                    $suffix++;
                }

                // Parse Tanggal Aktivasi
                if ($tgl_aktivasi instanceof \DateTimeInterface) {
                    $tgl_aktivasi = $tgl_aktivasi->format('Y-m-d');
                } elseif (is_string($tgl_aktivasi) && $tgl_aktivasi !== '') {
                    try {
                        $tgl_aktivasi = Carbon::parse(str_replace('/', '-', $tgl_aktivasi))->format('Y-m-d');
                    } catch (\Throwable $e) {
                        $tgl_aktivasi = null;
                    }
                } else {
                    $tgl_aktivasi = null;
                }

                // Parse Tanggal Pembayaran
                $tagihan_val = null;
                if (is_numeric($tgl_bayar)) {
                    $day = max(1, min((int) $tgl_bayar, $today->daysInMonth));
                    $tagihan_val = $today->copy()->setDay($day)->format('Y-m-d');
                } elseif ($tgl_bayar instanceof \DateTimeInterface) {
                    $tagihan_val = $tgl_bayar->format('Y-m-d');
                } elseif (is_string($tgl_bayar) && $tgl_bayar !== '') {
                    try {
                        $tagihan_val = Carbon::parse(str_replace('/', '-', $tgl_bayar))->format('Y-m-d');
                    } catch (\Throwable $e) {
                        $tagihan_val = null;
                    }
                }

                if ($routerKey !== null) {
                    $existingRouterUsers[$routerKey] = true;
                }
                if ($nameKey !== null) {
                    $existingNames[$nameKey] = true;
                }
                $existingEmails[strtolower($email)] = true;

                $batch[] = [
                    'name' => $name ?: 'No Name',
                    'email' => $email,
                    'phone' => $phone,
                    'address' => $address,
                    'router_user' => $router_user,
                    'router_password' => $router_password,
                    'router_profile' => $router_profile,
                    'router_nas' => $router_nas,
                    'activation_date' => $tgl_aktivasi,
                    'tanggal_tagihan' => $tagihan_val,
                    'password' => $defaultPasswordHash,
                    'role' => 'client',
                    'status' => $status,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $berhasil++;

                if (count($batch) >= 200) {
                    $flushBatch();
                }
            });

            $flushBatch();
        });

        $pesan = "Import selesai. {$berhasil} data berhasil ditambahkan.";

        if ($duplikat > 0) {
            $namaDouble = implode(', ', array_slice($namaDuplikat, 0, 5));
            $more = count($namaDuplikat) > 5 ? ' dan ' . (count($namaDuplikat) - 5) . ' lainnya' : '';
            $pesan .= " {$duplikat} data dilewati karena duplikat: {$namaDouble}{$more}.";
        }

        return back()->with('success', $pesan);
    }

    private function normalizeImportStatus(mixed $rawStatus, string $defaultStatus = 'aktif'): string
    {
        if ($rawStatus === null) {
            return $defaultStatus;
        }

        $normalized = strtolower(trim((string) $rawStatus));
        if ($normalized === '') {
            return $defaultStatus;
        }

        $isolatedAliases = [
            'diisolir',
            'isolir',
            'terisolir',
            'terminate',
            'terminated',
            'putus',
            'berhenti',
            'stop',
            'nonaktif',
            'non-aktif',
            'non aktif',
            'tidak aktif',
            'inactive',
            'disabled',
            'disable',
            'suspend',
            'suspended',
            'blokir',
            'diblokir',
            'off',
            '0',
        ];

        if (in_array($normalized, $isolatedAliases, true)) {
            return 'diisolir';
        }

        $activeAliases = [
            'aktif',
            'active',
            'enabled',
            'enable',
            'on',
            '1',
        ];

        if (in_array($normalized, $activeAliases, true)) {
            return 'aktif';
        }

        return $defaultStatus;
    }
}