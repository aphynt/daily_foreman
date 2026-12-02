<!DOCTYPE html>
<html lang="id">
@php
    use Carbon\Carbon;
@endphp
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspeksi Persiapan Peledakan</title>
    <link rel="stylesheet" href="{{ asset('dashboard/assets') }}/fonts/fontawesome.css">
    <style>
        @page {
            size: A4;
            margin: 5mm;
        }
        body {
            font-family: Arial, sans-serif;
            /* line-height: 1.6; */
            font-size: 10px;
        }
        .container {
            width: 100%;
        }
        h1 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 20px;
        }
        h2 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 15px;
        }
        h5 {
            margin: 1px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        th,
        td {
            border: 1px solid #000;
            padding: 1.4px;
            /* text-align: center; */
        }
        th {
            background-color: #D0CECE;
            text-align: center;
        }
        h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }
        .point-table {
            margin-top: 5px;
        }
        tr th {
            text-align: left;
        }
        .kanan {
            text-align: right;
        }
        .noborder {
            border-top-color: white;
            border-bottom: none;
            border-left: none;
            border-right: none;
        }
        .nobg{
            background-color: white;
        }
        .center {
            text-align: center;
        }
        .box {
            display: flex;
            justify-content: space-between;
        }
        .box-vcenter {
            display: flex;
            justify-content: space-between;
            align-items: center;
            align-content: center;
        }
        .klkh-photo-page {
            page-break-before: always;
            break-before: page;
            width: 100%;
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .klkh-photo-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .klkh-photo-header td {
            border: none;
            padding: 0;
            vertical-align: top;
        }
        .klkh-photo-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 12px 0;
        }
        .klkh-photo-meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .klkh-photo-meta td {
            border: none;
            padding: 3px 5px;
        }
        .klkh-photo-grid {
            display: flex;
            gap: 12px;
            width: 100%;
        }
        .klkh-photo-item {
            width: 50%;
            text-align: center;
            border: 1px solid #000;
            padding: 8px;
            box-sizing: border-box;
        }
        .klkh-photo-item img {
            display: block;
            width: 100%;
            height: 330px;
            object-fit: contain;
            margin: 8px auto 0;
        }
        .klkh-photo-empty {
            height: 330px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <table class="point-table">
            <thead>
                <tr>
                    <th class="noborder nobg" style="padding: 0px; margin-bottom: 0px"><img src="{{ asset('dashboard/assets') }}/images/logo-full.png" width="240px"></th>
                    <th colspan="5" class="noborder nobg kanan"><p style="margin: 0;">FM-ENG-DB-37/02/30/11/26</p></th>
                </tr>
            </thead>
        </table>
        <div class="box-vcenter" style="display: flex; align-items: center; justify-content: space-between;">
        </div>
        <hr>
        <h1>INSPEKSI PERSIAPAN PELEDAKAN</h1>
        <table class="point-table">
            <thead>
                <tr>
                    <th class="noborder nobg">Pit/Lokasi</th>
                    <th class="noborder nobg">: {{ $ab->lokasi }}</th>
                </tr>
                <tr>
                    <th class="noborder nobg">Hari/Tanggal</th>
                    <th class="noborder nobg">: {{ Carbon::parse($ab->date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</th>
                    <th class="noborder nobg" colspan="">Jam</th>
                    <th class="noborder nobg" colspan="3">: {{ Carbon::parse($ab->time)->locale('id')->isoFormat('HH:mm') }}</th>
                </tr>
                <tr>
                    <th class="center" rowspan="2">No</th>
                    <th class="center" rowspan="2">Point Yang Diperiksa</th>
                    <th class="center" colspan="3" style="text-align: center;">Cek</th>
                    <th class="center" rowspan="2">Keterangan</th>
                </tr>
                <tr>
                    <th class="center">Ya</th>
                    <th class="center">Tidak</th>
                    <th class="center">N/A</th>
                </tr>
            </thead>
            <tbody>
                {{-- 1. PEMASANGAN TANDA PEMBERITAHUAN --}}
                <tr>
                    <th colspan="6">1. Pemasangan Tanda Pemberitahuan Ada Peledakan Hari Ini</th>
                </tr>
                <tr>
                    <td class="center">1</td>
                    <td>Apakah papan informasi peledakan sudah terpasang bendera merah?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_1_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_1_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_1_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_1_note }}</td>
                </tr>
                <tr>
                    <td class="center">2</td>
                    <td>Apakah tanggal, bulan, tahun dan waktu peledakan di papan pengumuman sudah terpasang dengan benar?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_2_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_2_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_2_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_2_note }}</td>
                </tr>
                <tr>
                    <td class="center">3</td>
                    <td>Apakah sudah dipasang bendera merah pada jarak 200 meter sebagai batas aman unit?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_3_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_3_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_3_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_3_note }}</td>
                </tr>
                <tr>
                    <td class="center">4</td>
                    <td>Apakah sudah dipasang bendera hijau pada jarak 500 meter sebagai batas aman manusia?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_4_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_4_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_4_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_4_note }}</td>
                </tr>

                {{-- 2. LOKASI RENCANA PELEDAKAN --}}
                <tr>
                    <th colspan="6">2. Lokasi Rencana Peledakan</th>
                </tr>
                <tr>
                    <td class="center">5</td>
                    <td>Apakah ada jalan masuk ke lokasi peledakan?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_5_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_5_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_5_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_5_note }}</td>
                </tr>
                <tr>
                    <td class="center">6</td>
                    <td>Apakah lokasi sudah terdapat tanggul yang standar?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_6_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_6_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_6_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_6_note }}</td>
                </tr>
                <tr>
                    <td class="center">7</td>
                    <td>Bagaimana kondisi keseluruhan lubang bor (kering, basah, dll.)?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_7_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_7_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_7_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_7_note }}</td>
                </tr>
                <tr>
                    <td class="center">8</td>
                    <td>Apakah jarak antar lubang bor (Spasi) adalah 8/10 m?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_8_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_8_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_8_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_8_note }}</td>
                </tr>
                <tr>
                    <td class="center">9</td>
                    <td>Apakah jarak antar lubang bor (Burden) adalah 7/9 m?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_9_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_9_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_9_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_9_note }}</td>
                </tr>
                <tr>
                    <td class="center">10</td>
                    <td>Apakah kedalaman lubang bor sudah standar (4–7 m)?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_10_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_10_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_10_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_10_note }}</td>
                </tr>
                <tr>
                    <td class="center">11</td>
                    <td>Apakah ada area zona kritis dari Geotek (Crack, Sliding, dll.) dalam radius kurang dari 500 m?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_11_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_11_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_11_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_11_note }}</td>
                </tr>
                <tr>
                    <td class="center">12</td>
                    <td>Jika dekat dengan area zona kritis (Crack, Sliding, dll.) dalam radius kurang dari 500 m, apakah sudah diinformasikan mengenai hal tersebut?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_12_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_12_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_12_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_12_note }}</td>
                </tr>
                <tr>
                    <td class="center">13</td>
                    <td>Jika dekat dengan slope, apakah jarak lubang/baris lubang terdekat dengan slope sudah sesuai standar?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_13_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_13_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_13_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_13_note }}</td>
                </tr>
                <tr>
                    <td class="center">14</td>
                    <td>Jika dekat dengan lapisan batubara, apakah jarak lubang bor dekat batubara sudah sesuai standar, baik dari sisi benar maupun sisi salahnya?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_14_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_14_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_14_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_14_note }}</td>
                </tr>
                <tr>
                    <td class="center">15</td>
                    <td>Apakah di dekat lokasi blasting terdapat area batubara yang sudah dibersihkan?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_15_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_15_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_15_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_15_note }}</td>
                </tr>
                <tr>
                    <td class="center">16</td>
                    <td>Jika terdapat area batubara yang sudah dibersihkan di dekat lokasi blasting, apakah sudah mendapatkan izin/perintah dari PT. Kideco untuk dilakukan eksekusi peledakan?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_16_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_16_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_16_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_16_note }}</td>
                </tr>

                {{-- 3. PENEMPATAN BAHAN PELEDAK DAN ACCESORIS --}}
                <tr>
                    <th colspan="6">3. Penempatan Bahan Peledak dan Accesoris</th>
                </tr>
                <tr>
                    <td class="center">17</td>
                    <td>Apakah accesoris terkumpul di tempat yang aman dari kegiatan pengisian bahan peledak dan lalu lintas kendaraan?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_17_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_17_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_17_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_17_note }}</td>
                </tr>
                <tr>
                    <td class="center">18</td>
                    <td>Apakah sudah terdapat kongkrit di setiap lubang ledak?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_18_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_18_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_18_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_18_note }}</td>
                </tr>
                <tr>
                    <td class="center">19</td>
                    <td>Apakah sudah terdapat primer di setiap lubang ledak sebelum dilakukan pengisian bahan peledak?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_19_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_19_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_19_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_19_note }}</td>
                </tr>
                <tr>
                    <td class="center">20</td>
                    <td>Apakah kongkrit sudah dimasukkan ke dalam lubang ledak sebelum dilakukan stemming?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_20_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_20_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_20_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_20_note }}</td>
                </tr>
                <tr>
                    <td class="center">21</td>
                    <td>Apakah ada pelaksanaan improvement yang dilakukan?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_21_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_21_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_21_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_21_note }}</td>
                </tr>
                <tr>
                    <td class="center">22</td>
                    <td>Apakah karyawan yang bekerja sudah menggunakan APD yang standar?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_22_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_22_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_22_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_22_note }}</td>
                </tr>

                {{-- 4. KELENGKAPAN RAMBU --}}
                <tr>
                    <th colspan="6">4. Kelengkapan Rambu / Tanda Larangan Masuk Area Peledakan Hari Ini</th>
                </tr>
                <tr>
                    <td class="center">23</td>
                    <td>Apakah sign/rambu larangan ada kegiatan Drilling (Dilarang Masuk) sudah dipasang?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_23_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_23_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_23_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_23_note }}</td>
                </tr>
                <tr>
                    <td class="center">24</td>
                    <td>Apakah ID Tag Holder beserta absensi sudah terpasang di posisi depan lokasi masuk area charging Emulsion/ANFO?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_24_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_24_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_24_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_24_note }}</td>
                </tr>
                <tr>
                    <td class="center">25</td>
                    <td>Apakah sign/rambu larangan ada kegiatan Blasting (Dilarang Masuk/Dilarang Merokok) sudah dipasang?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_25_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_25_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_25_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_25_note }}</td>
                </tr>

                {{-- 5. SHELTER / BUNKER BLASTER --}}
                <tr>
                    <th colspan="6">5. Shelter / Bunker Blaster</th>
                </tr>
                <tr>
                    <td class="center">26</td>
                    <td>Apakah ada shelter pada jarak 300 meter dari peledakan?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_26_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_26_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_26_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_26_note }}</td>
                </tr>
                <tr>
                    <td class="center">27</td>
                    <td>Apabila tidak ada shelter, apakah posisi blaster sudah berada di posisi aman manusia?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_27_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_27_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_27_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_27_note }}</td>
                </tr>
                <tr>
                    <td class="center">28</td>
                    <td>Apakah penempatan shelter jauh dari tebing dan aman dari lalu lintas jalan?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_28_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_28_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_28_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_28_note }}</td>
                </tr>

                {{-- 6. PARKIR KENDARAAN SUPPORT --}}
                <tr>
                    <th colspan="6">6. Parkir Kendaraan Support</th>
                </tr>
                <tr>
                    <td class="center">29</td>
                    <td>Apakah kendaraan LV sudah diparkir di luar area pengisian bahan peledak?</td>
                    <td class="center">{{ $ab->kondisi_lokasi_29_check == 'true' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_29_check == 'false' ? '✔️' : '' }}</td>
                    <td class="center">{{ $ab->kondisi_lokasi_29_check == 'n/a' ? '✔️' : '' }}</td>
                    <td>{{ $ab->kondisi_lokasi_29_note }}</td>
                </tr>
            </tbody>

        </table>
        Catatan:
        <p class="mb-0">{!! $ab->additional_notes !!}</p>
        <table style="width: 100%; text-align: center; border-spacing: 10px;">
            <tbody>
                <tr>
                    <td class="noborder nobg">Inspektor</td>
                    <td class="noborder nobg">Diperiksa Oleh</td>
                    <td class="noborder nobg">Diketahui Oleh</td>
                </tr>
                <tr>
                    <td class="noborder nobg">@if ($ab->verified_pengawas != null)<img src="{{ $ab->verified_pengawas }}" style="max-width: 70px;">@endif</td>
                    <td class="noborder nobg">@if ($ab->verified_diketahui != null)<img src="{{ $ab->verified_diketahui }}" style="max-width: 70px;">@endif</td>
                    <td class="noborder nobg">@if ($ab->verified_disetujui != null)<img src="{{ $ab->verified_disetujui }}" style="max-width: 70px;">@endif</td>
                </tr>
                <tr>
                    <td class="noborder nobg">{{ $ab->nama_pengawas ? $ab->nama_pengawas : '.......................' }}</td>
                    <td class="noborder nobg">{{ $ab->nama_diketahui ? $ab->nama_diketahui : '.......................' }}</td>
                    <td class="noborder nobg">{{ $ab->nama_disetujui ? $ab->nama_disetujui : '.......................' }}</td>
                </tr>
                <tr style="font-size:8pt;">
                    <td class="noborder nobg">
                        {!! $ab->catatan_verified_pengawas != null
                            ? '<img src="' . asset("dashboard/assets/images/widget/writing.png") . '" alt="">: ' . $ab->catatan_verified_pengawas
                            : '' !!}
                    </td>
                    <td class="noborder nobg">
                        {!! $ab->catatan_verified_diketahui != null
                            ? '<img src="' . asset("dashboard/assets/images/widget/writing.png") . '" alt="">: ' . $ab->catatan_verified_diketahui
                            : '' !!}
                    </td>
                    <td class="noborder nobg">
                        {!! $ab->catatan_verified_disetujui != null
                            ? '<img src="' . asset("dashboard/assets/images/widget/writing.png") . '" alt="">: ' . $ab->catatan_verified_disetujui
                            : '' !!}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="klkh-photo-page">
        @php
            $photoOne = data_get($ab, 'dokumentasi_1') ?: data_get($ab, 'dokumentasi_foto_1') ?: data_get($ab, 'foto_1');
            $photoTwo = data_get($ab, 'dokumentasi_2') ?: data_get($ab, 'dokumentasi_foto_2') ?: data_get($ab, 'foto_2');
            $resolveOgsPhoto = function ($path) {
                if (empty($path)) return null;
                if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) return $path;
                if (strpos($path, '/storage/') === 0) return asset(ltrim($path, '/'));
                if (strpos($path, 'storage/') === 0) return asset($path);
                return asset('storage/' . ltrim($path, '/'));
            };
            $photoOneUrl = $resolveOgsPhoto($photoOne);
            $photoTwoUrl = $resolveOgsPhoto($photoTwo);
        @endphp
        <table class="klkh-photo-header">
            <tr>
                <td><img src="{{ asset('dashboard/assets/images/logo-full.png') }}" style="width: 220px;" alt="Logo"></td>
                <td style="text-align: right;">FM-ENG-DB-37/02/30/11/26</td>
            </tr>
        </table>
        <hr>
        <div class="klkh-photo-title">DOKUMENTASI FOTO INSPEKSI PERSIAPAN PELEDAKAN</div>
        <table class="klkh-photo-meta">
            <tr>
                <td><strong>Lokasi</strong></td>
                <td>: {{ $ab->lokasi }}</td>
            </tr>
            <tr>
                <td><strong>Hari/Tanggal</strong></td>
                <td>: {{ Carbon::parse($ab->date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</td>
                <td><strong>Jam</strong></td>
                <td>: {{ Carbon::parse($ab->time)->locale('id')->isoFormat('HH:mm') }}</td>
            </tr>
        </table>
        <div class="klkh-photo-grid">
            <div class="klkh-photo-item">
                <strong>Dokumentasi Foto 1</strong>
                @if ($photoOneUrl)
                    <img src="{{ $photoOneUrl }}" alt="Dokumentasi Foto 1">
                @else
                    <div class="klkh-photo-empty">Foto 1 belum tersedia</div>
                @endif
            </div>
            <div class="klkh-photo-item">
                <strong>Dokumentasi Foto 2</strong>
                @if ($photoTwoUrl)
                    <img src="{{ $photoTwoUrl }}" alt="Dokumentasi Foto 2">
                @else
                    <div class="klkh-photo-empty">Foto 2 belum tersedia</div>
                @endif
            </div>
        </div>
    </div>
</body>
<script>
    window.print();
</script>
</html>
