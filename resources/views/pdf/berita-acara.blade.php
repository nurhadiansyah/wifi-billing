<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta charset="UTF-8">
    <title>Berita Acara - PT. iForte Global Internet</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm 18mm 12mm 18mm;
        }

        * {
            box-sizing: border-box;
            -webkit-box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10.5pt;
            line-height: 1.35;
            color: #000;
            margin: 0;
            padding: 0;
            background-color: #fff;
        }

        /* Header Table */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .header-table td {
            vertical-align: top;
            padding: 0;
        }

        .logo-cell {
            width: 48%;
            text-align: left;
        }

        .logo-img {
            max-width: 170px;
            height: auto;
            display: block;
        }

        .company-info {
            width: 52%;
            text-align: right;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8pt;
            line-height: 1.2;
            color: #111;
        }

        .company-name {
            font-weight: bold;
            font-size: 8.5pt;
            letter-spacing: 0.2px;
        }

        /* Document Title */
        .title-container {
            text-align: center;
            margin: 10px 0 12px 0;
        }

        .doc-title {
            font-family: 'Times New Roman', Times, serif;
            font-size: 17pt;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin: 0;
            padding: 0;
            text-transform: uppercase;
        }

        /* Checkboxes section */
        .checkbox-container {
            width: 100%;
            text-align: center;
            margin-bottom: 14px;
        }

        .checkbox-table {
            margin: 0 auto;
            border-collapse: collapse;
        }

        .checkbox-table td {
            padding: 0 14px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9.5pt;
            font-weight: bold;
            vertical-align: middle;
        }

        .checkbox-box {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 1.2px solid #000;
            margin-right: 6px;
            text-align: center;
            line-height: 14px;
            font-size: 11pt;
            font-weight: bold;
            vertical-align: middle;
            font-family: 'DejaVu Sans', sans-serif;
        }

        /* Content Paragraphs & Lists */
        .intro-text {
            text-align: justify;
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .dotted-span {
            display: inline-block;
            border-bottom: 1px dotted #222;
            padding: 0 4px;
            min-height: 13px;
            font-weight: 600;
        }

        /* Parties Info Tables */
        .party-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2px;
        }

        .party-table td {
            padding: 1.5px 0;
            vertical-align: top;
            font-size: 10.5pt;
            line-height: 1.35;
        }

        .col-prefix {
            width: 20px;
            font-weight: normal;
        }

        .col-label {
            width: 155px;
        }

        .col-sep {
            width: 14px;
            text-align: center;
        }

        .col-value {
            border-bottom: 1px dotted #222;
            padding-bottom: 1px;
            font-weight: 600;
        }

        .col-value-empty {
            border-bottom: 1px dotted #222;
            color: transparent;
        }

        .party-note {
            margin-left: 20px;
            margin-top: 2px;
            margin-bottom: 8px;
            font-size: 10.5pt;
            font-weight: normal;
        }

        /* Statement of work */
        .statement-header {
            margin-top: 8px;
            margin-bottom: 5px;
            text-align: justify;
            line-height: 1.35;
        }

        .statement-lines {
            margin-top: 2px;
            margin-bottom: 10px;
            width: 100%;
        }

        .statement-line {
            width: 100%;
            min-height: 19px;
            border-bottom: 1px dotted #222;
            padding: 1px 2px;
            font-size: 10pt;
            line-height: 16px;
            word-wrap: break-word;
        }

        .statement-line-empty {
            height: 19px;
            border-bottom: 1px dotted #222;
        }

        .closing-text {
            text-align: justify;
            margin-top: 8px;
            margin-bottom: 14px;
            line-height: 1.35;
        }

        /* Signatures */
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .signature-table td {
            width: 50%;
            vertical-align: top;
            padding: 0 10px;
        }

        .signature-title {
            font-weight: bold;
            font-size: 11pt;
            margin-bottom: 2px;
        }

        .signature-pad-space {
            height: 52px;
            position: relative;
        }

        .signature-img {
            max-height: 48px;
            max-width: 170px;
            display: block;
        }

        .sig-meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .sig-meta-table td {
            padding: 1.5px 0;
            vertical-align: top;
            font-size: 10.5pt;
        }

        .sig-meta-label {
            width: 58px;
            font-weight: bold;
            white-space: nowrap;
        }

        .sig-meta-val {
            border-bottom: 1px dotted #222;
            font-weight: 600;
            padding-left: 5px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                @if(!empty($logoBase64))
                    <img class="logo-img" src="data:image/jpeg;base64,{{ $logoBase64 }}" alt="iFORTE Logo">
                @elseif(file_exists(public_path('images/iforte-logo.jpg')))
                    <img class="logo-img" src="{{ public_path('images/iforte-logo.jpg') }}" alt="iFORTE Logo">
                @endif
            </td>
            <td class="company-info">
                <div class="company-name">PT. iFORTE GLOBAL INTERNET</div>
                <div>MENARA BCA - 41<sup>st</sup> Floor</div>
                <div>Jl. MH. Thamrin No. 1</div>
                <div>Jakarta 10310</div>
                <div>Tel. (021) 2358 6320</div>
                <div>Fax. (021) 2358 6321</div>
            </td>
        </tr>
    </table>

    <!-- Document Title -->
    <div class="title-container">
        <h1 class="doc-title">BERITA ACARA</h1>
    </div>

    <!-- Checkboxes -->
    <div class="checkbox-container">
        @php
            $selectedTypes = is_array($tipe_pekerjaan ?? null) ? $tipe_pekerjaan : [$tipe_pekerjaan ?? ''];
            $isInstallation = in_array('installation', $selectedTypes) || in_array('installaltion', $selectedTypes);
            $isMaintenance = in_array('maintenance', $selectedTypes);
            $isTechnicalVisit = in_array('technical_visit', $selectedTypes);
        @endphp
        <table class="checkbox-table">
            <tr>
                <td>
                    <span class="checkbox-box">{!! $isInstallation ? '&#10003;' : '&nbsp;' !!}</span>
                    <span>Installaltion</span>
                </td>
                <td>
                    <span class="checkbox-box">{!! $isMaintenance ? '&#10003;' : '&nbsp;' !!}</span>
                    <span>Maintenance</span>
                </td>
                <td>
                    <span class="checkbox-box">{!! $isTechnicalVisit ? '&#10003;' : '&nbsp;' !!}</span>
                    <span>Technical Visit</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Date sentence -->
    <div class="intro-text">
        Pada hari ini
        <span class="dotted-span" style="min-width: 110px;">{{ $hari ?: '................................' }}</span>,
        tanggal
        <span class="dotted-span" style="min-width: 90px;">{{ $tanggal ?: '........................' }}</span>,
        bulan
        <span class="dotted-span" style="min-width: 100px;">{{ $bulan ?: '........................' }}</span>,
        tahun
        <span class="dotted-span" style="min-width: 80px;">{{ $tahun ?: '....................' }}</span> .
        <br>
        Yang bertanda tangan dibawah ini:
    </div>

    <!-- Party I: Pelanggan -->
    <table class="party-table">
        <tr>
            <td class="col-prefix">I.</td>
            <td class="col-label">Pelanggan</td>
            <td class="col-sep">:</td>
            <td class="col-value">{{ $pelanggan_instansi ?: '' }}</td>
        </tr>
        <tr>
            <td class="col-prefix"></td>
            <td class="col-label">Yang diwakili oleh</td>
            <td class="col-sep">:</td>
            <td class="col-value">{{ $pelanggan_diwakili ?: '' }}</td>
        </tr>
        <tr>
            <td class="col-prefix"></td>
            <td class="col-label">Nama</td>
            <td class="col-sep">:</td>
            <td class="col-value">{{ $pelanggan_nama ?: '' }}</td>
        </tr>
        <tr>
            <td class="col-prefix"></td>
            <td class="col-label">Jabatan</td>
            <td class="col-sep">:</td>
            <td class="col-value">{{ $pelanggan_jabatan ?: '' }}</td>
        </tr>
        @php
            $alamatLines = [];
            if (!empty($pelanggan_alamat)) {
                $lines = explode("\n", str_replace("\r", "", $pelanggan_alamat));
                foreach ($lines as $l) {
                    $l = trim($l);
                    if ($l !== '') {
                        $alamatLines[] = $l;
                    }
                }
            }
            if (empty($alamatLines)) {
                $alamatLines = [''];
            }
        @endphp
        <tr>
            <td class="col-prefix"></td>
            <td class="col-label">Alamat</td>
            <td class="col-sep">:</td>
            <td class="col-value">{{ $alamatLines[0] ?? '' }}</td>
        </tr>
        @if(isset($alamatLines[1]))
        <tr>
            <td class="col-prefix"></td>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-value">{{ $alamatLines[1] }}</td>
        </tr>
        @else
        <tr>
            <td class="col-prefix"></td>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-value col-value-empty">&nbsp;</td>
        </tr>
        @endif
    </table>
    <div class="party-note">Dalam hal ini disebut <strong>PIHAK PERTAMA</strong></div>

    <!-- Party II: PT. iFORTE GLOBAL INTERNET -->
    <table class="party-table" style="margin-top: 6px;">
        <tr>
            <td class="col-prefix">II.</td>
            <td colspan="3" style="font-weight: bold;">PT.iFORTE GLOBAL INTERNET</td>
        </tr>
        <tr>
            <td class="col-prefix"></td>
            <td class="col-label">Nama</td>
            <td class="col-sep">:</td>
            <td class="col-value">{{ $iforte_nama ?: '' }}</td>
        </tr>
        <tr>
            <td class="col-prefix"></td>
            <td class="col-label">Jabatan</td>
            <td class="col-sep">:</td>
            <td class="col-value">{{ $iforte_jabatan ?: '' }}</td>
        </tr>
    </table>
    <div class="party-note">Dalam hal ini disebut <strong>PIHAK KEDUA</strong></div>

    <!-- Statement of Work -->
    <div class="statement-header">
        Dengan ini menyatakan bahwa PIHAK KEDUA telah melakukan instalasi & aktifasi / maintenance / technical visit jaringan dengan keterangan sebagai berikut :
    </div>

    @php
        $ketLines = [];
        if (!empty($keterangan)) {
            $rawLines = explode("\n", str_replace("\r", "", $keterangan));
            foreach ($rawLines as $rl) {
                $rl = trim($rl);
                if ($rl !== '') {
                    $ketLines[] = $rl;
                }
            }
        }
        // Exactly 5 dotted lines as in template
        $totalLines = 5;
    @endphp

    <div class="statement-lines">
        @for($i = 0; $i < $totalLines; $i++)
            @if(isset($ketLines[$i]))
                <div class="statement-line">{{ $ketLines[$i] }}</div>
            @else
                <div class="statement-line-empty"></div>
            @endif
        @endfor
    </div>

    <!-- Closing Statement -->
    <div class="closing-text">
        Dan telah dinyatakan dapat beroperasi dengan baik pada tanggal tersebut diatas. Demikianlah berita acara ini dibuat dan ditanda tangani bersama untuk dipergunakan sebagaimana semestinya.
    </div>

    <!-- Signatures Section -->
    <table class="signature-table">
        <tr>
            <td>
                <div class="signature-title">Pelanggan</div>
                <div class="signature-pad-space">
                    @if(!empty($ttd_pelanggan))
                        <img class="signature-img" src="{{ $ttd_pelanggan }}" alt="Tanda Tangan Pelanggan">
                    @endif
                </div>
                <table class="sig-meta-table">
                    <tr>
                        <td class="sig-meta-label">Nama &nbsp;&nbsp;&nbsp;:</td>
                        <td class="sig-meta-val">{{ $pelanggan_nama ?: '' }}</td>
                    </tr>
                    <tr>
                        <td class="sig-meta-label">Jabatan :</td>
                        <td class="sig-meta-val">{{ $pelanggan_jabatan ?: '' }}</td>
                    </tr>
                </table>
            </td>
            <td>
                <div class="signature-title">PT. iForte Global Internet</div>
                <div class="signature-pad-space">
                    @if(!empty($ttd_iforte))
                        <img class="signature-img" src="{{ $ttd_iforte }}" alt="Tanda Tangan iForte">
                    @endif
                </div>
                <table class="sig-meta-table">
                    <tr>
                        <td class="sig-meta-label">Nama &nbsp;&nbsp;&nbsp;:</td>
                        <td class="sig-meta-val">{{ $iforte_nama ?: '' }}</td>
                    </tr>
                    <tr>
                        <td class="sig-meta-label">Jabatan :</td>
                        <td class="sig-meta-val">{{ $iforte_jabatan ?: '' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

</body>
</html>
