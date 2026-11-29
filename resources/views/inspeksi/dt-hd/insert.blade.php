@include('layout.head', ['title' => 'Inspeksi Dump Truck & HD'])
@include('layout.sidebar')
@include('layout.header')

@php
    $inspectionSections = [
        [
            'title' => 'A. DOKUMEN & KESIAPAN DRIVER / OPERATOR',
            'items' => [
                ['no' => '1', 'description' => 'SIMPER driver/operator tersedia dan masih berlaku', 'code' => 'AA'],
                ['no' => '2', 'description' => 'P2H unit dilakukan dan unit dinyatakan layak operasi', 'code' => 'AA'],
                ['no' => '3', 'description' => 'Form KKH driver/operator terisi dan terverifikasi (fit to work)', 'code' => 'AA'],
                ['no' => '4', 'description' => 'SK24 tersedia dan terisi', 'code' => 'AA'],
            ],
        ],
        [
            'title' => 'B. PERLENGKAPAN KESELAMATAN & KOMUNIKASI',
            'items' => [
                ['no' => '5', 'description' => 'Radio komunikasi tersedia dan berfungsi baik', 'code' => 'AA'],
                ['no' => '6', 'description' => 'Seat belt tersedia, berfungsi, dan digunakan', 'code' => 'AA'],
                ['no' => '7', 'description' => 'Fire extinguisher / fire suppression tersedia, terisi, dan berfungsi', 'code' => 'AA'],
                ['no' => '8', 'description' => 'Klakson berfungsi baik', 'code' => 'AA'],
                ['no' => '9', 'description' => 'Back alarm berfungsi baik', 'code' => 'AA'],
                ['no' => '10', 'description' => 'Safety cone tersedia di unit', 'code' => 'A'],
                ['no' => '11', 'description' => 'Ganjal roda tersedia di unit', 'code' => 'A'],
                ['no' => '12', 'description' => 'Bendera unit terpasang', 'code' => 'A'],
            ],
        ],
        [
            'title' => 'C. LAMPU-LAMPU',
            'items' => [
                ['no' => '13', 'description' => 'Lampu sign depan kiri & kanan berfungsi', 'code' => 'AA'],
                ['no' => '14', 'description' => 'Lampu sign belakang kiri & kanan berfungsi', 'code' => 'AA'],
                ['no' => '15', 'description' => 'Lampu depan kiri & kanan berfungsi', 'code' => 'AA'],
                ['no' => '16', 'description' => 'Lampu stop kiri & kanan berfungsi', 'code' => 'AA'],
                ['no' => '17', 'description' => 'Lampu mundur berfungsi', 'code' => 'AA'],
                ['no' => '18', 'description' => 'Lampu kabut berfungsi', 'code' => 'A'],
                ['no' => '19', 'description' => 'Lampu emergency berfungsi', 'code' => 'A'],
            ],
        ],
        [
            'title' => 'D. KONDISI UNIT & VISIBILITAS',
            'items' => [
                ['no' => '20', 'description' => 'Ban depan kiri & kanan dalam kondisi baik', 'code' => 'AA'],
                ['no' => '21', 'description' => 'Spion lengkap dan dalam kondisi baik', 'code' => 'AA'],
                ['no' => '22', 'description' => 'Wiper berfungsi baik', 'code' => 'AA'],
            ],
        ],
        [
            'title' => 'E. IDENTITAS, RAMBU & PERANGKAT MONITORING',
            'items' => [
                ['no' => '23', 'description' => 'Nomor lambung terpasang dan terbaca jelas', 'code' => 'A'],
                ['no' => '24', 'description' => 'Reflektor pintu DT terpasang', 'code' => 'AA'],
                ['no' => '25', 'description' => 'Sign "Dilarang Menumpang" & "Jaga Jarak" terpasang', 'code' => 'A'],
                ['no' => '26', 'description' => 'In car camera / MDVR terpasang dan berfungsi', 'code' => 'AA'],
                ['no' => '27', 'description' => 'GPS tracking *) terpasang dan berfungsi', 'code' => 'AA'],
            ],
        ],
    ];
    $unitSlots = range(1, 7);
    $statuses = ['√' => 'Kondisi Baik', 'X' => 'Kondisi tidak baik', 'N/A' => 'Tidak tersedia'];
@endphp

<style>
    .dthd-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border: 1px solid #dee2e6;
        border-radius: 6px;
    }
    .dthd-table {
        min-width: 1120px;
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }
    .dthd-table th, .dthd-table td { border: 1px solid #333; padding: 7px 6px; vertical-align: middle; }
    .dthd-table thead th { background: #d9e2ef; text-align: center; }
    .dthd-table .section-row td { background: #e9ecef; font-weight: 700; }
    .dthd-table .item-desc { min-width: 340px; }
    .dthd-table .unit-col { min-width: 95px; text-align: center; }
    .dthd-table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
    }
    .dthd-table thead tr:nth-child(2) th {
        top: 34px;
        background: #f8f9fa;
    }
    .dthd-upload-card {
        height: 100%;
        padding: 14px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        background: #fff;
    }
    .dthd-upload-card label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
    }
    .dthd-upload-preview {
        display: none;
        width: 100%;
        max-height: 180px;
        margin-top: 10px;
        border-radius: 6px;
        object-fit: contain;
        background: #f8f9fa;
    }
    .dthd-mobile-hint { display: none; }
    .dthd-table .code-col { width: 55px; text-align: center; }
    .dthd-table input[type="radio"] { margin: 0 3px; }
    .unit-input { min-width: 90px; }
    .status-options { display: flex; flex-direction: column; gap: 5px; align-items: flex-start; }
    .status-options label { white-space: nowrap; font-size: 12px; margin: 0; }
    @media (max-width: 767px) {
        .pc-content {
            padding-right: 10px;
            padding-left: 10px;
        }

        .dthd-table-wrap {
            margin-right: -4px;
            margin-left: -4px;
            max-width: calc(100% + 8px);
        }

        .dthd-mobile-hint {
            display: block;
            font-size: 12px;
        }

        .dthd-table th,
        .dthd-table td {
            padding: 6px 5px;
            font-size: 11px;
        }

        .dthd-table .item-desc {
            min-width: 260px;
            white-space: normal;
        }

        .dthd-table .unit-col {
            min-width: 82px;
        }

        .dthd-table .code-col {
            min-width: 48px;
        }

        .dthd-table input[type="radio"] {
            width: 16px;
            height: 16px;
        }

        .dthd-upload-card {
            padding: 12px;
        }

        #btnSubmitDthd {
            width: 100%;
        }
    }
</style>

<section class="pc-container">
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-12">
                        <h3>Form Inspeksi Dump Truck &amp; HD</h3>
                        <p class="text-muted mb-0">FM-SE-03/01/23/09/26</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('inspeksi.dthd.post') }}" method="POST" enctype="multipart/form-data" id="formInspeksiDthd">
                            @csrf
                            <div class="row mb-3">
                               <div class="col-md-6 col-12 px-2 py-2">
                                   <label>Tanggal</label>
                                   <input type="datetime-local" class="form-control form-control-sm" id="tanggal_jam" name="tanggal_jam" required>
                               </div>

                               <div class="col-md-6 col-12 px-2 py-2">
                                   <label>Nama Lokasi</label>
                                   <input type="text" class="form-control form-control-sm" name="lokasi_area" required>
                               </div>

                               <div class="col-md-6 col-12 px-2 py-2">
                                   <label>Penanggung Jawab Area</label>
                                   <select class="form-control form-control-sm pb-2" id="penanggung_jawab_area" name="penanggung_jawab_area" data-trigger required>
                                       <option selected disabled></option>
                                       @foreach ($users['penanggungjawab'] as $penanggungjawab)
                                           <option value="{{ $penanggungjawab->nik }}">{{ $penanggungjawab->name }} ({{ $penanggungjawab->nik }})</option>
                                       @endforeach
                                   </select>
                               </div>
                            </div>
                           
                            <div class="alert alert-info">
                                Isi nomor unit pada kolom yang digunakan. Maksimal 7 unit dalam satu kali inspeksi.
                                Pilih satu kondisi untuk setiap item pemeriksaan pada masing-masing unit.
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="mb-0">Daftar Periksa Inspeksi</h5>
                                <span class="text-muted small">Maksimal 7 unit</span>
                            </div>

                            <p class="dthd-mobile-hint text-muted mb-2">
                                Geser tabel ke kanan atau kiri untuk melihat seluruh kolom unit.
                            </p>

                            <div class="dthd-table-wrap">
                                <table class="dthd-table">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" style="width:45px">No</th>
                                            <th rowspan="2">Item Pemeriksaan</th>
                                            <th rowspan="2" class="code-col">Kode</th>
                                            @foreach ($unitSlots as $unit)
                                                <th class="unit-col">No Unit {{ $unit }}</th>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            @foreach ($unitSlots as $unit)
                                                <th class="unit-col">
                                                    <input type="text" class="form-control form-control-sm unit-input"
                                                           name="unit_numbers[{{ $unit }}]"
                                                           value="{{ old('unit_numbers.'.$unit) }}"
                                                           placeholder="Nomor unit">
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($inspectionSections as $section)
                                            <tr class="section-row">
                                                <td colspan="10">{{ $section['title'] }}</td>
                                            </tr>
                                            @foreach ($section['items'] as $item)
                                                <tr>
                                                    <td class="text-center">{{ $item['no'] }}</td>
                                                    <td class="item-desc">{{ $item['description'] }}</td>
                                                    <td class="code-col">{{ $item['code'] }}</td>
                                                    @foreach ($unitSlots as $unit)
                                                        <td class="unit-col">
                                                            <div class="status-options">
                                                                @foreach ($statuses as $value => $label)
                                                                    <label>
                                                                        <input type="radio"
                                                                               name="checks[{{ $item['no'] }}][{{ $unit }}]"
                                                                               value="{{ $value }}"
                                                                               {{ old('checks.'.$item['no'].'.'.$unit) === $value ? 'checked' : '' }}>
                                                                        {{ $value }}
                                                                    </label>
                                                                @endforeach
                                                            </div>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                <h5 class="mb-3">Dokumentasi / Evidence</h5>
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <div class="dthd-upload-card">
                                            <label for="dokumentasi_1">Dokumentasi / Evidence 1</label>
                                            <input type="file"
                                                   class="form-control form-control-sm"
                                                   id="dokumentasi_1"
                                                   name="dokumentasi_1"
                                                   accept="image/jpeg,image/png,image/webp">
                                            <small class="text-muted">Format JPG, PNG, atau WEBP. Maksimal 5 MB.</small>
                                            <img id="preview_dokumentasi_1" class="dthd-upload-preview" alt="Preview dokumentasi 1">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="dthd-upload-card">
                                            <label for="dokumentasi_2">Dokumentasi / Evidence 2</label>
                                            <input type="file"
                                                   class="form-control form-control-sm"
                                                   id="dokumentasi_2"
                                                   name="dokumentasi_2"
                                                   accept="image/jpeg,image/png,image/webp">
                                            <small class="text-muted">Opsional. Format JPG, PNG, atau WEBP. Maksimal 5 MB.</small>
                                            <img id="preview_dokumentasi_2" class="dthd-upload-preview" alt="Preview dokumentasi 2">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <label for="catatan_temuan" class="form-label fw-semibold">Catatan / Tindak Lanjut Temuan</label>
                                <textarea class="form-control form-control-sm" id="catatan_temuan"
                                          name="catatan_temuan" rows="4">{{ old('catatan_temuan') }}</textarea>
                            </div>

                            <hr class="my-4">
                            <h5>Inspektor</h5>
                            <div class="row">
                                @for ($i = 1; $i <= 8; $i++)
                                    <div class="col-md-6 col-12 mb-3">
                                        <label for="inspektor{{ $i }}" class="form-label">Inspektor {{ $i }}</label>
                                        <select class="form-select form-select-sm" id="inspektor{{ $i }}"
                                                name="inspektor{{ $i }}" {{ $i === 1 ? 'required' : '' }} data-trigger>
                                            <option value="">Pilih Inspektor {{ $i }}</option>
                                            @foreach ($users['inspektor'] as $user)
                                                <option value="{{ $user->nik }}"
                                                    {{ old('inspektor'.$i) == $user->nik ? 'selected' : '' }}>
                                                    {{ $user->nik }} - {{ $user->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endfor
                            </div>

                            <div class="alert alert-secondary small">
                                <strong>Keterangan:</strong>
                                (AA) = Stop operasi dan lakukan perbaikan;
                                (A) = Perbaikan dalam waktu 24 jam;
                                √ = Kondisi Baik;
                                X = Kondisi tidak baik;
                                N/A = Tidak tersedia.
                            </div>

                            <div class="text-center mt-3">
                                    <button type="submit" class="btn btn-primary btn-lg px-5 py-2" id="submitButtonInspeksiAreaOffice">Submit</button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('layout.footer')

<script>
    document.getElementById('formInspeksiDthd').addEventListener('submit', function (event) {
        const form = this;
        const unitInputs = [...form.querySelectorAll('input[name^="unit_numbers["]')];
        const usedUnits = unitInputs.filter(input => input.value.trim() !== '');

        if (usedUnits.length === 0) {
            event.preventDefault();
            alert('Isi minimal satu nomor unit.');
            return;
        }

        const missingUnit = usedUnits.find(input => {
            const unitNo = input.name.match(/\[(\d+)\]/)[1];
            const radios = [...form.querySelectorAll(`input[name^="checks["][name$="[${unitNo}]"]`)];
            const groups = [...new Set(radios.map(radio => radio.name))];
            return groups.some(group => !form.querySelector(`input[name="${group}"]:checked`));
        });

        if (missingUnit) {
            event.preventDefault();
            alert('Lengkapi seluruh item pemeriksaan untuk setiap unit yang nomor unitnya diisi.');
            missingUnit.focus();
            return;
        }

        const button = document.getElementById('btnSubmitDthd');
        button.disabled = true;
        button.innerText = 'Processing...';
    });
</script>


<script>
    ['dokumentasi_1', 'dokumentasi_2'].forEach(function (fieldId) {
        const input = document.getElementById(fieldId);
        const preview = document.getElementById('preview_' + fieldId);

        input.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                preview.removeAttribute('src');
                preview.style.display = 'none';
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file maksimal 5 MB.');
                this.value = '';
                preview.removeAttribute('src');
                preview.style.display = 'none';
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        });
    });
</script>
