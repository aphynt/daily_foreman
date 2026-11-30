@include('layout.head', ['title' => 'Input Inspeksi Drilling & Blasting'])
@include('layout.sidebar')
@include('layout.header')

<style>
    .db-form {
        --db-border: #d9e0e7;
        --db-heading: #edf4fa;
        --db-text: #263746;
        --db-muted: #687789;
    }

    .db-form .page-title {
        margin-bottom: 18px;
        color: var(--db-text);
    }

    .db-form .card {
        position: relative;
        margin-bottom: 18px;
        overflow: visible;
        border: 1px solid var(--db-border);
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(30, 50, 70, .035);
    }

    .db-form .inspection-info-card {
        z-index: 10;
    }

    .db-form .card-header {
        padding: 13px 18px;
        background: var(--db-heading);
        color: var(--db-text);
        font-weight: 700;
        border-bottom: 1px solid var(--db-border);
    }

    .db-form .card-body {
        padding: 20px;
    }

    .db-form .form-label {
        display: block;
        margin-bottom: 7px;
        color: #344456;
        font-weight: 600;
        line-height: 1.4;
    }

    .db-form .form-control,
    .db-form .form-select {
        width: 100%;
        min-height: 40px;
        border-color: #ced6df;
        border-radius: 6px;
    }

    .db-form textarea.form-control {
        min-height: auto;
        resize: vertical;
    }

    .db-form .input-group .input-group-text {
        justify-content: center;
        min-width: 54px;
        border-color: #ced6df;
        background: #f5f7f9;
        color: #536273;
    }

    .db-form .input-group {
        flex-wrap: nowrap;
        min-width: 0;
    }

    .db-form .input-group .form-control {
        min-width: 0;
    }

    .db-form .input-group .input-group-text {
        flex: 0 0 auto;
        white-space: nowrap;
    }

    .db-form .inspection-info-row > div {
        min-width: 0;
    }

    @media (max-width: 767.98px) {
        .db-form .inspection-info-row {
            --bs-gutter-x: 8px;
            --bs-gutter-y: 12px;
        }

        .db-form .inspection-info-row .form-label {
            min-height: 16px;
            margin-bottom: 5px;
            font-size: 10px;
            white-space: nowrap;
        }

        .db-form .inspection-info-row .form-control {
            width: 100%;
            min-width: 0;
            min-height: 36px;
            padding: 5px 3px;
            font-size: 10px;
        }

        .db-form .inspection-info-row .input-group {
            width: 100%;
            min-width: 0;
        }

        .db-form .inspection-info-row input[type="time"] {
            flex: 1 1 0;
            width: 1%;
            min-width: 0;
            padding-right: 0;
        }

        .db-form .inspection-info-row .input-group-text {
            flex: 0 0 auto;
            min-width: 0;
            padding: 5px 4px;
            font-size: 9px;
        }
    }

    .db-form .choice-list {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px 18px;
    }

    .db-form .choice-list label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0;
        color: #3e4b59;
        font-weight: 400;
        line-height: 1.5;
        cursor: pointer;
    }

    .db-form .choice-list input {
        flex: 0 0 auto;
        margin: 0;
    }

    .db-form .choice-row {
        display: grid;
        grid-template-columns: minmax(220px, 34%) minmax(0, 1fr);
        align-items: center;
        gap: 14px;
        margin-bottom: 18px;
    }

    .db-form .choice-row:last-of-type {
        margin-bottom: 20px;
    }

    .db-form .choice-row .form-label {
        margin-bottom: 0;
    }

    .db-form .geometry-field {
        min-width: 0;
    }

    .db-form .geometry-field .form-label {
        min-height: 20px;
        font-size: 13px;
        white-space: nowrap;
    }

    .db-form .geometry-field .input-group {
        flex-wrap: nowrap;
    }

    .db-form .geometry-field .form-control {
        min-width: 0;
        padding-right: 5px;
        padding-left: 7px;
    }

    .db-form .geometry-field .input-group-text {
        min-width: 34px;
        padding-right: 7px;
        padding-left: 7px;
    }

    @media (max-width: 420px) {
        .db-form .geometry-field .form-label {
            min-height: 0;
            margin-bottom: 6px;
            font-size: 13px;
            white-space: normal;
            line-height: 1.3;
        }

        .db-form .geometry-field .input-group {
            display: flex;
            width: 100%;
            flex-wrap: nowrap;
        }

        .db-form .geometry-field .form-control {
            flex: 1 1 auto;
            width: 1%;
            min-width: 0;
            min-height: 40px;
            padding: 6px 8px;
            font-size: 14px;
        }

        .db-form .geometry-field .input-group-text {
            flex: 0 0 auto;
            min-width: 36px;
            padding: 6px 8px;
            font-size: 13px;
        }
    }

    .db-form .parameter-note {
        padding: 14px 16px;
        border: 1px solid var(--db-border);
        border-radius: 7px;
        background: #f8fafc;
        color: #4d5b69;
        line-height: 1.7;
    }

    .db-form .parameter-note strong {
        color: var(--db-text);
    }

    .db-form .form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 24px;
    }

    .db-form .form-actions .btn {
        min-width: 145px;
        min-height: 40px;
        padding: 9px 18px;
        border-radius: 6px;
        font-weight: 600;
    }

    .db-form .choices {
        width: 100%;
        margin-bottom: 0;
    }

    .db-form .choices__inner {
        min-height: 40px;
        border: 1px solid #ced6df;
        border-radius: 6px;
        background: #fff;
    }

    .db-form .choices__list--dropdown,
    .db-form .choices__list[aria-expanded] {
        z-index: 20;
    }

    .db-form .choices.is-open {
        position: relative;
        z-index: 30;
    }

    .db-form .required-mark {
        color: #dc3545;
    }

    @media (min-width: 1200px) {
        .db-form .card-body {
            padding: 22px 24px;
        }
    }

    @media (max-width: 767.98px) {
        .db-form .page-title {
            font-size: 18px;
            line-height: 1.4;
        }

        .db-form .card-header {
            padding: 12px 14px;
            font-size: 14px;
        }

        .db-form .card-body {
            padding: 15px;
        }

        .db-form .choice-row {
            grid-template-columns: 1fr;
            gap: 8px;
            margin-bottom: 16px;
        }

        .db-form .choice-list {
            gap: 10px 15px;
        }

        .db-form .parameter-note {
            padding: 12px;
            font-size: 13px;
        }

        .db-form .form-actions {
            display: grid;
            grid-template-columns: 1fr;
        }

        .db-form .form-actions .btn {
            width: 100%;
        }
    }

    @media (max-width: 420px) {
        .db-form .card-body {
            padding: 12px;
        }

        .db-form .choice-list {
            gap: 9px 12px;
        }

        .db-form .choice-list label {
            font-size: 13px;
        }

        .db-form .input-group .input-group-text {
            min-width: 48px;
            padding-right: 8px;
            padding-left: 8px;
            font-size: 12px;
        }
    }
</style>

<section class="pc-container">
    <div class="pc-content db-form">
        <div class="page-header">
            <h4 class="page-title">Inspeksi Kegiatan Drilling &amp; Blasting</h4>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('inspeksi.drillingblasting.post') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card inspection-info-card">
                <div class="card-header">Informasi Inspeksi</div>
                <div class="card-body">
                    <div class="row g-3 inspection-info-row">
                        <div class="col-4">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        </div>

                        <div class="col-4">
                            <label class="form-label">Waktu</label>
                            <div class="input-group flex-nowrap">
                                <input type="time" name="waktu" class="form-control" value="{{ old('waktu', date('H:i')) }}" required>
                                <span class="input-group-text">Wita</span>
                            </div>
                        </div>

                        <div class="col-4">
                            <label class="form-label">Lokasi</label>
                            <input name="lokasi" class="form-control" value="{{ old('lokasi') }}" required>
                        </div>

                        <div class="col-12 col-sm-6 col-xl-3">
                            <label class="form-label">Cuaca</label>
                            <input name="cuaca" class="form-control" value="{{ old('cuaca') }}">
                        </div>

                        <div class="col-12 col-sm-6 col-xl-3">
                            <label class="form-label">Pit</label>
                            <select name="pit" class="form-select" required>
                                <option value="">Pilih Pit</option>
                                @foreach(['SM-B1','SM-B2'] as $pit)
                                    <option value="{{ $pit }}" @selected(old('pit') == $pit)>{{ $pit }}</option>
                                @endforeach
                            </select>
                        </div>

                        @for($i = 1; $i <= 4; $i++)
                            <div class="col-12 col-sm-6 col-xl-3">
                                <label class="form-label">
                                    Inspektor {{ $i }} @if($i == 1)<span class="required-mark">*</span>@endif
                                </label>
                                <select name="inspektor{{ $i }}" class="form-select" {{ $i == 1 ? 'required' : '' }} data-trigger>
                                    <option value="">Pilih Inspektor</option>
                                    @foreach($users['inspektor'] as $user)
                                        <option value="{{ $user->nik }}" @selected(old("inspektor{$i}") == $user->nik)>
                                            {{ $user->nik }} - {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">A. Inspeksi Keadaan Lokasi Blasting</div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="form-label">1. Kondisi Lokasi Blasting</label>
                        <div class="choice-list">
                            @foreach(['Kering','Berair/Genangan','Berlumpur','Datar','Miring','Bergelombang','Berdebu','Tidak Berdebu'] as $v)
                                <label>
                                    <input type="checkbox" name="kondisi_lokasi[]" value="{{ $v }}" @checked(in_array($v, old('kondisi_lokasi', [])))>
                                    <span>{{ $v }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @php
                        $locationChoices = [
                            ['tanggul', '2. Tanggul', ['1M', '<1M']],
                            ['sign_drilling_blasting', '3. Sign Drilling/Blasting', ['Ada', 'Tidak Ada']],
                            ['safety_line', '4. Safety Line Pintu Masuk', ['Ada', 'Tidak Ada']],
                            ['dekat_slope', '5. Lokasi Dekat Slope', ['Ya', 'Tidak']],
                            ['dekat_batubara', '6. Lokasi Dekat Batubara', ['Ya', 'Tidak']],
                        ];
                    @endphp

                    @foreach($locationChoices as [$field, $label, $choices])
                        <div class="choice-row">
                            <label class="form-label">{{ $label }}</label>
                            <div class="choice-list">
                                @foreach($choices as $v)
                                    <label>
                                        <input type="radio" name="{{ $field }}" value="{{ $v }}" @checked(old($field) == $v)>
                                        <span>{{ $v }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan_lokasi" class="form-control" rows="3">{{ old('keterangan_lokasi') }}</textarea>
                </div>
            </div>

            <div class="card">
                <div class="card-header">B. Inspeksi Geometri Pengeboran</div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach([['burden', 'Burden (B)', 'M'], ['spacing', 'Spacing (S)', 'M'], ['kedalaman', 'Kedalaman (L)', 'M'], ['jumlah_lubang', 'Jumlah Lubang', 'Lubang']] as [$field, $label, $unit])
                            <div class="col-12 col-sm-6 col-xl-3 geometry-field">
                                <label class="form-label">{{ $label }}</label>
                                <div class="input-group flex-nowrap">
                                    <input type="number" step="{{ $field == 'jumlah_lubang' ? '1' : '0.01' }}" min="0" name="{{ $field }}" class="form-control" value="{{ old($field) }}">
                                    <span class="input-group-text">{{ $unit }}</span>
                                </div>
                            </div>
                        @endforeach

                        <div class="col-12 col-sm-6 col-xl-3">
                            <label class="form-label">Kondisi Lubang</label>
                            <div class="choice-list">
                                @foreach(['Kering', 'Berair'] as $v)
                                    <label>
                                        <input type="radio" name="kondisi_lubang" value="{{ $v }}" @checked(old('kondisi_lubang') == $v)>
                                        <span>{{ $v }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-xl-4">
                            <label class="form-label">Jarak Row Pertama dari Slope</label>
                            <div class="choice-list">
                                @foreach(['16 M', '< 16 M'] as $v)
                                    <label>
                                        <input type="radio" name="jarak_slope" value="{{ $v }}" @checked(old('jarak_slope') == $v)>
                                        <span>{{ $v }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-xl-5">
                            <label class="form-label">Jarak Row Pertama dari Batubara</label>
                            <div class="choice-list">
                                @foreach(['6 M', '< 6 M'] as $v)
                                    <label>
                                        <input type="radio" name="jarak_batubara" value="{{ $v }}" @checked(old('jarak_batubara') == $v)>
                                        <span>{{ $v }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="parameter-note mt-3">
                        <strong>Standar Parameter Geometri</strong><br>
                        ANFO: 7 × 8 × 8 &nbsp; | &nbsp; Emulsion: 8 × 9 × 8<br>
                        <strong>Distance:</strong> Hole to Slope 16 × 6 M; Hole to Coal 6 × 6 M; Stemming 3,5–4,0 M (ANFO), 4,25–4,5 M (Emulsion).
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">C. Inspeksi Proses Charging</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 col-sm-6 col-xl-4">
                            <label class="form-label">1. Jenis Bahan Peledak</label>
                            <div class="choice-list">
                                @foreach(['ANFO', 'Emulsion'] as $v)
                                    <label>
                                        <input type="radio" name="jenis_handak" value="{{ $v }}" @checked(old('jenis_handak') == $v)>
                                        <span>{{ $v }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        @foreach([['kedalaman_isian', '2. Kedalaman Isian Handak', 'M'], ['tinggi_stemming', '3. Tinggi Stemming', 'M'], ['waktu_charging_per_hole', '4. Waktu Charging per Hole', 'Sec'], ['manuver_mpu', '5. Manuver MPU Charging to Hole', 'Sec'], ['total_waktu_charging', '6. Total Waktu Charging', 'Min']] as [$field, $label, $unit])
                            <div class="col-12 col-sm-6 col-xl-4">
                                <label class="form-label">{{ $label }}</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="{{ $field }}" class="form-control" value="{{ old($field) }}">
                                    <span class="input-group-text">{{ $unit }}</span>
                                </div>
                            </div>
                        @endforeach

                        <div class="col-12 col-sm-6 col-xl-4">
                            <label class="form-label">7. Waktu Kedatangan MPU/EDU</label>
                            <div class="input-group">
                                <input type="time" name="waktu_kedatangan_mpu" class="form-control" value="{{ old('waktu_kedatangan_mpu') }}">
                                <span class="input-group-text">Wita</span>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-xl-4">
                            <label class="form-label">Koordinator Peledakan</label>
                            <input name="koordinator_peledakan" class="form-control" value="{{ old('koordinator_peledakan') }}">
                        </div>
                    </div>
                </div>
            </div>


            <div class="card">
                <div class="card-header">Dokumentasi / Evidence</div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach([1, 2] as $nomor)
                            <div class="col-12 col-md-6">
                                <label class="form-label">Foto Dokumentasi {{ $nomor }}</label>
                                <input
                                    type="file"
                                    name="dokumentasi_{{ $nomor }}"
                                    class="form-control"
                                    accept="image/jpeg,image/png,image/webp"
                                >
                                <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Temuan Inspeksi</div>
                <div class="card-body">
                    <textarea name="temuan_inspeksi" class="form-control" rows="5" placeholder="Tuliskan temuan inspeksi...">{{ old('temuan_inspeksi') }}</textarea>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Tembusan Hasil Inspeksi</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">1.</label>
                            <input name="tembusan1" class="form-control" value="{{ old('tembusan1') }}">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">2.</label>
                            <input name="tembusan2" class="form-control" value="{{ old('tembusan2') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('inspeksi.drillingblasting') }}" class="btn btn-light">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Inspeksi</button>
            </div>
        </form>
    </div>
</section>

@include('layout.footer')
