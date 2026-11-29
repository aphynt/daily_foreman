<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspeksi Dump Truck &amp; HD</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #111;
            font-family: Arial, sans-serif;
            font-size: 9px;
        }

        .print-container {
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th,
        td {
            padding: 3px 4px;
            border: 1px solid #000;
            vertical-align: middle;
        }

        .document-header {
            border: 2px solid #000;
            margin-bottom: 0;
        }

        .document-header td {
            padding: 3px;
        }

        .document-logo {
            width: 175px;
            max-height: 30px;
            object-fit: contain;
            object-position: left center;
        }

        .document-code {
            text-align: right;
            font-size: 9px;
            font-weight: bold;
        }

        .document-title {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 0.2px;
        }

        .document-subtitle {
            text-align: center;
            font-size: 9px;
            font-style: italic;
        }

        .information-table {
            margin-bottom: 0;
        }

        .information-table td {
            height: 20px;
        }

        .information-label {
            width: 28%;
            font-weight: bold;
        }

        .inspection-table {
            margin-top: 0;
            font-size: 8px;
        }

        .inspection-table th {
            text-align: center;
            font-weight: bold;
        }

        .inspection-table .number-column {
            width: 4%;
            text-align: center;
        }

        .inspection-table .description-column {
            width: 48%;
        }

        .inspection-table .code-column {
            width: 6%;
            text-align: center;
        }

        .inspection-table .unit-column {
            text-align: center;
            overflow-wrap: anywhere;
        }

        .inspection-table .section-row td {
            background: #e5e5e5;
            font-weight: bold;
        }

        .inspection-table .item-row td {
            height: 17px;
        }

        .inspection-table .center {
            text-align: center;
        }

        .inspection-note {
            margin-top: 3px;
            text-align: center;
            font-size: 8px;
            font-style: italic;
        }

        .closing-table {
            margin-top: 5px;
            font-size: 9px;
        }

        .closing-table th {
            text-align: center;
            font-weight: bold;
        }

        .closing-note {
            width: 58%;
            vertical-align: top;
            font-weight: bold;
        }

        .inspector-heading {
            text-align: center;
            font-weight: bold;
        }

        .inspector-name {
            width: 18%;
            text-align: center;
        }

        .inspector-signature {
            width: 24%;
            text-align: center;
        }

        .inspector-row td {
            height: 23px;
        }

        .inspector-row .signature-cell img {
            display: block;
            width: 48px;
            height: 48px;
            margin: 0 auto;
            object-fit: contain;
        }

        .no-print {
            margin-bottom: 10px;
        }

        .documentation-section {
            margin-top: 12px;
            page-break-inside: avoid;
        }

        .documentation-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .documentation-item {
            display: table-cell;
            width: 50%;
            padding: 5px;
            text-align: center;
            vertical-align: top;
        }

        .documentation-item img {
            max-width: 100%;
            max-height: 230px;
            object-fit: contain;
            border: 1px solid #333;
        }

        @media screen {
            body {
                max-width: 210mm;
                margin: 15px auto;
                padding: 10px;
                background: #fff;
            }
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .inspection-table tr,
            .closing-table tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    @php
        use Carbon\Carbon;

        $inspectionSections = [
            [
                'title' => 'A. DOKUMEN & KESIAPAN DRIVER / OPERATOR',
                'items' => [
                    ['no' => 1, 'description' => 'SIMPER driver/operator tersedia dan masih berlaku', 'code' => 'AA'],
                    ['no' => 2, 'description' => 'P2H unit dilakukan dan unit dinyatakan layak operasi', 'code' => 'AA'],
                    ['no' => 3, 'description' => 'Form KKH driver/operator terisi dan terverifikasi (fit to work)', 'code' => 'AA'],
                    ['no' => 4, 'description' => 'SK24 tersedia dan terisi', 'code' => 'AA'],
                ],
            ],
            [
                'title' => 'B. PERLENGKAPAN KESELAMATAN & KOMUNIKASI',
                'items' => [
                    ['no' => 5, 'description' => 'Radio komunikasi tersedia dan berfungsi baik', 'code' => 'AA'],
                    ['no' => 6, 'description' => 'Seat belt tersedia, berfungsi, dan digunakan', 'code' => 'AA'],
                    ['no' => 7, 'description' => 'Fire extinguisher / fire suppression tersedia, terisi, dan berfungsi', 'code' => 'AA'],
                    ['no' => 8, 'description' => 'Klakson berfungsi baik', 'code' => 'AA'],
                    ['no' => 9, 'description' => 'Back alarm berfungsi baik', 'code' => 'AA'],
                    ['no' => 10, 'description' => 'Safety cone tersedia di unit', 'code' => 'A'],
                    ['no' => 11, 'description' => 'Ganjal roda tersedia di unit', 'code' => 'A'],
                    ['no' => 12, 'description' => 'Bendera unit terpasang', 'code' => 'A'],
                ],
            ],
            [
                'title' => 'C. LAMPU-LAMPU',
                'items' => [
                    ['no' => 13, 'description' => 'Lampu sign depan kiri & kanan berfungsi', 'code' => 'AA'],
                    ['no' => 14, 'description' => 'Lampu sign belakang kiri & kanan berfungsi', 'code' => 'AA'],
                    ['no' => 15, 'description' => 'Lampu depan kiri & kanan berfungsi', 'code' => 'AA'],
                    ['no' => 16, 'description' => 'Lampu stop kiri & kanan berfungsi', 'code' => 'AA'],
                    ['no' => 17, 'description' => 'Lampu mundur berfungsi', 'code' => 'AA'],
                    ['no' => 18, 'description' => 'Lampu kabut berfungsi', 'code' => 'A'],
                    ['no' => 19, 'description' => 'Lampu emergency berfungsi', 'code' => 'A'],
                ],
            ],
            [
                'title' => 'D. KONDISI UNIT & VISIBILITAS',
                'items' => [
                    ['no' => 20, 'description' => 'Ban depan kiri & kanan dalam kondisi baik', 'code' => 'AA'],
                    ['no' => 21, 'description' => 'Spion lengkap dan dalam kondisi baik', 'code' => 'AA'],
                    ['no' => 22, 'description' => 'Wiper berfungsi baik', 'code' => 'AA'],
                ],
            ],
            [
                'title' => 'E. IDENTITAS, RAMBU & PERANGKAT MONITORING',
                'items' => [
                    ['no' => 23, 'description' => 'Nomor lambung terpasang dan terbaca jelas', 'code' => 'A'],
                    ['no' => 24, 'description' => 'Reflektor pintu DT terpasang', 'code' => 'AA'],
                    ['no' => 25, 'description' => 'Sign "Dilarang Menumpang" & "Jaga Jarak" terpasang', 'code' => 'A'],
                    ['no' => 26, 'description' => 'In car camera / MDVR terpasang dan berfungsi', 'code' => 'AA'],
                    ['no' => 27, 'description' => 'GPS tracking *) terpasang dan berfungsi', 'code' => 'AA'],
                ],
            ],
        ];

        $imageUrl = function ($path) {
            if (!$path) {
                return null;
            }

            if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
                return $path;
            }

            return asset('storage/' . ltrim($path, '/'));
        };

        $foto1 = $imageUrl($sp->dokumentasi_1 ?? null);
        $foto2 = $imageUrl($sp->dokumentasi_2 ?? null);

        $unitNumbers = is_array($sp->unit_numbers)
            ? $sp->unit_numbers
            : (json_decode($sp->unit_numbers ?? '[]', true) ?: []);

        $checks = is_array($sp->checks)
            ? $sp->checks
            : (json_decode($sp->checks ?? '{}', true) ?: []);
    @endphp

    <div class="print-container">
        <table class="document-header">
            <tbody>
                <tr>
                    <td>
                        <img src="{{ asset('dashboard/assets/images/logo-full.png') }}"
                             alt="Logo"
                             class="document-logo">
                    </td>
                    <td class="document-code">
                        FM-SE-03/01/23/09/26
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="document-title">
                        DAFTAR PERIKSA INSPEKSI DUMP TRUCK &amp; HD
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="document-subtitle">
                        Formulir ini digunakan untuk inspeksi kelengkapan dokumen, perlengkapan keselamatan, dan kondisi unit DT &amp; HD
                    </td>
                </tr>
            </tbody>
        </table>

        <table class="information-table">
            <tbody>
                <tr>
                    <td class="information-label">Tanggal / Jam</td>
                    <td>
                        {{ $sp->tanggal_jam ? Carbon::parse($sp->tanggal_jam)->format('d-m-Y H:i') : '-' }}
                    </td>
                </tr>
                <tr>
                    <td class="information-label">Lokasi / Area</td>
                    <td>{{ $sp->lokasi_area ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="information-label">Penanggung Jawab Area</td>
                    <td>{{ $sp->nik_penanggung_jawab_area ?? '-' }} | {{ $sp->nama_penanggung_jawab_area ?? '-' }}</td>
                </tr>
            </tbody>
        </table>

        <table class="inspection-table">
            <colgroup>
                <col class="number-column">
                <col class="description-column">
                <col class="code-column">
                @foreach ($unitNumbers as $unit)
                    <col class="unit-column">
                @endforeach
            </colgroup>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Item Pemeriksaan</th>
                    <th>Kode</th>
                    @foreach ($unitNumbers as $unit)
                        <th>{{ $unit }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                @foreach ($inspectionSections as $section)
                    <tr class="section-row">
                        <td colspan="{{ 3 + count($unitNumbers) }}">
                            {{ $section['title'] }}
                        </td>
                    </tr>

                    @foreach ($section['items'] as $item)
                        <tr class="item-row">
                            <td class="center">{{ $item['no'] }}</td>
                            <td>{{ $item['description'] }}</td>
                            <td class="center">{{ $item['code'] }}</td>

                            @foreach ($unitNumbers as $slot => $unit)
                                <td class="center">
                                    {{ data_get($checks, $item['no'] . '.' . $slot, '-') }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>

        <div class="inspection-note">
            Keterangan: (AA) = Stop operasi dan lakukan perbaikan; (A) = Perbaikan dalam waktu 24 jam;
            √ = Kondisi Baik; X = Kondisi tidak baik; N/A = Tidak tersedia
        </div>

        <table class="closing-table">
            <colgroup>
                <col style="width: 58%;">
                <col style="width: 18%;">
                <col style="width: 24%;">
            </colgroup>
            <tbody>
                <tr>
                    <td rowspan="10" class="closing-note">
                        <strong>Catatan / Tindak Lanjut Temuan:</strong>
                        <div style="font-weight: normal; margin-top: 5px;">
                            {{ $sp->catatan_temuan ?? '' }}
                        </div>
                    </td>
                    <th colspan="2" class="inspector-heading">Inspektor</th>
                </tr>
                <tr>
                    <th class="inspector-name">Nama</th>
                    <th class="inspector-signature">Tanda Tangan</th>
                </tr>
                @for ($i = 1; $i <= 8; $i++)
                    <tr class="inspector-row">
                        <td class="inspector-name">
                            {{ $sp->{'nama_inspektor' . $i} ?? '-' }}
                        </td>
                        <td class="inspector-signature signature-cell">
                            @if ($sp->{'qr_verified_inspektor' . $i} ?? null)
                                <img src="{{ $sp->{'qr_verified_inspektor' . $i} }}"
                                     alt="QR Verifikasi Inspektor {{ $i }}">
                            @endif
                        </td>
                    </tr>
                @endfor
            </tbody>
        </table>

        @if ($foto1 || $foto2)
            <div class="documentation-section">
                <h3 style="text-align: center;">DOKUMENTASI FOTO INSPEKSI</h3>
                <div class="documentation-grid">
                    @if ($foto1)
                        <div class="documentation-item">
                            <strong>Dokumentasi / Evidence 1</strong>
                            <br>
                            <img src="{{ $foto1 }}" alt="Dokumentasi inspeksi 1">
                        </div>
                    @endif

                    @if ($foto2)
                        <div class="documentation-item">
                            <strong>Dokumentasi / Evidence 2</strong>
                            <br>
                            <img src="{{ $foto2 }}" alt="Dokumentasi inspeksi 2">
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</body>
<script>
    window.print();
</script>
</html>
