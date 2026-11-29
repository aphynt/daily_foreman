@include('layout.head', ['title' => 'Preview Inspeksi Dump Truck & HD'])
@include('layout.sidebar')
@include('layout.header')

@php
    use Carbon\Carbon;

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
@endphp

<style>
    .dthd-preview-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .dthd-preview-table th,
    .dthd-preview-table td {
        padding: 6px;
        border: 1px solid #333;
        vertical-align: middle;
    }

    .dthd-preview-table th {
        background: #e9ecef;
        text-align: center;
    }

    .dthd-preview-table .section td {
        background: #e9ecef;
        font-weight: bold;
    }

    .dthd-signatures {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-top: 25px;
    }

    .dthd-signature {
        min-height: 130px;
        padding: 10px;
        border: 1px solid #ddd;
        text-align: center;
    }

    .dthd-signature img {
        width: 90px;
        height: 90px;
        object-fit: contain;
    }

    .dthd-documentation {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-top: 12px;
    }

    .dthd-documentation img {
        width: 100%;
        max-height: 320px;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        object-fit: contain;
    }

    @media (max-width: 767px) {
        .dthd-preview-table-wrap {
            overflow-x: auto;
        }

        .dthd-preview-table {
            min-width: 1000px;
        }

        .dthd-signatures {
            grid-template-columns: repeat(2, 1fr);
        }

        .dthd-documentation {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="pc-container">
    <div class="pc-content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Inspeksi Dump Truck &amp; HD</h3>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row mb-3 align-items-center">
                    <div class="col-md-6">
                        <img src="{{ asset('dashboard/assets/images/logo-full.png') }}"
                             alt="Logo"
                             style="max-width: 190px;">
                    </div>

                    <div class="col-md-6 text-md-end">
                        FM-SE-03/01/23/09/26
                    </div>
                </div>

                <h4 class="text-center mb-3">
                    DAFTAR PERIKSA INSPEKSI DUMP TRUCK &amp; HD
                </h4>

                <div class="row mb-3">
                    <div class="col-sm-4 mb-2">
                        <div class="border rounded p-3 h-100">
                            <h6 class="mb-0">Tanggal:</h6>
                            <h5>{{ $sp->tanggal_jam ? Carbon::parse($sp->tanggal_jam)->locale('id')->isoFormat('dddd, D MMMM YYYY') : '-' }}</h5>
                        </div>
                    </div>

                    <div class="col-sm-4 mb-2">
                        <div class="border rounded p-3 h-100">
                            <h6 class="mb-0">Nama Lokasi:</h6>
                            <h5>{{ $sp->lokasi_area ?? '-' }}</h5>
                        </div>
                    </div>

                    <div class="col-sm-4 mb-2">
                        <div class="border rounded p-3 h-100">
                            <h6 class="mb-0">Penanggung Jawab Area:</h6>
                            <h5>{{ $sp->nik_penanggung_jawab_area ?? '-' }} | {{ $sp->nama_penanggung_jawab_area ?? '-' }}</h5>
                        </div>
                    </div>
                </div>

                <div class="dthd-preview-table-wrap">
                    <table class="dthd-preview-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Item Pemeriksaan</th>
                                <th>Kode</th>
                                @foreach ($sp->unit_numbers as $unit)
                                    <th>{{ $unit }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($inspectionSections as $section)
                                <tr class="section">
                                    <td colspan="{{ 3 + count($sp->unit_numbers) }}">
                                        {{ $section['title'] }}
                                    </td>
                                </tr>

                                @foreach ($section['items'] as $item)
                                    <tr>
                                        <td class="text-center">{{ $item['no'] }}</td>
                                        <td>{{ $item['description'] }}</td>
                                        <td class="text-center">{{ $item['code'] }}</td>

                                        @foreach ($sp->unit_numbers as $slot => $unit)
                                            <td class="text-center">
                                                {{ data_get($sp->checks, $item['no'] . '.' . $slot, '-') }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <strong>Catatan / Tindak Lanjut Temuan:</strong>
                    <p class="mb-0">{{ $sp->catatan_temuan ?? '-' }}</p>
                </div>

                @if ($foto1 || $foto2)
                    <h5 class="mt-4">Dokumentasi / Evidence</h5>
                    <div class="dthd-documentation">
                        @if ($foto1)
                            <div>
                                <strong>Dokumentasi 1</strong>
                                <a href="{{ $foto1 }}" target="_blank">
                                    <img src="{{ $foto1 }}" alt="Dokumentasi inspeksi 1">
                                </a>
                            </div>
                        @endif

                        @if ($foto2)
                            <div>
                                <strong>Dokumentasi 2</strong>
                                <a href="{{ $foto2 }}" target="_blank">
                                    <img src="{{ $foto2 }}" alt="Dokumentasi inspeksi 2">
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                <h5 class="mt-4">Inspektor</h5>

                <div class="dthd-signatures">
                    @for ($i = 1; $i <= 8; $i++)
                        @if ($sp->{'nik_inspektor' . $i})
                            <div class="dthd-signature">
                                <strong>Inspektor {{ $i }}</strong>
                                <div>{{ $sp->{'nama_inspektor' . $i} ?? '-' }}</div>
                                <small>{{ $sp->{'nik_inspektor' . $i} }}</small>

                                <div class="mt-2">
                                    @if ($sp->{'qr_verified_inspektor' . $i})
                                        <img src="{{ $sp->{'qr_verified_inspektor' . $i} }}"
                                             alt="QR Verifikasi Inspektor {{ $i }}">
                                    @else
                                        <div style="height: 90px;"></div>
                                    @endif
                                </div>

                                <small>
                                    {{ $sp->{'date_verified_inspektor' . $i}
                                        ? Carbon::parse($sp->{'date_verified_inspektor' . $i})->format('d-m-Y H:i')
                                        : 'Belum diverifikasi' }}
                                </small>
                            </div>
                        @endif
                    @endfor
                </div>
                 <div class="card-body p-3">
                    <ul class="list-inline ms-auto mb-0 d-flex justify-content-end flex-wrap">

                        <li class="list-inline-item align-bottom me-2">
                            <a href="javascript:void(0)"
                            onclick="window.history.back()"
                            class="btn btn-light border rounded-pill px-3 py-2 shadow-sm d-flex align-items-center gap-2">
                                <i class="ti ti-arrow-left"></i>
                                <span>Kembali</span>
                            </a>
                        </li>

                        {{-- <li class="list-inline-item align-bottom me-2">
                            <a href="#" onclick="window.history.back()" class="avtar avtar-s btn-link-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><defs><path id="stashArrowReplyDuotone0" fill="currentColor" d="M10.296 6.889L4.833 11.18a.5.5 0 0 0 0 .786l5.463 4.292a.5.5 0 0 0 .801-.482l-.355-1.955c5.016-1.204 7.108 1.494 7.914 3.235c.118.254.614.205.64-.073c.645-7.201-4.082-8.244-8.57-7.567l.371-2.046a.5.5 0 0 0-.8-.482"/></defs><use href="#stashArrowReplyDuotone0" opacity="0.5"/><use href="#stashArrowReplyDuotone0" fill-opacity="0.5" fill-rule="evenodd" clip-rule="evenodd"/><path fill="currentColor" d="m4.833 11.18l-.308-.392zm5.463-4.291l.31.393zm-5.463 5.078l-.308.393zm5.463 4.292l-.309.394zm.801-.482l.492-.09zm-.355-1.955l-.492.09a.5.5 0 0 1 .375-.576zm7.914 3.235l-.453.21zm.64-.073l-.498-.045zm-8.57-7.567l.074.494a.5.5 0 0 1-.567-.583zm.371-2.046l.492.09zm-6.572 3.417l5.462-4.293l.618.787l-5.463 4.292zm0 1.572a1 1 0 0 1 0-1.572l.617.786zm5.462 4.293L4.525 12.36l.617-.786l5.463 4.292zm1.602-.966c.165.906-.878 1.534-1.602.966l.618-.787zm-.355-1.954l.355 1.954l-.984.18l-.355-1.955zm-.609-.397c2.614-.627 4.528-.249 5.908.57c1.367.81 2.148 2.016 2.577 2.941l-.907.42c-.378-.815-1.046-1.829-2.18-2.501c-1.122-.665-2.762-1.034-5.164-.457zm8.485 3.511a.23.23 0 0 0-.114-.116c-.024-.01-.037-.008-.04-.008a.1.1 0 0 0-.058.028a.27.27 0 0 0-.1.188l.996.09c-.044.486-.481.661-.73.688c-.252.027-.676-.049-.861-.45zm-.312.092c.312-3.488-.68-5.332-2.134-6.273c-1.506-.975-3.657-1.087-5.864-.755l-.15-.988c2.282-.344 4.739-.274 6.557.903c1.87 1.211 2.92 3.489 2.587 7.202zm-7.209-9.478l-.372 2.046l-.984-.18l.372-2.045zm-1.602-.966c.724-.568 1.767.06 1.602.966l-.984-.18z"/></svg>
                            </a>
                        </li>

                        <li class="list-inline-item align-bottom me-2">
                            <a href="{{ route('klkh.area-office.download', $sp->uuid) }}" target="_blank" class="avtar avtar-s btn-link-secondary">
                                <i class="ph-duotone ph-download-simple f-22"></i>
                            </a>
                        </li> --}}

                        <li class="list-inline-item align-bottom me-2">
                            <a href="{{ route('inspeksi.dthd.cetak', $sp->uuid) }}" target="_blank" class="avtar avtar-s btn-link-secondary">
                                <i class="ph-duotone ph-printer f-22"></i>
                            </a>
                        </li> 

                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

@include('layout.footer')
