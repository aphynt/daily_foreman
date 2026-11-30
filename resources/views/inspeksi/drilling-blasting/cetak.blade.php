<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Inspeksi Kegiatan Drilling &amp; Blasting</title>
<style>
    @page {
        size: A4 portrait;
        margin: 6mm;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        color: #111;
        font-family: Arial, sans-serif;
        font-size: 10.5px;
        line-height: 1.2;
    }

    .container {
        width: 100%;
    }

    h1 {
        margin: 7px 0 8px;
        font-size: 16px;
        line-height: 1.15;
        text-align: center;
    }

    hr {
        margin: 4px 0;
        border: 0;
        border-top: 1px solid #000;
    }

    table {
        width: 100%;
        margin-bottom: 4px;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 3px 5px;
        border: 1px solid #000;
        vertical-align: middle;
    }

    th {
        background: #d0cece;
        font-weight: bold;
        text-align: center;
    }

    .header-table {
        margin-top: 0;
    }

    .header-table td {
        border: 0;
    }

    .header-logo {
        padding: 0;
        text-align: left;
    }

    .document-code {
        text-align: right;
    }

    .meta-table {
        margin: 5px 0;
        table-layout: fixed;
    }

    .meta-table th,
    .meta-table td {
        padding: 4px 5px;
    }

    .meta-table th {
        width: 13%;
        text-align: left;
        white-space: nowrap;
    }

    .meta-table td {
        width: 37%;
    }

    .inspection-table {
        width: 100%;
        table-layout: fixed;
        font-size: 9.8px;
    }

    .inspection-table th,
    .inspection-table td {
        padding: 3px 5px;
        border: 1px solid #333;
        line-height: 1.18;
        overflow-wrap: break-word;
    }

    .inspection-table th {
        background: #d9e2ef;
    }

    .inspection-table thead {
        display: table-header-group;
    }

    .inspection-table tbody tr {
        break-inside: avoid;
        page-break-inside: avoid;
    }

    .section-row {
        background: #e9ecef;
        font-weight: bold;
    }

    .section-row td {
        padding: 4px 5px;
    }

    .detail-table {
        table-layout: fixed;
        font-size: 9.8px;
    }

    .detail-table td {
        padding: 3px 5px;
    }

    .detail-label {
        width: 25%;
    }

    .detail-value {
        width: 75%;
    }

    .notes-table td {
        height: 10mm;
        vertical-align: top;
    }


    .documentation-section {
        margin-top: 7px;
        page-break-inside: avoid;
        break-inside: avoid;
    }

    .documentation-table {
        table-layout: fixed;
        margin-top: 4px;
    }

    .documentation-table td {
        width: 50%;
        padding: 5px;
        text-align: center;
        vertical-align: top;
    }

    .documentation-image {
        display: block;
        width: 100%;
        height: 82mm;
        object-fit: contain;
        margin: 0 auto 4px;
    }

    .documentation-caption {
        font-weight: bold;
        text-align: center;
    }

    .documentation-empty {
        height: 82mm;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #666;
        border: 1px dashed #999;
    }

    .signature-table {
        margin-top: 6px;
        page-break-inside: avoid;
    }

    .signature-table td {
        height: 6mm;
        text-align: center;
    }

    .signature-space {
        height: 12mm !important;
    }

    .signature-name {
        font-weight: bold;
    }

    .distribution {
        margin-top: 5px;
        font-size: 9px;
        line-height: 1.2;
    }

    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    .print-actions {
        max-width: 280mm;
        margin: 8px auto;
        text-align: right;
    }

    .print-actions button {
        padding: 7px 14px;
        border: 0;
        border-radius: 3px;
        background: #1d4e78;
        color: #fff;
        cursor: pointer;
    }


    @media print {
        .print-actions {
            display: none;
        }

        .container {
            width: 100%;
        }
    }
</style>
</head>
<body>
<div class="print-actions"><button type="button" onclick="window.print()">Cetak Formulir</button></div>
<div class="container">
    <table class="header-table">
        <thead>
            <tr>
                <td class="header-logo"><img src="{{ asset('dashboard/assets/images/logo-full.png') }}" style="width: 220px;" alt="Logo"></td>                
                <td colspan="4" class="document-code">FM-ENG-DB-19/02/25/11/26</td>
            </tr>
        </thead>
    </table>
    <hr>
    <h1>INSPEKSI KEGIATAN DRILLING &amp; BLASTING</h1>

    <table class="meta-table">
        <tr>
            <th>Tanggal</th>
            <td>: {{ !empty($sp->tanggal) ? \Carbon\Carbon::parse($sp->tanggal)->locale('id')->isoFormat('dddd, D MMMM YYYY') : '-' }}</td>
            <th>Waktu</th>
            <td>: {{ $sp->waktu ?: '-' }} Wita</td>
        </tr>
        <tr>
            <th>Lokasi</th>
            <td>: {{ $sp->lokasi ?: '-' }}</td>
            <th>Cuaca</th>
            <td>: {{ $sp->cuaca ?: '-' }}</td>
        </tr>
        <tr>
            <th>Pit</th>
            <td>: {{ $sp->pit ?: '-' }}</td>
            <th>Inspektor</th>
            <td>: {{ $sp->nama_inspektor1 ?? $sp->inspektor1 ?? '-' }}{{ !empty($sp->nama_inspektor2) || !empty($sp->inspektor2) ? ', '.($sp->nama_inspektor2 ?? $sp->inspektor2) : '' }}{{ !empty($sp->nama_inspektor3) || !empty($sp->inspektor3) ? ', '.($sp->nama_inspektor3 ?? $sp->inspektor3) : '' }}{{ !empty($sp->nama_inspektor4) || !empty($sp->inspektor4) ? ', '.($sp->nama_inspektor4 ?? $sp->inspektor4) : '' }}</td>
        </tr>
    </table>

    <table class="inspection-table">
        <thead>
            <tr>
                <th style="width:6%">No</th>
                <th style="width:43%">Deskripsi Pemeriksaan</th>
                <th style="width:21%">Pilihan / Parameter</th>
                <th style="width:30%">Hasil Inspeksi</th>
            </tr>
        </thead>
        <tbody>
            <tr class="section-row"><td class="text-center">A</td><td colspan="3">Inspeksi Keadaan Lokasi Blasting</td></tr>
            <tr><td class="text-center">1</td><td>Kondisi Lokasi Blasting</td><td>Kering, Berair/Genangan, Berlumpur, Datar, Miring, Bergelombang, Berdebu, Tidak Berdebu</td><td>{{ is_array($sp->kondisi_lokasi ?? null) ? implode(', ', $sp->kondisi_lokasi) : ($sp->kondisi_lokasi ?? '-') }}</td></tr>
            <tr><td class="text-center">2</td><td>Tanggul</td><td>1M / &lt;1M</td><td>{{ $sp->tanggul ?: '-' }}</td></tr>
            <tr><td class="text-center">3</td><td>Sign Drilling/Blasting</td><td>Ada / Tidak Ada</td><td>{{ $sp->sign_drilling_blasting ?: '-' }}</td></tr>
            <tr><td class="text-center">4</td><td>Safety Line Pintu Masuk</td><td>Ada / Tidak Ada</td><td>{{ $sp->safety_line ?: '-' }}</td></tr>
            <tr><td class="text-center">5</td><td>Lokasi Dekat Slope</td><td>Ya / Tidak</td><td>{{ $sp->dekat_slope ?: '-' }}</td></tr>
            <tr><td class="text-center">6</td><td>Lokasi Dekat Batubara</td><td>Ya / Tidak</td><td>{{ $sp->dekat_batubara ?: '-' }}</td></tr>

            <tr class="section-row"><td class="text-center">B</td><td colspan="3">Inspeksi Geometri Pengeboran</td></tr>
            @foreach([['1','Burden (B)','burden','M'],['2','Spacing (S)','spacing','M'],['3','Kedalaman (L)','kedalaman','M'],['4','Jumlah Lubang','jumlah_lubang',''],['5','Kondisi Lubang','kondisi_lubang',''],['6','Jarak Row Pertama dari Slope','jarak_slope',''],['7','Jarak Row Pertama dari Batubara','jarak_batubara','']] as [$no,$label,$field,$unit])
                <tr><td class="text-center">{{ $no }}</td><td>{{ $label }}</td><td>{{ $unit ?: '-' }}</td><td>{{ $sp->$field !== null && $sp->$field !== '' ? $sp->$field.' '.$unit : '-' }}</td></tr>
            @endforeach

            <tr class="section-row"><td class="text-center">C</td><td colspan="3">Inspeksi Proses Charging</td></tr>
            @foreach([['1','Jenis Bahan Peledak','jenis_handak',''],['2','Kedalaman Isian Handak','kedalaman_isian','M'],['3','Tinggi Stemming','tinggi_stemming','M'],['4','Waktu Charging per Hole','waktu_charging_per_hole','Sec'],['5','Manuver MPU Charging to Hole','manuver_mpu','Sec'],['6','Total Waktu Charging','total_waktu_charging','Min'],['7','Waktu Kedatangan MPU/EDU','waktu_kedatangan_mpu','Wita']] as [$no,$label,$field,$unit])
                <tr><td class="text-center">{{ $no }}</td><td>{{ $label }}</td><td>{{ $unit ?: '-' }}</td><td>{{ $sp->$field !== null && $sp->$field !== '' ? $sp->$field.' '.$unit : '-' }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <table class="detail-table">
        <tr><th colspan="2">Keterangan Lokasi Blasting</th></tr>
        <tr><td colspan="2">{{ $sp->keterangan_lokasi ?: '-' }}</td></tr>
        <tr><th colspan="2">Standar Parameter</th></tr>
        <tr><td class="detail-label">Geometri</td><td>ANFO: 7 x 8 x 8 | Emulsion: 8 x 9 x 8</td></tr>
        <tr><td class="detail-label">Distance</td><td>Hole to Slope: 16 x 6 M | Hole to Coal: 6 x 6 M</td></tr>
        <tr><td class="detail-label">Stemming</td><td>3.5 - 4.0 M (ANFO) | 4.25 - 4.5 M (Emulsion)</td></tr>
        <tr><td class="detail-label">Timing</td><td>Waktu Kedatangan: 09.30 Wita</td></tr>
    </table>

    <table class="notes-table">
        <tr><th>Temuan Inspeksi</th></tr>
        <tr><td>{{ $sp->temuan_inspeksi ?: '' }}</td></tr>
    </table>


    @if(!empty($sp->dokumentasi_1) || !empty($sp->dokumentasi_2))
        <div class="documentation-section">
            <table class="documentation-table">
                <tr>
                    <th colspan="2">Dokumentasi / Evidence</th>
                </tr>
                <tr>
                    <td>
                        @if(!empty($sp->dokumentasi_1))
                            <img class="documentation-image" src="{{ $sp->dokumentasi_1 }}" alt="Dokumentasi 1">
                        @else
                            <div class="documentation-empty">Tidak ada foto</div>
                        @endif
                        <div class="documentation-caption">Dokumentasi / Evidence 1</div>
                    </td>
                    <td>
                        @if(!empty($sp->dokumentasi_2))
                            <img class="documentation-image" src="{{ $sp->dokumentasi_2 }}" alt="Dokumentasi 2">
                        @else
                            <div class="documentation-empty">Tidak ada foto</div>
                        @endif
                        <div class="documentation-caption">Dokumentasi / Evidence 2</div>
                    </td>
                </tr>
            </table>
        </div>
    @endif

    <table class="signature-table">
        <tr><th style="width:50%">Dibuat Oleh,</th><th style="width:50%">Diperiksa Oleh,</th></tr>
        <tr><td class="signature-space"></td><td class="signature-space"></td></tr>
        <tr><td class="signature-name">Tim Inspeksi</td><td class="signature-name">Hendrik P.S</td></tr>
        <tr><td></td><td>Sect. Head Drill &amp; Blast</td></tr>
    </table>

    <div class="distribution">
        <strong>Tembusan hasil inspeksi:</strong><br>
        1. {{ $sp->tembusan1 ?: '' }}<br>
        2. {{ $sp->tembusan2 ?: '' }}
    </div>
</div>
<script>window.addEventListener('load',function(){window.print()})</script>
</body>
</html>