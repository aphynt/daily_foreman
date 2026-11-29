<!DOCTYPE html>
<html lang="id">
@php
    use Carbon\Carbon;
    use Illuminate\Support\Str;

    $report = $sp;
    $resolvePhoto = function ($path) {
        if (empty($path)) return null;
        if (Str::startsWith($path, ['http://', 'https://'])) return $path;
        if (Str::startsWith($path, '/storage/')) return asset(ltrim($path, '/'));
        if (Str::startsWith($path, 'storage/')) return asset($path);
        return asset('storage/' . ltrim($path, '/'));
    };
    $foto1 = $resolvePhoto(data_get($report, 'dokumentasi_1'));
    $foto2 = $resolvePhoto(data_get($report, 'dokumentasi_2'));
@endphp
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAFTAR PERIKSA INSPEKSI AREA OFFICE / PERKANTORAN</title>
    <style>
        @page { size: A4 partrait; margin: 8mm; }
        body { font-family: Arial, sans-serif; line-height: 1.3; font-size: 10px; margin: 0; color: #000; }
        .container { width: 100%; }
        .header { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        .header td { border: 0; padding: 0; vertical-align: middle; }
        .header .code { text-align: right; font-size: 11px; }
        h1 { text-align: center; font-size: 16px; margin: 8px 0 10px; }
        table { width: 100%; border-collapse: collapse; }
        .meta-table { table-layout: fixed; margin: 6px 0 10px; }
        .meta-table td { border: 0; padding: 3px 5px; vertical-align: top; }
        .meta-table .label { font-weight: bold; width: 13%; white-space: nowrap; }
        .inspection-table { table-layout: fixed; font-size: 9px; }
        .inspection-table th, .inspection-table td { border: 1px solid #333; padding: 4px 5px; line-height: 1.25; vertical-align: middle; overflow-wrap: break-word; }
        .inspection-table th { background: #d9e2ef; text-align: center; font-weight: bold; }
        .inspection-table td.center { text-align: center; }
        .inspection-table thead { display: table-header-group; }
        .inspection-table tr { break-inside: avoid; page-break-inside: avoid; }
        .section-row { background: #e9ecef; font-weight: bold; break-after: avoid; page-break-after: avoid; }
        .section-row td { padding: 5px; }
        .notes { margin-top: 10px; }
        .photo-page { page-break-before: always; break-before: page; }
        .photo-title { text-align: center; font-size: 18px; font-weight: bold; margin: 12px 0; }
        .photo-meta { margin-bottom: 16px; }
        .photo-meta td { border: 0; padding: 3px 5px; }
        .photo-grid { display: flex; gap: 12px; width: 100%; }
        .photo-item { width: 50%; text-align: center; border: 1px solid #000; padding: 8px; box-sizing: border-box; }
        .photo-item img { display: block; width: 100%; height: 330px; object-fit: contain; margin: 8px auto 0; }
        .photo-empty { height: 330px; display: flex; align-items: center; justify-content: center; color: #666; }
        .signature-table { margin-top: 12px; font-size: 9px; }
        .signature-table th, .signature-table td { border: 1px solid #333; padding: 4px; }
        .signature-table th { background: #d9e2ef; text-align: center; }
        .signature-table img { max-width: 70px; max-height: 55px; object-fit: contain; }
        @media print { .photo-page { page-break-before: always; } }
    </style>
</head>
<body>
    <div class="container">
        <table class="header"><tr>
            <td><img src="{{ asset('dashboard/assets/images/logo-full.png') }}" style="width: 220px;" alt="Logo"></td>
            <td class="code">FM-SE-03/01/23/09/26</td>
        </tr></table>
        <hr>
        <h1>DAFTAR PERIKSA INSPEKSI AREA OFFICE / PERKANTORAN</h1>
        <table class="meta-table">
            <tr>
                <td class="label">Tanggal</td><td>: {{ !empty($sp->tanggal_inspeksi) ? Carbon::parse($sp->tanggal_inspeksi)->locale('id')->isoFormat('dddd, D MMMM YYYY') : '-' }}</td>
                <td class="label">Nama Lokasi</td><td>: {{ $sp->nama_lokasi ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Lokasi Pit</td><td>: {{ $sp->pit ?? '-' }}</td>
                <td class="label">Penanggung Jawab Area</td><td>: {{ $sp->nik_penanggungjawab ?? '-' }} | {{ $sp->nama_penanggungjawab ?? '-' }}</td>
            </tr>
        </table>
        <table class="inspection-table">
            <thead><tr>
                <th rowspan="2" style="width:4%">No</th>
                <th rowspan="2" style="width:39%">Point Yang Diperiksa</th>
                <th colspan="3" style="width:12%">Cek</th>
                <th rowspan="2" style="width:28%">Tindak Lanjut Perbaikan</th>
                <th rowspan="2" style="width:17%">Due Date</th>
            </tr><tr><th>Ya</th><th>Tidak</th><th>N/A</th></tr></thead>
            <tbody>
                <tr class="section-row"><td class="center">A</td><td colspan="6"><strong>ADMINISTRASI &amp; KESIAPAN K3L</strong></td></tr>
                <tr>
                    <td class="center">1</td>
                    <td>Terdapat papan nama area serta nama &amp; kontak Penanggung Jawab Area (PJA)</td>
                    <td class="center">{{ ($sp->administrasi_k3l_1_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->administrasi_k3l_1_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->administrasi_k3l_1_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->administrasi_k3l_1_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->administrasi_k3l_1_due) ? Carbon::parse($sp->administrasi_k3l_1_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">2</td>
                    <td>Kebijakan K3L perusahaan terpasang dan mudah dibaca</td>
                    <td class="center">{{ ($sp->administrasi_k3l_2_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->administrasi_k3l_2_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->administrasi_k3l_2_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->administrasi_k3l_2_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->administrasi_k3l_2_due) ? Carbon::parse($sp->administrasi_k3l_2_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">3</td>
                    <td>Prosedur tanggap darurat, struktur tim darurat, dan nomor telepon darurat terpasang</td>
                    <td class="center">{{ ($sp->administrasi_k3l_3_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->administrasi_k3l_3_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->administrasi_k3l_3_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->administrasi_k3l_3_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->administrasi_k3l_3_due) ? Carbon::parse($sp->administrasi_k3l_3_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">4</td>
                    <td>Denah / peta jalur evakuasi terpasang di setiap lantai dan lorong utama</td>
                    <td class="center">{{ ($sp->administrasi_k3l_4_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->administrasi_k3l_4_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->administrasi_k3l_4_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->administrasi_k3l_4_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->administrasi_k3l_4_due) ? Carbon::parse($sp->administrasi_k3l_4_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">5</td>
                    <td>Simulasi evakuasi darurat (fire drill) dilaksanakan dan terdokumentasi secara berkala</td>
                    <td class="center">{{ ($sp->administrasi_k3l_5_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->administrasi_k3l_5_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->administrasi_k3l_5_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->administrasi_k3l_5_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->administrasi_k3l_5_due) ? Carbon::parse($sp->administrasi_k3l_5_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">6</td>
                    <td>Pemeriksaan dan pengujian sarana proteksi kebakaran &amp; instalasi listrik terdokumentasi</td>
                    <td class="center">{{ ($sp->administrasi_k3l_6_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->administrasi_k3l_6_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->administrasi_k3l_6_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->administrasi_k3l_6_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->administrasi_k3l_6_due) ? Carbon::parse($sp->administrasi_k3l_6_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr class="section-row"><td class="center">B</td><td colspan="6"><strong>BANGUNAN DAN TATA RUANG</strong></td></tr>
                <tr>
                    <td class="center">7</td>
                    <td>Struktur bangunan (dinding, atap, plafon) dalam kondisi baik, tidak retak/bocor/rembes</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_1_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_1_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_1_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->bangunan_tata_ruang_1_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->bangunan_tata_ruang_1_due) ? Carbon::parse($sp->bangunan_tata_ruang_1_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">8</td>
                    <td>Lantai rata, tidak licin, tidak berlubang, dan bebas dari bahaya tersandung</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_2_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_2_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_2_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->bangunan_tata_ruang_2_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->bangunan_tata_ruang_2_due) ? Carbon::parse($sp->bangunan_tata_ruang_2_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">9</td>
                    <td>Tangga dilengkapi pegangan (handrail), anti-slip, dan bebas dari barang</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_3_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_3_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_3_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->bangunan_tata_ruang_3_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->bangunan_tata_ruang_3_due) ? Carbon::parse($sp->bangunan_tata_ruang_3_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">10</td>
                    <td>Lorong, jalan keluar, dan pintu darurat bebas hambatan dan tidak terkunci dari dalam</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_4_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_4_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_4_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->bangunan_tata_ruang_4_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->bangunan_tata_ruang_4_due) ? Carbon::parse($sp->bangunan_tata_ruang_4_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">11</td>
                    <td>Pintu darurat membuka ke arah luar / arah evakuasi</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_5_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_5_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_5_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->bangunan_tata_ruang_5_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->bangunan_tata_ruang_5_due) ? Carbon::parse($sp->bangunan_tata_ruang_5_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">12</td>
                    <td>Lemari, rak arsip, dan perabot berat stabil atau diangkat/diikat ke dinding</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_6_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_6_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_6_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->bangunan_tata_ruang_6_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->bangunan_tata_ruang_6_due) ? Carbon::parse($sp->bangunan_tata_ruang_6_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">13</td>
                    <td>Penataan ruang kerja tidak padat dan memiliki ruang gerak yang memadai</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_7_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_7_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->bangunan_tata_ruang_7_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->bangunan_tata_ruang_7_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->bangunan_tata_ruang_7_due) ? Carbon::parse($sp->bangunan_tata_ruang_7_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr class="section-row"><td class="center">C</td><td colspan="6"><strong>LINGKUNGAN KERJA DAN ERGONOMI</strong></td></tr>
                <tr>
                    <td class="center">14</td>
                    <td>Pencahayaan ruang kerja memadai (± 300 lux untuk pekerjaan kantor)</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_1_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_1_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_1_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->lingkungan_ergonomi_1_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->lingkungan_ergonomi_1_due) ? Carbon::parse($sp->lingkungan_ergonomi_1_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">15</td>
                    <td>Suhu ruang nyaman (± 23–26 °C) dan kelembaban ± 40–60%</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_2_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_2_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_2_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->lingkungan_ergonomi_2_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->lingkungan_ergonomi_2_due) ? Carbon::parse($sp->lingkungan_ergonomi_2_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">16</td>
                    <td>Ventilasi / sirkulasi udara baik; AC berfungsi dan filter dibersihkan berkala</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_3_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_3_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_3_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->lingkungan_ergonomi_3_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->lingkungan_ergonomi_3_due) ? Carbon::parse($sp->lingkungan_ergonomi_3_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">17</td>
                    <td>Tingkat kebisingan nyaman dan tidak mengganggu konsentrasi kerja</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_4_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_4_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_4_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->lingkungan_ergonomi_4_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->lingkungan_ergonomi_4_due) ? Carbon::parse($sp->lingkungan_ergonomi_4_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">18</td>
                    <td>Kursi kerja dapat diatur (tinggi, sandaran) dan dalam kondisi baik</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_5_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_5_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_5_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->lingkungan_ergonomi_5_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->lingkungan_ergonomi_5_due) ? Carbon::parse($sp->lingkungan_ergonomi_5_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">19</td>
                    <td>Posisi monitor sejajar / sedikit di bawah mata dengan jarak ± 1 lengan</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_6_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_6_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_6_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->lingkungan_ergonomi_6_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->lingkungan_ergonomi_6_due) ? Carbon::parse($sp->lingkungan_ergonomi_6_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">20</td>
                    <td>Meja kerja memadai dan bebas dari tumpukan barang berlebih</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_7_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_7_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->lingkungan_ergonomi_7_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->lingkungan_ergonomi_7_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->lingkungan_ergonomi_7_due) ? Carbon::parse($sp->lingkungan_ergonomi_7_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr class="section-row"><td class="center">D</td><td colspan="6"><strong>INSTALASI LISTRIK DAN PERALATAN KANTOR</strong></td></tr>
                <tr>
                    <td class="center">21</td>
                    <td>Panel listrik tertutup, berlabel, terkunci, dan area depannya bebas hambatan</td>
                    <td class="center">{{ ($sp->instalasi_listrik_1_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->instalasi_listrik_1_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->instalasi_listrik_1_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->instalasi_listrik_1_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->instalasi_listrik_1_due) ? Carbon::parse($sp->instalasi_listrik_1_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">22</td>
                    <td>Tidak ada kabel terkelupas, terbuka, atau melintang di jalur jalan</td>
                    <td class="center">{{ ($sp->instalasi_listrik_2_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->instalasi_listrik_2_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->instalasi_listrik_2_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->instalasi_listrik_2_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->instalasi_listrik_2_due) ? Carbon::parse($sp->instalasi_listrik_2_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">23</td>
                    <td>Tidak ada penggunaan stop kontak bertumpuk (overload / steker bertingkat)</td>
                    <td class="center">{{ ($sp->instalasi_listrik_3_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->instalasi_listrik_3_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->instalasi_listrik_3_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->instalasi_listrik_3_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->instalasi_listrik_3_due) ? Carbon::parse($sp->instalasi_listrik_3_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">24</td>
                    <td>Peralatan elektronik dimatikan / dicabut setelah jam kerja (sesuai prosedur)</td>
                    <td class="center">{{ ($sp->instalasi_listrik_4_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->instalasi_listrik_4_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->instalasi_listrik_4_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->instalasi_listrik_4_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->instalasi_listrik_4_due) ? Carbon::parse($sp->instalasi_listrik_4_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">25</td>
                    <td>Terdapat grounding dan pengaman arus (MCB/ELCB) yang berfungsi</td>
                    <td class="center">{{ ($sp->instalasi_listrik_5_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->instalasi_listrik_5_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->instalasi_listrik_5_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->instalasi_listrik_5_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->instalasi_listrik_5_due) ? Carbon::parse($sp->instalasi_listrik_5_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">26</td>
                    <td>Genset / UPS (bila ada) dalam kondisi baik, berpagar, dan berventilasi</td>
                    <td class="center">{{ ($sp->instalasi_listrik_6_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->instalasi_listrik_6_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->instalasi_listrik_6_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->instalasi_listrik_6_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->instalasi_listrik_6_due) ? Carbon::parse($sp->instalasi_listrik_6_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr class="section-row"><td class="center">E</td><td colspan="6"><strong>PROTEKSI KEBAKARAN DAN TANGGAP DARURAT</strong></td></tr>
                <tr>
                    <td class="center">27</td>
                    <td>Terdapat APAR sesuai kelas kebakaran, tidak kedaluwarsa, dan berkartu inspeksi</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_1_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_1_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_1_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->proteksi_kebakaran_1_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->proteksi_kebakaran_1_due) ? Carbon::parse($sp->proteksi_kebakaran_1_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">28</td>
                    <td>APAR dipasang dengan tinggi puncak ≤ 1,2 m dan jarak antar APAR ≤ 15 m</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_2_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_2_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_2_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->proteksi_kebakaran_2_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->proteksi_kebakaran_2_due) ? Carbon::parse($sp->proteksi_kebakaran_2_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">29</td>
                    <td>Detektor asap / alarm kebakaran tersedia dan berfungsi</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_3_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_3_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_3_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->proteksi_kebakaran_3_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->proteksi_kebakaran_3_due) ? Carbon::parse($sp->proteksi_kebakaran_3_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">30</td>
                    <td>Hydrant / sprinkler (bila ada) dalam kondisi baik dan tidak terhalang</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_4_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_4_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_4_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->proteksi_kebakaran_4_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->proteksi_kebakaran_4_due) ? Carbon::parse($sp->proteksi_kebakaran_4_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">31</td>
                    <td>Lampu darurat (emergency lamp) dan tanda EXIT menyala / berfungsi</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_5_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_5_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_5_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->proteksi_kebakaran_5_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->proteksi_kebakaran_5_due) ? Carbon::parse($sp->proteksi_kebakaran_5_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">32</td>
                    <td>Terdapat rambu &amp; lokasi EMERGENCY MUSTER POINT yang jelas</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_6_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_6_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_6_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->proteksi_kebakaran_6_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->proteksi_kebakaran_6_due) ? Carbon::parse($sp->proteksi_kebakaran_6_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">33</td>
                    <td>Kotak P3K tersedia dengan isi lengkap dan tidak kedaluwarsa</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_7_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_7_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_7_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->proteksi_kebakaran_7_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->proteksi_kebakaran_7_due) ? Carbon::parse($sp->proteksi_kebakaran_7_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">34</td>
                    <td>Terdapat unit penyalur petir dengan tahanan maksimal 5 Ω</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_8_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_8_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->proteksi_kebakaran_8_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->proteksi_kebakaran_8_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->proteksi_kebakaran_8_due) ? Carbon::parse($sp->proteksi_kebakaran_8_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr class="section-row"><td class="center">F</td><td colspan="6"><strong>SANITASI DAN FASILITAS PENDUKUNG</strong></td></tr>
                <tr>
                    <td class="center">35</td>
                    <td>Toilet bersih, tidak berbau, air mengalir, dan terpisah pria / wanita</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_1_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_1_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_1_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->sanitasi_fasilitas_1_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->sanitasi_fasilitas_1_due) ? Carbon::parse($sp->sanitasi_fasilitas_1_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">36</td>
                    <td>Tersedia sabun cuci tangan dan tisu / pengering tangan</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_2_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_2_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_2_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->sanitasi_fasilitas_2_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->sanitasi_fasilitas_2_due) ? Carbon::parse($sp->sanitasi_fasilitas_2_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">37</td>
                    <td>Tersedia air minum yang laik minum</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_3_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_3_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_3_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->sanitasi_fasilitas_3_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->sanitasi_fasilitas_3_due) ? Carbon::parse($sp->sanitasi_fasilitas_3_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">38</td>
                    <td>Tersedia ruang / pantry yang bersih dan bebas serangga / tikus</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_4_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_4_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_4_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->sanitasi_fasilitas_4_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->sanitasi_fasilitas_4_due) ? Carbon::parse($sp->sanitasi_fasilitas_4_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">39</td>
                    <td>Tersedia tempat sampah terpilah (organik / anorganik / B3) dan bertutup</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_5_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_5_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_5_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->sanitasi_fasilitas_5_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->sanitasi_fasilitas_5_due) ? Carbon::parse($sp->sanitasi_fasilitas_5_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">40</td>
                    <td>Tersedia ruang laktasi dan ruang ibadah yang layak</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_6_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_6_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_6_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->sanitasi_fasilitas_6_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->sanitasi_fasilitas_6_due) ? Carbon::parse($sp->sanitasi_fasilitas_6_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">41</td>
                    <td>Area dalam gedung bebas asap rokok; tersedia area merokok khusus di luar gedung</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_7_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_7_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->sanitasi_fasilitas_7_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->sanitasi_fasilitas_7_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->sanitasi_fasilitas_7_due) ? Carbon::parse($sp->sanitasi_fasilitas_7_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr class="section-row"><td class="center">G</td><td colspan="6"><strong>AREA LUAR DAN RAMBU KESELAMATAN</strong></td></tr>
                <tr>
                    <td class="center">42</td>
                    <td>Area parkir tertata, terpisah antara kendaraan ringan dan alat berat</td>
                    <td class="center">{{ ($sp->area_luar_rambu_1_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->area_luar_rambu_1_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->area_luar_rambu_1_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->area_luar_rambu_1_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->area_luar_rambu_1_due) ? Carbon::parse($sp->area_luar_rambu_1_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">43</td>
                    <td>Terdapat rambu batas kecepatan dan arah lalu lintas di area kantor</td>
                    <td class="center">{{ ($sp->area_luar_rambu_2_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->area_luar_rambu_2_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->area_luar_rambu_2_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->area_luar_rambu_2_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->area_luar_rambu_2_due) ? Carbon::parse($sp->area_luar_rambu_2_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">44</td>
                    <td>Terdapat jalur pejalan kaki yang aman dan terpisah dari jalur kendaraan</td>
                    <td class="center">{{ ($sp->area_luar_rambu_3_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->area_luar_rambu_3_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->area_luar_rambu_3_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->area_luar_rambu_3_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->area_luar_rambu_3_due) ? Carbon::parse($sp->area_luar_rambu_3_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">45</td>
                    <td>Saluran drainase di sekitar gedung berfungsi dan tidak tersumbat</td>
                    <td class="center">{{ ($sp->area_luar_rambu_4_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->area_luar_rambu_4_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->area_luar_rambu_4_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->area_luar_rambu_4_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->area_luar_rambu_4_due) ? Carbon::parse($sp->area_luar_rambu_4_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
                <tr>
                    <td class="center">46</td>
                    <td>Terdapat rambu wajib APD saat keluar area kantor menuju area operasional</td>
                    <td class="center">{{ ($sp->area_luar_rambu_5_check ?? '') === 'Ya' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->area_luar_rambu_5_check ?? '') === 'Tidak' ? '✔' : '' }}</td>
                    <td class="center">{{ ($sp->area_luar_rambu_5_check ?? '') === 'N/A' ? '✔' : '' }}</td>
                    <td>{{ $sp->area_luar_rambu_5_action ?? '' }}</td>
                    <td class="center">{{ !empty($sp->area_luar_rambu_5_due) ? Carbon::parse($sp->area_luar_rambu_5_due)->locale('id')->isoFormat('D MMMM YYYY') : '' }}</td>
                </tr>
            </tbody>
        </table>
        <div class="notes"><strong>Catatan:</strong><p>{{ $sp->additional_notes ?? '' }}</p></div>
        <table class="signature-table">
            <thead><tr><th style="width:5%">No</th><th>Nama Inspektor</th><th style="width:18%">NIK</th><th style="width:20%">Jabatan</th><th style="width:15%">Tertanda</th></tr></thead>
            <tbody>
                <tr>
                    <td class="center">1</td>
                    <td>{{ $sp->nama_inspektor1 ?? '-' }}</td>
                    <td class="center">{{ $sp->nik_inspektor1 ?? '-' }}</td>
                    <td>{{ $sp->jabatan_inspektor1 ?? '-' }}</td>
                    <td class="center">@if(!empty($sp->verified_inspektor1))<img src="{{ $sp->verified_inspektor1 }}" alt="Tanda tangan">@endif</td>
                </tr>
                <tr>
                    <td class="center">2</td>
                    <td>{{ $sp->nama_inspektor2 ?? '-' }}</td>
                    <td class="center">{{ $sp->nik_inspektor2 ?? '-' }}</td>
                    <td>{{ $sp->jabatan_inspektor2 ?? '-' }}</td>
                    <td class="center">@if(!empty($sp->verified_inspektor2))<img src="{{ $sp->verified_inspektor2 }}" alt="Tanda tangan">@endif</td>
                </tr>
                <tr>
                    <td class="center">3</td>
                    <td>{{ $sp->nama_inspektor3 ?? '-' }}</td>
                    <td class="center">{{ $sp->nik_inspektor3 ?? '-' }}</td>
                    <td>{{ $sp->jabatan_inspektor3 ?? '-' }}</td>
                    <td class="center">@if(!empty($sp->verified_inspektor3))<img src="{{ $sp->verified_inspektor3 }}" alt="Tanda tangan">@endif</td>
                </tr>
                <tr>
                    <td class="center">4</td>
                    <td>{{ $sp->nama_inspektor4 ?? '-' }}</td>
                    <td class="center">{{ $sp->nik_inspektor4 ?? '-' }}</td>
                    <td>{{ $sp->jabatan_inspektor4 ?? '-' }}</td>
                    <td class="center">@if(!empty($sp->verified_inspektor4))<img src="{{ $sp->verified_inspektor4 }}" alt="Tanda tangan">@endif</td>
                </tr>
                <tr>
                    <td class="center">5</td>
                    <td>{{ $sp->nama_inspektor5 ?? '-' }}</td>
                    <td class="center">{{ $sp->nik_inspektor5 ?? '-' }}</td>
                    <td>{{ $sp->jabatan_inspektor5 ?? '-' }}</td>
                    <td class="center">@if(!empty($sp->verified_inspektor5))<img src="{{ $sp->verified_inspektor5 }}" alt="Tanda tangan">@endif</td>
                </tr>
                <tr>
                    <td class="center">6</td>
                    <td>{{ $sp->nama_inspektor6 ?? '-' }}</td>
                    <td class="center">{{ $sp->nik_inspektor6 ?? '-' }}</td>
                    <td>{{ $sp->jabatan_inspektor6 ?? '-' }}</td>
                    <td class="center">@if(!empty($sp->verified_inspektor6))<img src="{{ $sp->verified_inspektor6 }}" alt="Tanda tangan">@endif</td>
                </tr>
                <tr>
                    <td class="center">7</td>
                    <td>{{ $sp->nama_inspektor7 ?? '-' }}</td>
                    <td class="center">{{ $sp->nik_inspektor7 ?? '-' }}</td>
                    <td>{{ $sp->jabatan_inspektor7 ?? '-' }}</td>
                    <td class="center">@if(!empty($sp->verified_inspektor7))<img src="{{ $sp->verified_inspektor7 }}" alt="Tanda tangan">@endif</td>
                </tr>
                <tr>
                    <td class="center">8</td>
                    <td>{{ $sp->inspektor8 ?? '-' }}</td>
                    <td class="center">{{ '-' }}</td>
                    <td>{{ '-' }}</td>
                    <td class="center">@if(!empty($sp->verified_inspektor8))<img src="{{ $sp->verified_inspektor8 }}" alt="Tanda tangan">@endif</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="photo-page">
        <table class="header"><tr>
            <td><img src="{{ asset('dashboard/assets/images/logo-full.png') }}" style="width: 220px;" alt="Logo"></td>
            <td class="code">FM-SE-03/01/23/09/26</td>
        </tr></table>
        <hr>
        <div class="photo-title">DOKUMENTASI FOTO INSPEKSI AREA OFFICE / PERKANTORAN</div>
        <table class="photo-meta">
            <tr><td><strong>Lokasi Pit</strong></td><td>: {{ $sp->pit ?? '-' }}</td><td><strong>Nama Lokasi</strong></td><td>: {{ $sp->nama_lokasi ?? '-' }}</td></tr>
            <tr><td><strong>Tanggal</strong></td><td>: {{ !empty($sp->tanggal_inspeksi) ? Carbon::parse($sp->tanggal_inspeksi)->locale('id')->isoFormat('dddd, D MMMM YYYY') : '-' }}</td><td><strong>Penanggung Jawab</strong></td><td>: {{ $sp->nama_penanggungjawab ?? '-' }}</td></tr>
        </table>
        <div class="photo-grid">
            <div class="photo-item"><strong>Dokumentasi / Evidence 1</strong>
                @if($foto1)<img src="{{ $foto1 }}" alt="Dokumentasi 1">@else<div class="photo-empty">Foto 1 belum tersedia</div>@endif
            </div>
            <div class="photo-item"><strong>Dokumentasi / Evidence 2</strong>
                @if($foto2)<img src="{{ $foto2 }}" alt="Dokumentasi 2">@else<div class="photo-empty">Foto 2 belum tersedia</div>@endif
            </div>
        </div>
    </div>
    <script>window.print();</script>
</body>
</html>
