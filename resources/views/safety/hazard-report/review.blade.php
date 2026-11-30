@include('layout.head', ['title' => 'Hazard Report'])
@include('layout.sidebar')
@include('layout.header')

<style>
    .center-checkbox {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
    }

    .card-modern {
        border: none;
        border-radius: 14px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    .section-title {
        font-weight: 600;
        font-size: 15px;
        margin-bottom: 10px;
        color: #555;
    }

    .form-control,
    .form-select {
        border-radius: 10px;
        padding: 10px 12px;
        border: 1px solid #e4e6ef;
        transition: all .2s;
        color: black;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.15);
    }

    textarea.form-control {
        min-height: 90px;
    }

    .form-label {
        font-weight: 500;
        color: #444;
    }

    .btn-modern {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border: none;
        padding: 12px 30px;
        font-size: 16px;
        border-radius: 10px;
        color: white;
        font-weight: 600;
        transition: all .2s;
    }

    .btn-modern:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
        color: white;
    }

    .form-title {
        font-weight: 700;
        font-size: 24px;
        margin-bottom: 15px;
    }

    .evidence-thumb {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }
    .hazard-checklist-wrapper {
        animation: hazardFadeIn .25s ease;
    }

    @keyframes hazardFadeIn {
        from {
            opacity: 0;
            transform: translateY(-5px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hazard-checklist-card {
        border: 1px solid #e4e6ef;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;

        box-shadow:
            0 3px 8px rgba(0, 0, 0, 0.03),
            0 8px 24px rgba(0, 0, 0, 0.04);
    }

    .hazard-checklist-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        background: linear-gradient(
            135deg,
            rgba(37, 99, 235, 0.08),
            rgba(79, 70, 229, 0.04)
        );
        border-bottom: 1px solid #e4e6ef;
    }

    .hazard-checklist-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #2563eb;
        color: #ffffff;
        flex-shrink: 0;
    }

    .hazard-checklist-icon i {
        font-size: 21px;
    }

    .hazard-checklist-title {
        font-size: 15px;
        font-weight: 700;
        color: #212529;
    }

    .hazard-checklist-subtitle {
        margin-top: 2px;
        font-size: 12px;
        color: #6c757d;
    }

    .hazard-checklist-body {
        padding: 14px;
    }

    .hazard-check-item {
        position: relative;
        width: 100%;
        min-height: 52px;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 10px 12px;
        margin: 0;
        border: 1px solid #e4e6ef;
        border-radius: 10px;
        background: #ffffff;
        cursor: pointer;
        transition: all .18s ease;
        user-select: none;
    }

    .hazard-check-item:hover {
        border-color: #93b4f5;
        background: #f7faff;
        transform: translateY(-1px);
        box-shadow: 0 3px 9px rgba(37, 99, 235, 0.08);
    }

    .hazard-checkbox {
        position: relative;
        flex: 0 0 auto;
    }

    .hazard-checkbox input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .custom-checkmark {
        width: 21px;
        height: 21px;
        border: 2px solid #c5cad3;
        border-radius: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        transition: all .18s ease;
    }

    .custom-checkmark i {
        font-size: 14px;
        color: #ffffff;
        opacity: 0;
        transform: scale(.5);
        transition: all .15s ease;
    }

    .hazard-checkbox input:checked + .custom-checkmark {
        border-color: #2563eb;
        background: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
    }

    .hazard-checkbox input:checked + .custom-checkmark i {
        opacity: 1;
        transform: scale(1);
    }

    .hazard-check-item:has(
        .hazard-checkbox input:checked
    ) {
        border-color: #87adf8;
        background: #f3f7ff;
    }

    .hazard-check-text {
        flex: 1;
        color: #343a40;
        font-size: 13px;
        line-height: 1.4;
        font-weight: 500;
    }

    .print-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 42px;
        padding: 0 18px;
        border: 1px solid #174a7e;
        border-radius: 10px;
        background: linear-gradient(135deg, #1e5b91 0%, #123d68 100%);
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .15px;
        box-shadow: 0 3px 8px rgba(18, 61, 104, .18);
        transition: all .2s ease;
        white-space: nowrap;
    }

    .print-btn i {
        font-size: 14px;
    }

    .print-btn:hover {
        background: linear-gradient(135deg, #174a7e 0%, #0d3155 100%);
        border-color: #0d3155;
        color: #fff;
        box-shadow: 0 5px 12px rgba(18, 61, 104, .25);
        transform: translateY(-1px);
    }

    .print-btn:focus,
    .print-btn:focus-visible {
        outline: 3px solid rgba(37, 99, 235, .22);
        outline-offset: 2px;
        color: #fff;
    }

    .print-btn:active {
        transform: translateY(0);
        box-shadow: 0 2px 5px rgba(18, 61, 104, .18);
    }

    @media (max-width: 576px) {
        .print-btn {
            min-height: 40px;
            padding: 0 13px;
            font-size: 12px;
        }
    }

    [data-pc-theme="dark"] .hazard-checklist-card,
    [data-bs-theme="dark"] .hazard-checklist-card {
        background: #212936;

        border-color: #3a4553;
    }

    [data-pc-theme="dark"] .hazard-checklist-header,
    [data-bs-theme="dark"] .hazard-checklist-header {
        background: #263242;

        border-color: #3a4553;
    }

    [data-pc-theme="dark"] .hazard-checklist-title,
    [data-bs-theme="dark"] .hazard-checklist-title {
        color: #f8f9fa;
    }

    [data-pc-theme="dark"] .hazard-checklist-subtitle,
    [data-bs-theme="dark"] .hazard-checklist-subtitle {
        color: #adb5bd;
    }

    [data-pc-theme="dark"] .hazard-check-item,
    [data-bs-theme="dark"] .hazard-check-item {
        background: #212936;

        border-color: #3a4553;
    }

    [data-pc-theme="dark"] .hazard-check-item:hover,
    [data-bs-theme="dark"] .hazard-check-item:hover {
        background: #273243;

        border-color: #557092;
    }

    [data-pc-theme="dark"] .hazard-check-text,
    [data-bs-theme="dark"] .hazard-check-text {
        color: #e9ecef;
    }

    [data-pc-theme="dark"] .custom-checkmark,
    [data-bs-theme="dark"] .custom-checkmark {
        background: #18212d;

        border-color: #66717f;
    }

    [data-pc-theme="dark"]
    .hazard-checkbox input:checked + .custom-checkmark,
    [data-bs-theme="dark"]
    .hazard-checkbox input:checked + .custom-checkmark {
        background: #2684ff;

        border-color: #2684ff;
    }

    @media (max-width: 768px) {
        .hazard-checklist-body {
            padding: 10px;
        }

        .hazard-check-item {
            min-height: 48px;
            padding: 9px 10px;
        }

        .hazard-check-text {
            font-size: 12px;
        }

    }
</style>
@php
    $detailTemuan = old('detail_temuan', $data->detail_temuan ?? []);

    // Jika data dari database masih berupa JSON string
    if (is_string($detailTemuan)) {

        $decoded = json_decode($detailTemuan, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $detailTemuan = $decoded;
        } else {
            $detailTemuan = [];
        }
    }

    if (!is_array($detailTemuan)) {
        $detailTemuan = [];
    }
@endphp
<section class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="col-md-10 col-xxl-9 mb-4">
                <div class="col-sm-12 col-md-6 col-xxl-4 justify-content-center">
                    <h3 class="form-title">Hazard Report</h3>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <a href="javascript:history.back()"
                           class="btn btn-outline-secondary d-flex align-items-center gap-2 px-3 py-2 rounded">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>
                        <a href="{{ route('hazard-report.cetak', $data->uuid) }}" target="_blank" class="print-btn">
                            <i class="fas fa-print me-1"></i> Cetak/Download
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM UPDATE HANYA UNTUK DETAIL + REKOMENDASI --}}
        <form method="POST"
              action="{{ route('hazard-report.update', $data->uuid) }}"
              enctype="multipart/form-data"
              id="hazardEditForm">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-sm-12">

                    {{-- DESKRIPSI INSPEKSI --}}
                    <div class="card card-modern mb-4">
                        <div class="card-body">
                            <div class="section-title mb-3">Deskripsi Inspeksi</div>

                            <div class="row">
                                <div class="col-md-7">
                                    <div class="mb-3">
                                        <label class="form-label">No Inspeksi:</label>
                                        <input type="text"
                                               class="form-control"
                                               value="{{ $data->no_inspeksi }}"
                                               readonly>
                                    </div>

                                    <div class="row">
                                        @if (in_array(Auth::user()->id, [1, 3]))
                                            <div class="col-md-6 mb-3">
                                            <label class="form-label">Pembuat:</label>
                                            <input class="form-control" value="{{ $data->pic_nik }} | {{ $data->pic_name }} | {{ $data->nama_departemen_pelapor }}" readonly>
                                        </div>
                                        @endif
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Kepada:</label>
                                            <input class="form-control" value="{{ $data->kepada }}" name="kepada">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Perusahaan:</label>
                                            <select name="perusahaan" class="form-select">
                                                <option value="">-- Pilih Perusahaan --</option>
                                                <option value="PT. SIMS JAYA KALTIM" {{ old('perusahaan', $data->perusahaan) == 'PT. SIMS JAYA KALTIM' ? 'selected' : '' }}>PT. SIMS JAYA KALTIM</option>
                                                <option value="PT. ABM" {{ old('perusahaan', $data->perusahaan) == 'PT. ABM' ? 'selected' : '' }}>PT. ABM</option>
                                                <option value="PT. KJM" {{ old('perusahaan', $data->perusahaan) == 'PT. KJM' ? 'selected' : '' }}>PT. KJM</option>
                                                <option value="PT. SM" {{ old('perusahaan', $data->perusahaan) == 'PT. SM' ? 'selected' : '' }}>PT. SM</option>
                                                <option value="PT. UT" {{ old('perusahaan', $data->perusahaan) == 'PT. UT' ? 'selected' : '' }}>PT. UT</option>
                                                <option value="PT. TRAKINDO" {{ old('perusahaan', $data->perusahaan) == 'PT. TRAKINDO' ? 'selected' : '' }}>PT. TRAKINDO</option>
                                                <option value="PT. HEXINDO" {{ old('perusahaan', $data->perusahaan) == 'PT. HEXINDO' ? 'selected' : '' }}>PT. HEXINDO</option>
                                                <option value="PT. IWACO" {{ old('perusahaan', $data->perusahaan) == 'PT. IWACO' ? 'selected' : '' }}>PT. IWACO</option>
                                                <option value="PT. K2B" {{ old('perusahaan', $data->perusahaan) == 'PT. K2B' ? 'selected' : '' }}>PT. K2B</option>
                                                <option value="PT. HMSI" {{ old('perusahaan', $data->perusahaan) == 'PT. HMSI' ? 'selected' : '' }}>PT. HMSI</option>
                                                <option value="PT. TRJA" {{ old('perusahaan', $data->perusahaan) == 'PT. TRJA' ? 'selected' : '' }}>PT. TRJA</option>
                                                <option value="PT. KWN" {{ old('perusahaan', $data->perusahaan) == 'PT. KWN' ? 'selected' : '' }}>PT. KWN</option>
                                                <option value="PT. KRI" {{ old('perusahaan', $data->perusahaan) == 'PT. KRI' ? 'selected' : '' }}>PT. KRI</option>
                                                <option value="PT. BIMA EV" {{ old('perusahaan', $data->perusahaan) == 'PT. BIMA EV' ? 'selected' : '' }}>PT. BIMA EV</option>
                                            </select>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Shift:</label>
                                            <select name="shift" class="form-select">
                                                <option value="">-- Pilih Shift --</option>
                                                @foreach($shift as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{ old('shift', $data->shift_id ?? $data->shift) == $item->id ? 'selected' : '' }}>
                                                        {{ $item->keterangan }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Departemen Tujuan:</label>

                                            <select name="departemen" class="form-select">
                                            <option value="">-- Pilih Departemen --</option>
                                            @foreach($dep as $dept)
                                                <option value="{{ $dept->id }}"
                                                    {{ old('departemen', $data->departemen) == $dept->id ? 'selected' : '' }}>
                                                    {{ $dept->keterangan }}
                                                </option>
                                            @endforeach
                                        </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Lokasi:</label>
                                            <input type="text"
                                                   name="lokasi"
                                                   class="form-control"
                                                   value="{{ old('lokasi', $data->lokasi) }}">
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Tingkat Risiko:</label>
                                            <select name="tingkat_risiko" class="form-select">
                                                <option value="">-- Pilih Tingkat Risiko --</option>
                                                <option value="Tidak Signifikan" {{ old('tingkat_risiko', $data->tingkat_risiko) == 'Tidak Signifikan' ? 'selected' : '' }}>Tidak Signifikan</option>
                                                <option value="Rendah" {{ old('tingkat_risiko', $data->tingkat_risiko) == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                                                <option value="Sedang" {{ old('tingkat_risiko', $data->tingkat_risiko) == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                                                <option value="Tinggi" {{ old('tingkat_risiko', $data->tingkat_risiko) == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                                                <option value="Ekstrim" {{ old('tingkat_risiko', $data->tingkat_risiko) == 'Ekstrim' ? 'selected' : '' }}>Ekstrim</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Kategori Bahaya:</label>

                                            <select name="kategori_bahaya" id="kategori_bahaya" class="form-select">
                                                <option value="">-- Pilih Kategori Bahaya --</option>
                                                <option value="Tindakan Tidak Aman" {{ old('kategori_bahaya', $data->kategori_bahaya) == 'Tindakan Tidak Aman' ? 'selected' : '' }} >Tindakan Tidak Aman</option>
                                                <option value="Kondisi Tidak Aman" {{ old('kategori_bahaya', $data->kategori_bahaya) == 'Kondisi Tidak Aman' ? 'selected' : '' }} >Kondisi Tidak Aman</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Type Bahaya:</label>
                                            <select name="type_bahaya" class="form-select">
                                                <option value="">-- Pilih Type Bahaya --</option>
                                                <option value="Safety" {{ old('type_bahaya', $data->type_bahaya) == 'Safety' ? 'selected' : '' }}>Safety</option>
                                                <option value="Health" {{ old('type_bahaya', $data->type_bahaya) == 'Health' ? 'selected' : '' }}>Health</option>
                                                <option value="Environment" {{ old('type_bahaya', $data->type_bahaya) == 'Environment' ? 'selected' : '' }}>Environment</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Bahaya:</label>
                                        <textarea name="bahaya" class="form-control">{{ old('bahaya', $data->bahaya) }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Risiko:</label>
                                        <textarea name="risiko" class="form-control">{{ old('risiko', $data->risiko) }}</textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Tanggal Report</label>
                                            <input type="datetime-local"
                                                   name="tanggal_pelaporan"
                                                   class="form-control"
                                                   value="{{ old('tanggal_pelaporan', $data->tanggal_pelaporan ? \Carbon\Carbon::parse($data->tanggal_pelaporan)->format('Y-m-d\TH:i') : '') }}">
                                        </div>

                                        {{-- <div class="col-md-6 mb-3">
                                            <label class="form-label">Due Date</label>
                                            <input type="date"
                                                   name="due_date"
                                                   class="form-control"
                                                   value="{{ old('due_date', $data->due_date ? \Carbon\Carbon::parse($data->due_date)->format('Y-m-d') : '') }}">
                                        </div> --}}
                                    </div>
                                </div>

                                {{-- FOTO TEMUAN --}}
                                <div class="col-md-5">
                                    <div class="section-title">Evidence</div>
                                    <div class="border rounded p-3">

                                        <div class="row g-3 mb-3">
                                            @if($data->dokumentasi_1)
                                                <div class="col-6 text-center">
                                                    <img src="{{ $data->dokumentasi_1 }}" class="img-thumbnail evidence-thumb">
                                                    <a href="{{ $data->dokumentasi_1 }}" target="_blank"
                                                       class="btn btn-sm btn-outline-primary mt-2 w-100">
                                                        <i class="fas fa-search"></i> Lihat Foto
                                                    </a>
                                                </div>
                                            @endif

                                            @if($data->dokumentasi_2)
                                                <div class="col-6 text-center">
                                                    <img src="{{ $data->dokumentasi_2 }}" class="img-thumbnail evidence-thumb">
                                                    <a href="{{ $data->dokumentasi_2 }}" target="_blank"
                                                       class="btn btn-sm btn-outline-primary mt-2 w-100">
                                                        <i class="fas fa-search"></i> Lihat Foto
                                                    </a>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Ganti Dokumentasi 1</label>
                                            <input type="file" name="dokumentasi_1" class="form-control" accept="image/*">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Ganti Dokumentasi 2</label>
                                            <input type="file" name="dokumentasi_2" class="form-control" accept="image/*">
                                        </div>

                                        @if(!$data->dokumentasi_1 && !$data->dokumentasi_2)
                                            <p class="text-muted text-center">Tidak ada gambar</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- REKOMENDASI --}}
                    <div class="card card-modern mb-4">
                        <div class="card-body">
                            <div class="section-title mb-3">Rekomendasi Tindakan</div>

                            <div class="mb-3">
                                <label class="form-label">Pengendalian Awal Saat Ini:</label>
                                <textarea name="pengendalian_awal" class="form-control">{{ old('pengendalian_awal', $data->pengendalian_awal) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Rekomendasi Tindakan Perbaikan:</label>
                                <textarea name="tindakan_perbaikan" class="form-control">{{ old('tindakan_perbaikan', $data->tindakan_perbaikan) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggapan Safety</label>
                                <input type="text" name="catatan_verified_scc" class="form-control" value="{{ old('catatan_verified_scc', $data->catatan_verified_scc) }}">
                                {{-- <textarea name="catatan_verified_scc" class="form-control">{{ old('catatan_verified_scc', $data->catatan_verified_scc) }}</textarea> --}}
                            </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div
                                            id="checklistKondisiTidakAman"
                                            class="hazard-checklist-wrapper mb-4 {{ old('kategori_bahaya', $data->kategori_bahaya) === 'Kondisi Tidak Aman' ? '' : 'd-none' }}"
                                        >
                                            <div class="hazard-checklist-card">

                                                <div class="hazard-checklist-header">
                                                    <div class="hazard-checklist-icon">
                                                        <i class="ti ti-alert-triangle"></i>
                                                    </div>

                                                    <div>
                                                        <div class="hazard-checklist-title">
                                                            Kondisi Tidak Aman
                                                        </div>

                                                        <div class="hazard-checklist-subtitle">
                                                            Pilih trend temuan yang sesuai
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="hazard-checklist-body">

                                                    @php
                                                        $kondisiTidakAman = [
                                                            'Sarana Pelindung/Pengaman tidak memadai',
                                                            'APD tidak memadai, tidak layak/rusak',
                                                            'Alat, peralatan dan material yang rusak',
                                                            'Area kerja sempit dan Ruang Gerak Terbatas',
                                                            'Bahaya kebakaran dan ledakan',
                                                            'Pemeliharaan kebersihan/housekeeping yang buruk',
                                                            'Kondisi lingkungan berbahaya (nature factor) : (Gas, debu, asap, gas beracun, kabut, angin ribut, Gempa, lapisan labil, retakan)',
                                                            'Paparan kebisingan',
                                                            'Paparan radiasi',
                                                            'Paparan terhadap suhu tinggi atau rendah',
                                                            'Pencahayaan yang kurang atau berlebihan/silau',
                                                            'Ventilasi yang tidak memadai',
                                                            'Sistem dan sarana peringatan yang tidak memadai',
                                                            'Kondisi area kerja yang berbahaya (job factor) : (Jalan licin, Jalan bergelombang, blind spot, batuan gantung, superelevasi negatif)',
                                                        ];
                                                    @endphp

                                                    <div class="row g-2">

                                                        @foreach($kondisiTidakAman as $index => $item)

                                                            <div class="col-md-6 col-12">

                                                                <label
                                                                    class="hazard-check-item"
                                                                    for="kta_{{ $index }}"
                                                                >
                                                                    <div class="hazard-checkbox">
                                                                        <input
                                                                            type="checkbox"
                                                                            name="detail_temuan[]"
                                                                            id="kta_{{ $index }}"
                                                                            value="{{ $item }}"
                                                                            class="hazard-detail-checkbox kta-checkbox"
                                                                            {{ in_array($item, $detailTemuan, true) ? 'checked' : '' }}
                                                                        >

                                                                        <span class="custom-checkmark">
                                                                            <i class="ti ti-check"></i>
                                                                        </span>
                                                                    </div>
                                                                    <div class="hazard-check-text">
                                                                        {{ $item }}
                                                                    </div>
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            id="checklistTindakanTidakAman"
                                            class="hazard-checklist-wrapper mb-4 {{ old('kategori_bahaya', $data->kategori_bahaya) === 'Tindakan Tidak Aman' ? '' : 'd-none' }}"
                                        >
                                            <div class="hazard-checklist-card">

                                                <div class="hazard-checklist-header">
                                                    <div class="hazard-checklist-icon">
                                                        <i class="ti ti-user-exclamation"></i>
                                                    </div>

                                                    <div>
                                                        <div class="hazard-checklist-title">
                                                            Tindakan Tidak Aman
                                                        </div>

                                                        <div class="hazard-checklist-subtitle">
                                                            Pilih trend temuan yang sesuai
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="hazard-checklist-body">
                                                    @php
                                                        $tindakanTidakAman = [
                                                            'Mengoperasikan unit tanpa wewenang',
                                                            'Gagal Memberi peringatan',
                                                            'Gagal mengamankan, memperkokoh',
                                                            'Mengoperasikan unit/peralatan di luar prosedur yang ditentukan',
                                                            'Membuat peralatan safety tidak berfungsi',
                                                            'Menggunakan peralatan yang rusak',
                                                            'Tidak memakai APD secara benar',
                                                            'Pemuatan / pembebanan material tidak sesuai prosedur',
                                                            'Penempatan material/peralatan/unit tidak sesuai prosedur',
                                                            'Mengangkat dengan cara yang salah',
                                                            'Berada pada posisi/daerah yang tidak aman',
                                                            'Memperbaiki unit/alat yang sedang beroperasi atau berenergi',
                                                            'Berada di bawah pengaruh obat-obatan atau alcohol',
                                                            'Bercanda berlebihan atau tidak serius melakukan pekerjaan',
                                                            'Menggunakan peralatan yang tidak sesuai',
                                                            'Mengabaikan pengamanan (tidak menerapkan LOTO/Barikade/Safety Cone)',
                                                        ];
                                                    @endphp
                                                    <div class="row g-2">
                                                        @foreach($tindakanTidakAman as $index => $item)
                                                            <div class="col-md-6 col-12">
                                                                <label class="hazard-check-item" for="tta_{{ $index }}" >
                                                                    <div class="hazard-checkbox">
                                                                        <input
                                                                            type="checkbox"
                                                                            name="detail_temuan[]"
                                                                            id="tta_{{ $index }}"
                                                                            value="{{ $item }}"
                                                                            class="hazard-detail-checkbox tta-checkbox"
                                                                            {{ in_array($item, $detailTemuan, true) ? 'checked' : '' }}
                                                                        >
                                                                        <span class="custom-checkmark">
                                                                            <i class="ti ti-check"></i>
                                                                        </span>
                                                                    </div>
                                                                    <div class="hazard-check-text">
                                                                        {{ $item }}
                                                                    </div>
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @if ($data->status == 0)
                                <div class="d-flex gap-2">
                                <button type="submit" name="aksi" value="update" id="btnUpdateHazard" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update
                                </button>

                                <button type="submit" name="aksi" value="terima" class="btn btn-success">
                                    <i class="fas fa-check-circle me-1"></i> Terima
                                </button>

                                <button type="submit" name="aksi" value="tolak" class="btn btn-danger">
                                    <i class="fas fa-times-circle me-1"></i> Tolak
                                </button>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </form>

        {{-- BAGIAN TANGGAPAN TETAP SEPERTI ASLI --}}
        <div class="row">
            <div class="col-sm-12">
                <div class="card card-modern">
                    <div class="card-body">

                        <div class="section-title mb-3">Tanggapan</div>

                        <div class="row">

                            <!-- TANGGAPAN Safety -->
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 h-100">

                                    <div class="fw-bold mb-2 text-primary">
                                        <i class="fas fa-user-shield me-1"></i> Tanggapan Safety
                                    </div>

                                    {{-- @if(!$data->verified_scc)
                                        @if (Auth::user()->id == 3)
                                            <form method="POST" action="{{ route('hazard-report.verify.scc') }}">
                                                @csrf
                                                <input type="hidden" name="uuid" value="{{ $data->uuid }}">

                                                <div class="mb-3">
                                                    <label class="form-label">Komentar SCC</label>
                                                    <textarea name="catatan_scc" class="form-control"></textarea>
                                                </div>

                                                <div class="d-flex gap-2">
                                                    <button type="submit" name="status" value="accept" class="btn btn-success">
                                                        Accept
                                                    </button>

                                                    <button type="submit" name="status" value="reject" class="btn btn-danger">
                                                        Reject
                                                    </button>
                                                </div>
                                            </form>
                                        @endif
                                    @endif --}}

                                    @if($data->catatan_verified_scc)
                                        <div class="d-flex gap-3">
                                            <div>
                                                <strong>{{ $data->nama_scc }}</strong>

                                                <div class="mt-1">
                                                    @if ($data->verified_scc == 'reject')
                                                        <span class="badge bg-danger">
                                                        <i class="fas fa-times-circle me-1"></i> Rejected
                                                        </span>
                                                    @elseif($data->verified_scc == 'accept')
                                                        <span class="badge bg-success">
                                                        <i class="fas fa-check-circle me-1"></i> Accepted
                                                        </span>
                                                    @elseif($data->status == 2 && $data->verified_scc == 'accept')
                                                        <span class="badge bg-info">
                                                        <i class="fas fa-clock me-1"></i> Close
                                                        </span>
                                                    @elseif($data->status == 0 && $data->verified_scc == null)
                                                        <span class="badge bg-info">
                                                        <i class="fas fa-clock me-1"></i> Need Review Safety
                                                        </span>
                                                    @elseif($data->status == 2 && $data->verified_penerima == 'accept' && $data->verified_scc == null)
                                                        <span class="badge bg-info">
                                                        <i class="fas fa-clock me-1"></i> Need Review Safety
                                                        </span>
                                                        <br><br>
                                                       <h3>
                                                            <a href="{{ route('hazard-report.close', $data->uuid) }}">
                                                                <span class="badge bg-success">
                                                                    <i class="fas fa-lock me-1"></i> Close It
                                                                </span>
                                                            </a>
                                                        </h3>
                                                    @elseif($data->status == 2 && $data->verified_penerima == 'accept' && $data->verified_scc == 'accept')
                                                        <span class="badge bg-success">
                                                        <i class="fas fa-clock me-1"></i> Close
                                                        </span>
                                                    @else
                                                        No Status
                                                    @endif
                                                </div>

                                                <div class="text-muted small mt-1">
                                                    {{ \Carbon\Carbon::parse($data->verified_datetime_scc)->locale('id')->translatedFormat('l, d F Y H:i') }}
                                                </div>

                                                <p class="mt-2 mb-0">
                                                    {{ $data->catatan_verified_scc }}
                                                </p>
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-muted fst-italic">
                                            Belum/tidak ada tanggapan dari Safety
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- TANGGAPAN PENERIMA -->
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 h-100">

                                    <div class="fw-bold mb-2 text-success">
                                        <i class="fas fa-user-check me-1"></i> Tanggapan Departemen
                                    </div>

                                    @if($data->verified_scc == 'accept' && !$data->verified_penerima)
                                        @if (Auth::user()->departemen_id == $data->departemen)
                                            <form method="POST" action="{{ route('hazard-report.close') }}" enctype="multipart/form-data">
                                                @csrf
                                                <input type="hidden" name="uuid" value="{{ $data->uuid }}">

                                                <div class="mb-3">
                                                    <label class="form-label">Komentar Penyelesaian</label>
                                                    <textarea name="catatan_penerima" class="form-control"></textarea>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Foto Dokumentasi Perbaikan</label>
                                                    <input type="file" name="dokumentasi_perbaikan_1" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <input type="file" name="dokumentasi_perbaikan_2" class="form-control">
                                                </div>

                                                <button class="btn btn-success">
                                                    Close Hazard
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                    @if($data->status == 2)
                                        <div class="mt-3">
                                            {{-- <div class="fw-bold mb-2 text-success">
                                                <i class="fas fa-check-circle"></i> Hazard Closed
                                            </div> --}}

                                            <div class="row">
                                                @if($data->dokumentasi_perbaikan_1)
                                                    <div class="col-6">
                                                        <img src="{{ $data->dokumentasi_perbaikan_1 }}" class="img-thumbnail">
                                                        <a href="{{ $data->dokumentasi_perbaikan_1 }}" target="_blank"
                                                            class="btn btn-sm btn-outline-primary mt-2 w-100">
                                                            <i class="fas fa-search"></i> Lihat Foto
                                                        </a>
                                                    </div>
                                                @endif

                                                @if($data->dokumentasi_perbaikan_2)
                                                    <div class="col-6">
                                                        <img src="{{ $data->dokumentasi_perbaikan_2 }}" class="img-thumbnail">
                                                        <a href="{{ $data->dokumentasi_perbaikan_2 }}" target="_blank"
                                                            class="btn btn-sm btn-outline-primary mt-2 w-100">
                                                            <i class="fas fa-search"></i> Lihat Foto
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if($data->catatan_verified_penerima)
                                        <div class="d-flex gap-3">
                                            <div>
                                                <strong>{{ $data->nama_penerima }}</strong>

                                                <div class="text-muted small">
                                                    {{ \Carbon\Carbon::parse($data->verified_datetime_penerima)->locale('id')->translatedFormat('l, d F Y H:i') }}
                                                </div>

                                                <p class="mt-2 mb-0">
                                                    {{ $data->catatan_verified_penerima }}
                                                </p>
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-muted fst-italic">
                                            Belum ada tanggapan dari Departemen
                                        </div>
                                    @endif

                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@include('layout.footer')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('hazardEditForm');
        const submitBtn = document.getElementById('btnUpdateHazard');

        if (form && submitBtn) {
            form.addEventListener('submit', function () {
                submitBtn.disabled = true;
                submitBtn.innerHTML =
                    '<i class="fas fa-spinner fa-spin me-1"></i> Updating...';
            });

        }

        const kategoriBahaya = document.getElementById('kategori_bahaya');
        const kondisiTidakAman = document.getElementById('checklistKondisiTidakAman');
        const tindakanTidakAman = document.getElementById('checklistTindakanTidakAman');

        function toggleHazardChecklist() {
            if (!kategoriBahaya) {
                return;
            }
            const kategori = kategoriBahaya.value;

            kondisiTidakAman.classList.add('d-none');
            tindakanTidakAman.classList.add('d-none');
            document.querySelectorAll('.kta-checkbox').forEach(function (checkbox) {
                checkbox.disabled = true;
            });

            document.querySelectorAll('.tta-checkbox').forEach(function (checkbox) {
                checkbox.disabled = true;
            });

            if (kategori === 'Kondisi Tidak Aman') {
                kondisiTidakAman.classList.remove('d-none');
                document.querySelectorAll('.kta-checkbox').forEach(function (checkbox) {
                    checkbox.disabled = false;
                });

            }

            if (kategori === 'Tindakan Tidak Aman') {
                tindakanTidakAman.classList.remove('d-none');
                document.querySelectorAll('.tta-checkbox').forEach(function (checkbox) {
                    checkbox.disabled = false;
                });
            }
        }

        if (kategoriBahaya) {

            kategoriBahaya.addEventListener(
                'change',
                toggleHazardChecklist
            );
            toggleHazardChecklist();

        }

    });
</script>
