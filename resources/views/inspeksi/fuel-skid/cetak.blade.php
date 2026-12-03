<!DOCTYPE html>
<html lang="id">
@php
    use Carbon\Carbon;
@endphp
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checklist Inspeksi Fuel Skid</title>
    <link rel="stylesheet" href="{{ asset('dashboard/assets') }}/fonts/fontawesome.css">
    <style>
        @page {
            size: A4;
            margin: 5mm;
        }
        body {
            font-family: Arial, sans-serif;
            /* line-height: 1.6; */
            font-size: 12px;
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
                    <th colspan="5" class="noborder nobg kanan"><p style="margin: 0;">FM-SHE-140/01/27/06/22</p></th>
                </tr>
            </thead>
        </table>
        <div class="box-vcenter" style="display: flex; align-items: center; justify-content: space-between;">
        </div>
        <hr>
        <h1>Checklist Inspeksi Fuel Skid</h1>
        <table class="point-table">
            <thead>
                <tr>
                    <th class="noborder nobg">Lokasi</th>
                    <th class="noborder nobg">: {{ $fs->lokasi }}</th>
                    <th colspan="" class="noborder nobg">No Tangki</th>
                    <th colspan="3" class="noborder nobg">: {{ $fs->nomor_tangki }}</th>
                </tr>
                <tr>
                    <th class="noborder nobg">Hari/Tanggal</th>
                    <th class="noborder nobg">: {{ Carbon::parse($fs->jam_inspeksi)->locale('id')->isoFormat('HH:mm') }} {{ Carbon::parse($fs->tanggal_inspeksi)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</th>
                    <th class="noborder nobg" colspan="">Kapasitasi Tangki</th>
                    <th class="noborder nobg" colspan="3">: {{ $fs->kapasitas_tangki }}</th>
                </tr>
                <tr>
                    <th class="center" rowspan="2">No</th>
                    <th class="center" rowspan="2">Point Yang Diperiksa</th>
                    <th class="center" colspan="2" style="text-align: center;">Cek</th>
                    <th class="center" rowspan="2">Keterangan</th>
                </tr>
                <tr>
                    <th class="center">Ya</th>
                    <th class="center">Tidak</th>
                </tr>
            </thead>
            <tbody>
                <tr style="font-weight: bold;">
                    <td>I</td>
                    <td colspan="4">Lokasi Kerja</td>
                </tr>

                <tr>
                    <td>1.1</td>
                    <td>Terdapat papan informasi yang memadai</td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_11_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_11_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->lokasikerja_11_action }}</td>
                </tr>

                <tr>
                    <td>1.2</td>
                    <td>Rambu muster point terpasang di lokasi</td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_12_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_12_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->lokasikerja_12_action }}</td>
                </tr>

                <tr>
                    <td>1.3</td>
                    <td>Rambu tanda dilarang masuk bagi yang tidak berkepentingan</td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_13_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_13_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->lokasikerja_13_action }}</td>
                </tr>

                <tr>
                    <td>1.4</td>
                    <td>Rambu petunjuk / tanda masuk dan keluar terpasang</td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_14_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_14_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->lokasikerja_14_action }}</td>
                </tr>

                <tr>
                    <td>1.5</td>
                    <td>Terdapat perlengkapan oil spill (absorbent)</td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_15_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_15_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->lokasikerja_15_action }}</td>
                </tr>

                <tr>
                    <td>1.6</td>
                    <td>Terdapat eye wash</td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_16_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_16_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->lokasikerja_16_action }}</td>
                </tr>

                <tr>
                    <td>1.7</td>
                    <td>Terdapat tanda evakuasi dan peta evakuasi</td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_17_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_17_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->lokasikerja_17_action }}</td>
                </tr>

                <tr>
                    <td>1.8</td>
                    <td>Terdapat SOP Keadaan Darurat</td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_18_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_18_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->lokasikerja_18_action }}</td>
                </tr>

                <tr>
                    <td>1.9</td>
                    <td>Terdapat wadah penampung untuk kegiatan re-fuelling</td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_19_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->lokasikerja_19_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->lokasikerja_19_action }}</td>
                </tr>

                <tr style="font-weight: bold;">
                    <td>II</td>
                    <td colspan="4">Ruang Istirahat dan Pengawas</td>
                </tr>

                <tr>
                    <td>2.1</td>
                    <td>Kondisi bersih dan memadai</td>
                    <td style="text-align:center;">
                        {{ $fs->ruangistirahat_21_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->ruangistirahat_21_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->ruangistirahat_21_action }}</td>
                </tr>

                <tr>
                    <td>2.2</td>
                    <td>Bisa menampung jumlah pekerja</td>
                    <td style="text-align:center;">
                        {{ $fs->ruangistirahat_22_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->ruangistirahat_22_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->ruangistirahat_22_action }}</td>
                </tr>

                <tr>
                    <td>2.3</td>
                    <td>Dilengkapi lampu penerangan, kotak P3K, APAR, radio, dan pendingin ruangan</td>
                    <td style="text-align:center;">
                        {{ $fs->ruangistirahat_23_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->ruangistirahat_23_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->ruangistirahat_23_action }}</td>
                </tr>

                <tr>
                    <td>2.4</td>
                    <td>Ruangan tertutup</td>
                    <td style="text-align:center;">
                        {{ $fs->ruangistirahat_24_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->ruangistirahat_24_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->ruangistirahat_24_action }}</td>
                </tr>

                <tr>
                    <td>2.5</td>
                    <td>Terdapat pengawas dan radio komunikasi</td>
                    <td style="text-align:center;">
                        {{ $fs->ruangistirahat_25_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->ruangistirahat_25_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->ruangistirahat_25_action }}</td>
                </tr>

                <tr style="font-weight: bold;">
                    <td>III</td>
                    <td colspan="4">Tempat Sampah</td>
                </tr>

                <tr>
                    <td>3.1</td>
                    <td>Sampah-sampah dipisahkan sesuai jenisnya (Daur Ulang, Organik dan B3)</td>
                    <td style="text-align:center;">
                        {{ $fs->tempatsampah_31_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tempatsampah_31_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tempatsampah_31_action }}</td>
                </tr>

                <tr>
                    <td>3.2</td>
                    <td>Terdapat perbedaan warna tempat sampah untuk masing-masing jenis sampah</td>
                    <td style="text-align:center;">
                        {{ $fs->tempatsampah_32_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tempatsampah_32_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tempatsampah_32_action }}</td>
                </tr>

                <tr>
                    <td>3.3</td>
                    <td>Terdapat label sesuai jenis sampah</td>
                    <td style="text-align:center;">
                        {{ $fs->tempatsampah_33_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tempatsampah_33_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tempatsampah_33_action }}</td>
                </tr>

                <tr>
                    <td>3.4</td>
                    <td>Volume sampah tidak melebihi kapasitas tempat sampah</td>
                    <td style="text-align:center;">
                        {{ $fs->tempatsampah_34_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tempatsampah_34_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tempatsampah_34_action }}</td>
                </tr>

                <tr>
                    <td>3.5</td>
                    <td>Terlindung dari air hujan</td>
                    <td style="text-align:center;">
                        {{ $fs->tempatsampah_35_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tempatsampah_35_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tempatsampah_35_action }}</td>
                </tr>

                <tr style="font-weight: bold;">
                    <td>IV</td>
                    <td colspan="4">Tempat Parkir</td>
                </tr>

                <tr>
                    <td>4.1</td>
                    <td>Rata, tidak ada genangan air</td>
                    <td style="text-align:center;">
                        {{ $fs->tempatparkir_41_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tempatparkir_41_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tempatparkir_41_action }}</td>
                </tr>

                <tr>
                    <td>4.2</td>
                    <td>Tidak ada ceceran B3</td>
                    <td style="text-align:center;">
                        {{ $fs->tempatparkir_42_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tempatparkir_42_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tempatparkir_42_action }}</td>
                </tr>

                <tr style="font-weight: bold;">
                    <td>V</td>
                    <td colspan="4">Wadah / Penampung</td>
                </tr>

                <tr>
                    <td>5.1</td>
                    <td>Terdapat wadah/penampung saat pengisian fuel ke unit</td>
                    <td style="text-align:center;">
                        {{ $fs->wadah_51_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->wadah_51_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->wadah_51_action }}</td>
                </tr>

                <tr style="font-weight: bold;">
                    <td>VI</td>
                    <td colspan="4">APAR</td>
                </tr>

                <tr>
                    <td>6.1</td>
                    <td>Alat pemadam kebakaran diinspeksi setiap bulan dan ditandai (masa berlaku belum habis)</td>
                    <td style="text-align:center;">
                        {{ $fs->apar_61_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->apar_61_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->apar_61_action }}</td>
                </tr>

                <tr>
                    <td>6.2</td>
                    <td>Alat pemadam kebakaran mencukupi untuk area Fuel</td>
                    <td style="text-align:center;">
                        {{ $fs->apar_62_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->apar_62_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->apar_62_action }}</td>
                </tr>

                <tr>
                    <td>6.3</td>
                    <td>Posisi APAR tidak terhalang, mudah terjangkau dan siap digunakan saat keadaan darurat</td>
                    <td style="text-align:center;">
                        {{ $fs->apar_63_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->apar_63_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->apar_63_action }}</td>
                </tr>

                <tr style="font-weight: bold;">
                    <td>VII</td>
                    <td colspan="4">Rambu / Safety Sign</td>
                </tr>

                <tr>
                    <td>7.1</td>
                    <td>Dinding tangki ditulis Nomor Tangki, Kapasitas Tangki, dan Jenis BBC</td>
                    <td style="text-align:center;">
                        {{ $fs->rambu_71_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->rambu_71_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->rambu_71_action }}</td>
                </tr>

                <tr>
                    <td>7.2</td>
                    <td>Rambu tanda larangan "Dilarang Merokok" terpasang dan tidak ditemukan puntung rokok</td>
                    <td style="text-align:center;">
                        {{ $fs->rambu_72_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->rambu_72_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->rambu_72_action }}</td>
                </tr>

                <tr>
                    <td>7.3</td>
                    <td>Terdapat rambu penggunaan APD (Helmet, Safety Shoes, Safety Glass, Ear Plug, Sarung Tangan, dll.)</td>
                    <td style="text-align:center;">
                        {{ $fs->rambu_73_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->rambu_73_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->rambu_73_action }}</td>
                </tr>

                <tr style="font-weight: bold;">
                    <td>VIII</td>
                    <td colspan="4">Alat Operasional</td>
                </tr>

                <tr>
                    <td>8.1</td>
                    <td>Unit dalam kondisi standar dan layak untuk dioperasionalkan</td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_81_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_81_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->alatoperasional_81_action }}</td>
                </tr>

                <tr>
                    <td>8.2</td>
                    <td>Terdapat dokumen SOP/IK terkait pengoperasian peralatan</td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_82_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_82_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->alatoperasional_82_action }}</td>
                </tr>

                <tr>
                    <td>8.3</td>
                    <td>Mengisi dan melakukan pemeriksaan harian unit operasional</td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_83_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_83_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->alatoperasional_83_action }}</td>
                </tr>

                <tr>
                    <td>8.4</td>
                    <td>Terdapat LOTO pada setiap peralatan</td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_84_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_84_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->alatoperasional_84_action }}</td>
                </tr>

                <tr>
                    <td>8.5</td>
                    <td>Cover terpasang baik dan kuat</td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_85_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_85_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->alatoperasional_85_action }}</td>
                </tr>

                <tr>
                    <td>8.6</td>
                    <td>Dilakukan inspeksi rutin dan dapat dibuktikan</td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_86_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_86_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->alatoperasional_86_action }}</td>
                </tr>

                <tr>
                    <td>8.7</td>
                    <td>Rambu pinch point atau bahaya terpotong</td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_87_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->alatoperasional_87_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->alatoperasional_87_action }}</td>
                </tr>

                <tr style="font-weight: bold;">
                    <td>IX</td>
                    <td colspan="4">Tangki Timbun</td>
                </tr>

                <tr>
                    <td>9.1</td>
                    <td>Terdapat bak penampung (110%)</td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_91_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_91_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tangkitimbun_91_action }}</td>
                </tr>

                <tr>
                    <td>9.2</td>
                    <td>Terdapat tanggul pengaman</td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_92_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_92_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tangkitimbun_92_action }}</td>
                </tr>

                <tr>
                    <td>9.3</td>
                    <td>Pondasi tangki kuat menahan berat beban secara keseluruhan</td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_93_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_93_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tangkitimbun_93_action }}</td>
                </tr>

                <tr>
                    <td>9.4</td>
                    <td>Tangki timbun ter-instal bonding</td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_94_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_94_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tangkitimbun_94_action }}</td>
                </tr>

                <tr>
                    <td>9.5</td>
                    <td>Terdapat pipa pengeluaran gas</td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_95_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_95_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tangkitimbun_95_action }}</td>
                </tr>

                <tr>
                    <td>9.6</td>
                    <td>Panel listrik dan pompa ditempatkan terpisah</td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_96_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_96_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tangkitimbun_96_action }}</td>
                </tr>

                <tr>
                    <td>9.7</td>
                    <td>Jarak tangki dan tangki lainnya minimal 10 meter</td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_97_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_97_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tangkitimbun_97_action }}</td>
                </tr>

                <tr>
                    <td>9.8</td>
                    <td>Terdapat MSDS</td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_98_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_98_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tangkitimbun_98_action }}</td>
                </tr>

                <tr>
                    <td>9.9</td>
                    <td>Kegiatan inspeksi tangki timbun dilaksanakan secara berkala</td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_99_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_99_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tangkitimbun_99_action }}</td>
                </tr>

                <tr>
                    <td>9.10</td>
                    <td>Material tangki dan pipa tidak korosif</td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_910_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_910_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tangkitimbun_910_action }}</td>
                </tr>

                <tr>
                    <td>9.11</td>
                    <td>Terdapat pagar pengaman berjarak 5 meter</td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_911_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_911_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tangkitimbun_911_action }}</td>
                </tr>

                <tr>
                    <td>9.12</td>
                    <td>Terdapat salinan perizinan</td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_912_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->tangkitimbun_912_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->tangkitimbun_912_action }}</td>
                </tr>

                <tr style="font-weight: bold;">
                    <td>X</td>
                    <td colspan="4">Penangkal Petir</td>
                </tr>

                <tr>
                    <td>10.1</td>
                    <td>
                        Penangkal petir terpasang dan diukur tahanan pembumian secara berkala
                        minimal setiap 6 bulan atau setelah terjadi petir yang hebat
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->penangkalpetir_101_check == 'true' ? "✔️" : "" }}
                    </td>
                    <td style="text-align:center;">
                        {{ $fs->penangkalpetir_101_check == 'false' ? "✔️" : "" }}
                    </td>
                    <td>{{ $fs->penangkalpetir_101_action }}</td>
                </tr>
            </tbody>
        </table>
        Catatan:
        <p class="mb-0">{!! $fs->additional_notes !!}</p>
        <table style="width: 100%; text-align: center; border-spacing: 10px;">
            <tbody>
                <tr>
                    <td class="noborder nobg">Dibuat</td>
                    <td class="noborder nobg">Diperiksa</td>
                </tr>
                <tr>
                    <td class="noborder nobg">@if ($fs->verified_dibuat != null)<img src="{{ $fs->verified_dibuat }}" style="max-width: 70px;">@endif</td>
                    <td class="noborder nobg">@if ($fs->verified_diperiksa != null)<img src="{{ $fs->verified_diperiksa }}" style="max-width: 70px;">@endif</td>
                </tr>
                <tr>
                    <td class="noborder nobg">{{ $fs->nama_dibuat ? $fs->nama_dibuat : '.......................' }}</td>
                    <td class="noborder nobg">{{ $fs->nama_diperiksa ? $fs->nama_diperiksa : '.......................' }}</td>
                </tr>
                <tr style="font-size:8pt;">
                    <td class="noborder nobg">
                        {!! $fs->catatan_verified_dibuat != null
                            ? '<img src="' . asset("dashboard/assets/images/widget/writing.png") . '" alt="">: ' . $fs->catatan_verified_dibuat
                            : '' !!}
                    </td>
                    <td class="noborder nobg">
                        {!! $fs->catatan_verified_diperiksa != null
                            ? '<img src="' . asset("dashboard/assets/images/widget/writing.png") . '" alt="">: ' . $fs->catatan_verified_diperiksa
                            : '' !!}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="klkh-photo-page">
        @php
            $photoOne = data_get($fs, 'dokumentasi_1') ?: data_get($fs, 'dokumentasi_foto_1') ?: data_get($fs, 'foto_1');
            $photoTwo = data_get($fs, 'dokumentasi_2') ?: data_get($fs, 'dokumentasi_foto_2') ?: data_get($fs, 'foto_2');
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
                <td style="text-align: right;">FM-SHE-140/01/27/06/22</td>
            </tr>
        </table>
        <hr>
        <div class="klkh-photo-title">DOKUMENTASI FOTO PEMERIKSAAN INSPEKSI FUEL SKID</div>
        <table class="klkh-photo-meta">
            {{-- <tr>
                <td><strong>PIT</strong></td>
                <td>: {{ $fs->pit }}</td>
                <td><strong>Shift</strong></td>
                <td>: {{ $fs->shift }}</td>
            </tr> --}}
            <tr>
                <td><strong>Hari/Tanggal</strong></td>
                <td>: {{ Carbon::parse($fs->tanggal_inspeksi)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</td>
                <td><strong>Jam</strong></td>
                <td>: {{ Carbon::parse($fs->jam_inspeksi)->locale('id')->isoFormat('HH:mm') }}</td>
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
