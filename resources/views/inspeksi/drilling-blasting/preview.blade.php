@include('layout.head', ['title' => 'Preview Inspeksi Drilling & Blasting'])
@include('layout.sidebar')
@include('layout.header')

@php
    use Illuminate\Support\Str;

    $fmt = function ($value, $unit = '') {
        return ($value !== null && $value !== '')
            ? trim($value . ' ' . $unit)
            : '-';
    };

    $imageUrl = function ($path) {
        if (!$path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    };

    $foto1 = $imageUrl($sp->dokumentasi_1 ?? null);
    $foto2 = $imageUrl($sp->dokumentasi_2 ?? null);

    $inspektor = [];
    for ($i = 1; $i <= 4; $i++) {
        if ($sp->{"inspektor{$i}"} ?? null) {
            $inspektor[] = [
                'nama' => $sp->{"nama_inspektor{$i}"} ?? '-',
                'nik' => $sp->{"inspektor{$i}"},
            ];
        }
    }

    $bagianA = [
        ['1', 'Kondisi Lokasi Blasting', 'Kering, Berair/Genangan, Berlumpur, Datar, Miring, Bergelombang, Berdebu, Tidak Berdebu', is_array($sp->kondisi_lokasi ?? null) ? implode(', ', $sp->kondisi_lokasi) : ($sp->kondisi_lokasi ?? '-')],
        ['2', 'Tanggul', '1M / <1M', $sp->tanggul],
        ['3', 'Sign Drilling/Blasting', 'Ada / Tidak Ada', $sp->sign_drilling_blasting],
        ['4', 'Safety Line Pintu Masuk', 'Ada / Tidak Ada', $sp->safety_line],
        ['5', 'Lokasi Dekat Slope', 'Ya / Tidak', $sp->dekat_slope],
        ['6', 'Lokasi Dekat Batubara', 'Ya / Tidak', $sp->dekat_batubara],
    ];

    $bagianB = [
        ['1', 'Burden (B)', 'M', $fmt($sp->burden, 'M')],
        ['2', 'Spacing (S)', 'M', $fmt($sp->spacing, 'M')],
        ['3', 'Kedalaman (L)', 'M', $fmt($sp->kedalaman, 'M')],
        ['4', 'Jumlah Lubang', 'Lubang', $fmt($sp->jumlah_lubang, 'Lubang')],
        ['5', 'Kondisi Lubang', '-', $fmt($sp->kondisi_lubang)],
        ['6', 'Jarak Row Pertama dari Slope', '-', $fmt($sp->jarak_slope)],
        ['7', 'Jarak Row Pertama dari Batubara', '-', $fmt($sp->jarak_batubara)],
    ];

    $bagianC = [
        ['1', 'Jenis Bahan Peledak', '-', $fmt($sp->jenis_handak)],
        ['2', 'Kedalaman Isian Handak', 'M', $fmt($sp->kedalaman_isian, 'M')],
        ['3', 'Tinggi Stemming', 'M', $fmt($sp->tinggi_stemming, 'M')],
        ['4', 'Waktu Charging per Hole', 'Sec', $fmt($sp->waktu_charging_per_hole, 'Sec')],
        ['5', 'Manuver MPU Charging to Hole', 'Sec', $fmt($sp->manuver_mpu, 'Sec')],
        ['6', 'Total Waktu Charging', 'Min', $fmt($sp->total_waktu_charging, 'Min')],
        ['7', 'Waktu Kedatangan MPU/EDU', 'Wita', $fmt($sp->waktu_kedatangan_mpu, 'Wita')],
    ];
@endphp

<style>
    .db-preview .preview-card {
        margin-bottom: 18px;
        border: 1px solid #dce2e8;
        border-radius: 8px;
        background: #fff;
        overflow: hidden;
    }

    .db-preview .preview-card-header {
        padding: 12px 16px;
        background: #edf2f7;
        color: #263746;
        font-weight: 700;
        border-bottom: 1px solid #dce2e8;
    }

    .db-preview .preview-card-body {
        padding: 16px;
    }


    .db-preview .preview-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .db-preview .preview-actions .btn-preview {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 8px 15px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease;
    }

    .db-preview .preview-actions .btn-back {
        color: #465466;
        background: #fff;
        border-color: #d5dce4;
    }

    .db-preview .preview-actions .btn-back:hover {
        color: #263746;
        background: #f1f4f7;
        border-color: #bdc7d2;
    }

    .db-preview .preview-actions .btn-print {
        color: #fff;
        background: #173b5e;
        border-color: #173b5e;
    }

    .db-preview .preview-actions .btn-print:hover {
        color: #fff;
        background: #102d49;
        border-color: #102d49;
        box-shadow: 0 3px 8px rgba(23, 59, 94, .2);
    }

    .db-preview .preview-actions .btn-preview:focus-visible {
        outline: 3px solid rgba(45, 112, 173, .25);
        outline-offset: 2px;
    }

    .db-preview .preview-actions .btn-preview i {
        font-size: 16px;
        line-height: 1;
    }

    .db-preview .preview-header {
        padding: 8px 4px 14px;
        border-bottom: 1px solid #cfd6dd;
        margin-bottom: 16px;
    }

    .db-preview .preview-logo {
        display: block;
        max-width: 160px;
        width: 100%;
        height: auto;
    }

    .db-preview .document-code {
        font-size: 13px;
        font-weight: 700;
        text-align: right;
    }

    .db-preview .preview-title {
        margin: 16px 0 20px;
        font-size: 19px;
        line-height: 1.4;
        font-weight: 700;
        text-align: center;
        color: #263746;
    }

    .db-preview .info-box {
        height: 100%;
        min-height: 88px;
        padding: 12px 14px;
        border: 1px solid #dce2e8;
        border-radius: 7px;
        background: #fff;
    }

    .db-preview .info-label {
        margin-bottom: 6px;
        color: #687789;
        font-size: 12px;
        font-weight: 600;
    }

    .db-preview .info-value {
        color: #202b36;
        font-size: 15px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .db-preview .inspection-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .db-preview .inspection-table th,
    .db-preview .inspection-table td {
        padding: 9px 10px;
        border: 1px solid #d8dee5;
        vertical-align: middle;
    }

    .db-preview .inspection-table thead th {
        background: #e8eef5;
        color: #263746;
        text-align: center;
        font-weight: 700;
    }

    .db-preview .inspection-table tbody td:first-child {
        width: 55px;
        text-align: center;
    }

    .db-preview .inspection-table .section-row td {
        background: #f1f4f7;
        font-weight: 700;
        color: #263746;
    }

    .db-preview .inspection-table .result-cell {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .db-preview .standard-box {
        margin-top: 14px;
        padding: 12px 14px;
        border: 1px solid #dce2e8;
        border-radius: 7px;
        background: #f8fafc;
        line-height: 1.7;
    }

    .db-preview .note-content {
        min-height: 54px;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .db-preview .photo-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .db-preview .photo-card {
        padding: 10px;
        border: 1px solid #dce2e8;
        border-radius: 7px;
        text-align: center;
    }

    .db-preview .photo-card img {
        display: block;
        width: 100%;
        max-height: 320px;
        object-fit: contain;
        border-radius: 5px;
        background: #f4f6f8;
    }

    .db-preview .photo-meta {
        padding-top: 8px;
        color: #687789;
        font-size: 12px;
        font-weight: 600;
    }

    .db-preview .verification-box {
        height: 100%;
        padding: 14px;
        border: 1px solid #dce2e8;
        border-radius: 7px;
    }

    .db-preview .verification-box h6 {
        margin-bottom: 12px;
        font-weight: 700;
    }

    .db-preview .verification-signature {
        display: block;
        max-width: 100px;
        max-height: 65px;
        margin: 0 auto 10px;
        object-fit: contain;
    }

    .db-preview .verification-name {
        margin-bottom: 4px;
        font-weight: 700;
    }

    .db-preview .verification-note {
        margin: 10px 0 0;
        color: #687789;
        font-size: 13px;
    }

    @media (max-width: 767.98px) {
        .db-preview .preview-title {
            font-size: 16px;
        }

        .db-preview .photo-grid {
            grid-template-columns: 1fr;
        }

        .db-preview .inspection-table {
            min-width: 680px;
        }

        .db-preview .info-value {
            font-size: 14px;
        }
    }
</style>

<section class="pc-container">
    <div class="pc-content db-preview">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="preview-actions">
                <a href="{{ route('inspeksi.drillingblasting') }}" class="btn-preview btn-back">
                    Kembali
                </a>
                <a href="{{ route('inspeksi.drillingblasting.cetak', $sp->uuid) }}" target="_blank" class="btn-preview btn-print">
                    <i class="ph-duotone ph-printer"></i>
                    <span>Cetak</span>
                </a>
            </div>
        </div>

        <div class="preview-header">
            <div class="row align-items-center">
                <div class="col-6">
                    <img src="{{ asset('dashboard/assets/images/logo-full.png') }}" class="preview-logo" alt="Logo">
                </div>
                <div class="col-6 document-code">
                    FM-ENG-DB-19/02/25/11/26
                </div>
            </div>
            <h5 class="preview-title">INSPEKSI KEGIATAN DRILLING &amp; BLASTING</h5>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="info-box">
                    <div class="info-label">Tanggal</div>
                    <div class="info-value">{{ $sp->tanggal ? \Carbon\Carbon::parse($sp->tanggal)->locale('id')->isoFormat('dddd, D MMMM YYYY') : '-' }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="info-box">
                    <div class="info-label">Waktu</div>
                    <div class="info-value">{{ $sp->waktu ?: '-' }} Wita</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="info-box">
                    <div class="info-label">Lokasi</div>
                    <div class="info-value">{{ $sp->lokasi ?: '-' }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="info-box">
                    <div class="info-label">Cuaca</div>
                    <div class="info-value">{{ $sp->cuaca ?: '-' }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="info-box">
                    <div class="info-label">Pit</div>
                    <div class="info-value">{{ $sp->pit ?: '-' }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="info-box">
                    <div class="info-label">PIC</div>
                    <div class="info-value">{{ $sp->nama_pic ?: '-' }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-6">
                <div class="info-box">
                    <div class="info-label">Inspektor</div>
                    <div class="info-value">
                        @forelse($inspektor as $item)
                            <div>{{ $item['nama'] }} ({{ $item['nik'] }})</div>
                        @empty
                            -
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="preview-card">
            <div class="preview-card-header">A. Inspeksi Keadaan Lokasi Blasting</div>
            <div class="preview-card-body">
                <div class="table-responsive">
                    <table class="inspection-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Point Yang Diperiksa</th>
                                <th>Parameter</th>
                                <th>Hasil Inspeksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bagianA as $row)
                                <tr>
                                    <td>{{ $row[0] }}</td>
                                    <td>{{ $row[1] }}</td>
                                    <td>{{ $row[2] }}</td>
                                    <td class="result-cell">{{ $row[3] ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="standard-box">
                    <strong>Keterangan Lokasi Blasting:</strong><br>
                    {!! nl2br(e($sp->keterangan_lokasi ?: '-')) !!}
                </div>
            </div>
        </div>

        <div class="preview-card">
            <div class="preview-card-header">B. Inspeksi Geometri Pengeboran</div>
            <div class="preview-card-body">
                <div class="table-responsive">
                    <table class="inspection-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Point Yang Diperiksa</th>
                                <th>Parameter</th>
                                <th>Hasil Inspeksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bagianB as $row)
                                <tr>
                                    <td>{{ $row[0] }}</td>
                                    <td>{{ $row[1] }}</td>
                                    <td>{{ $row[2] }}</td>
                                    <td class="result-cell">{{ $row[3] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="standard-box">
                    <strong>Standar Parameter</strong><br>
                    Geometri: ANFO 7 × 8 × 8 | Emulsion 8 × 9 × 8<br>
                    Distance: Hole to Slope 16 × 6 M | Hole to Coal 6 × 6 M<br>
                    Stemming: 3,5–4,0 M (ANFO) | 4,25–4,5 M (Emulsion)
                </div>
            </div>
        </div>

        <div class="preview-card">
            <div class="preview-card-header">C. Inspeksi Proses Charging</div>
            <div class="preview-card-body">
                <div class="table-responsive">
                    <table class="inspection-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Point Yang Diperiksa</th>
                                <th>Parameter</th>
                                <th>Hasil Inspeksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bagianC as $row)
                                <tr>
                                    <td>{{ $row[0] }}</td>
                                    <td>{{ $row[1] }}</td>
                                    <td>{{ $row[2] }}</td>
                                    <td class="result-cell">{{ $row[3] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="preview-card">
            <div class="preview-card-header">Temuan Inspeksi</div>
            <div class="preview-card-body">
                <div class="note-content">{!! nl2br(e($sp->temuan_inspeksi ?: '-')) !!}</div>
            </div>
        </div>

        <div class="preview-card">
            <div class="preview-card-header">Dokumentasi / Evidence</div>
            <div class="preview-card-body">
                @if($foto1 || $foto2)
                    <div class="photo-grid">
                        @if($foto1)
                            <div class="photo-card">
                                <a href="{{ $foto1 }}" target="_blank">
                                    <img src="{{ $foto1 }}" alt="Dokumentasi 1">
                                </a>
                                <div class="photo-meta">Dokumentasi / Evidence 1</div>
                            </div>
                        @endif
                        @if($foto2)
                            <div class="photo-card">
                                <a href="{{ $foto2 }}" target="_blank">
                                    <img src="{{ $foto2 }}" alt="Dokumentasi 2">
                                </a>
                                <div class="photo-meta">Dokumentasi / Evidence 2</div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-muted">Tidak ada dokumentasi.</div>
                @endif
            </div>
        </div>

        <div class="row g-3 mb-4">
            @foreach([
                ['label' => 'Inspektor 1', 'nama' => $sp->nama_inspektor1 ?? '-', 'verified' => $sp->verified_inspektor1 ?? null, 'catatan' => $sp->catatan_verified_inspektor1 ?? null],
                ['label' => 'Inspektor 2', 'nama' => $sp->nama_inspektor2 ?? '-', 'verified' => $sp->verified_inspektor2 ?? null, 'catatan' => $sp->catatan_verified_inspektor2 ?? null],
                ['label' => 'Inspektor 3', 'nama' => $sp->nama_inspektor3 ?? '-', 'verified' => $sp->verified_inspektor3 ?? null, 'catatan' => $sp->catatan_verified_inspektor3 ?? null],
                ['label' => 'Inspektor 4', 'nama' => $sp->nama_inspektor4 ?? '-', 'verified' => $sp->verified_inspektor4 ?? null, 'catatan' => $sp->catatan_verified_inspektor4 ?? null],
            ] as $verifikator)
                @if($sp->{'inspektor'.substr($verifikator['label'], -1)} ?? null)
                    <div class="col-sm-6 col-xl-3">
                        <div class="verification-box">
                            <h6>{{ $verifikator['label'] }}</h6>
                            @if($verifikator['verified'])
                                <div class="text-center">
                                    <img src="{{ $verifikator['verified'] }}" class="verification-signature" alt="Verifikasi">
                                </div>
                            @endif
                            <div class="verification-name">{{ $verifikator['nama'] }}</div>
                            @if($verifikator['catatan'])
                                <p class="verification-note">{{ $verifikator['catatan'] }}</p>
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="preview-card">
            <div class="preview-card-header">Tembusan Hasil Inspeksi</div>
            <div class="preview-card-body">
                1. {{ $sp->tembusan1 ?: '-' }}<br>
                2. {{ $sp->tembusan2 ?: '-' }}
            </div>
        </div>
    </div>
</section>

@include('layout.footer')
