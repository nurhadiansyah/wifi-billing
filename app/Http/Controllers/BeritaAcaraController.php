<?php

namespace App\Http\Controllers;

use App\Models\BeritaAcara;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BeritaAcaraController extends Controller
{
    /**
     * Display the form and list of recent documents.
     */
    public function index()
    {
        $recentDocs = BeritaAcara::latest()->take(15)->get();

        // Default Indonesian dates for today
        $days = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $today = now();
        $currentDay = $days[$today->format('l')] ?? 'Senin';
        $currentDate = $today->format('d');
        $currentMonth = $months[(int)$today->format('m')] ?? 'Oktober';
        $currentYear = $today->format('Y');

        return view('berita-acara.index', compact('recentDocs', 'currentDay', 'currentDate', 'currentMonth', 'currentYear'));
    }

    /**
     * Generate PDF on the fly or save & generate.
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'nomor_dokumen' => 'nullable|string|max:255',
            'tipe_pekerjaan' => 'nullable|array',
            'hari' => 'nullable|string|max:50',
            'tanggal' => 'nullable|string|max:50',
            'bulan' => 'nullable|string|max:50',
            'tahun' => 'nullable|string|max:50',
            'pelanggan_instansi' => 'nullable|string|max:255',
            'pelanggan_diwakili' => 'nullable|string|max:255',
            'pelanggan_nama' => 'nullable|string|max:255',
            'pelanggan_jabatan' => 'nullable|string|max:255',
            'pelanggan_alamat' => 'nullable|string',
            'iforte_nama' => 'nullable|string|max:255',
            'iforte_jabatan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'ttd_pelanggan' => 'nullable|string',
            'ttd_iforte' => 'nullable|string',
            'save_to_db' => 'nullable|boolean',
            'action_type' => 'nullable|string', // 'download' or 'preview'
        ]);

        // Auto save to database if requested or checked
        if ($request->boolean('save_to_db', true)) {
            $record = BeritaAcara::create($validated);
        }

        $pdf = $this->buildPdf($validated);

        $filename = 'Berita-Acara-' . Str::slug($request->input('pelanggan_instansi', 'iForte') ?: 'iForte') . '-' . date('Ymd-His') . '.pdf';

        if ($request->input('action_type') === 'preview') {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    /**
     * Download PDF from saved record.
     */
    public function downloadRecord($id)
    {
        $doc = BeritaAcara::findOrFail($id);
        $pdf = $this->buildPdf($doc->toArray());
        $filename = 'Berita-Acara-' . Str::slug($doc->pelanggan_instansi ?: 'iForte') . '-' . $doc->created_at->format('Ymd') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Preview PDF from saved record.
     */
    public function previewRecord($id)
    {
        $doc = BeritaAcara::findOrFail($id);
        $pdf = $this->buildPdf($doc->toArray());
        $filename = 'Berita-Acara-' . Str::slug($doc->pelanggan_instansi ?: 'iForte') . '-' . $doc->created_at->format('Ymd') . '.pdf';

        return $pdf->stream($filename);
    }

    /**
     * Delete saved record.
     */
    public function destroy($id)
    {
        $doc = BeritaAcara::findOrFail($id);
        $doc->delete();

        return redirect()->route('berita-acara.index')->with('success', 'Berita Acara berhasil dihapus dari riwayat.');
    }

    /**
     * Internal helper to build DomPDF instance.
     */
    protected function buildPdf(array $data)
    {
        $defaults = [
            'nomor_dokumen' => '',
            'tipe_pekerjaan' => [],
            'hari' => '',
            'tanggal' => '',
            'bulan' => '',
            'tahun' => '',
            'pelanggan_instansi' => '',
            'pelanggan_diwakili' => '',
            'pelanggan_nama' => '',
            'pelanggan_jabatan' => '',
            'pelanggan_alamat' => '',
            'iforte_nama' => '',
            'iforte_jabatan' => '',
            'keterangan' => '',
            'ttd_pelanggan' => '',
            'ttd_iforte' => '',
        ];
        $data = array_merge($defaults, $data);

        // Load logo as base64 for reliable rendering in DomPDF
        $logoJpg = public_path('images/iforte-logo.jpg');
        $logoPng = public_path('images/iforte-logo.png');

        if (file_exists($logoJpg)) {
            $data['logoBase64'] = base64_encode(file_get_contents($logoJpg));
        } elseif (file_exists($logoPng)) {
            $data['logoBase64'] = base64_encode(file_get_contents($logoPng));
        } else {
            $data['logoBase64'] = null;
        }

        $pdf = Pdf::loadView('pdf.berita-acara', $data);
        $pdf->setPaper('a4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'Times-Roman',
        ]);

        return $pdf;
    }
}
