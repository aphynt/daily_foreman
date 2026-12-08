@include('layout.head', ['title' => 'Daftar Laporan Inspeksi'])
@include('layout.sidebar')
@include('layout.header')

<style>
    #cbtn-selectors {
        width: 100% !important;
        table-layout: auto;
        border-collapse: collapse;
    }

    #cbtn-selectors thead th,
    #cbtn-selectors tbody td {
        white-space: normal !important;
        overflow-wrap: break-word;
        vertical-align: middle;
    }

    #cbtn-selectors thead th {
        text-align: center;
        vertical-align: middle;
        font-size: 13px;
        line-height: 1.3;
    }

    #cbtn-selectors tbody td {
        font-size: 13px;
        line-height: 1.35;
    }

    #cbtn-selectors .text-cell {
        white-space: normal !important;
        overflow-wrap: break-word;
    }

    #cbtn-selectors .text-center-cell {
        text-align: center;
    }

    #cbtn-selectors .img-cell {
        padding: 6px !important;
    }

    #cbtn-selectors .img-group {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        align-items: center;
        justify-content: center;
        max-width: 100%;
    }

    #cbtn-selectors .img-item {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        border: 1px solid #dcdcdc;
        border-radius: 4px;
        background: #fff;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #cbtn-selectors .img-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    #cbtn-selectors .img-empty {
        text-align: center;
        color: #888;
        font-size: 12px;
    }

    #cbtn-selectors .status-badge {
        display: inline-block;
        min-width: 62px;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
    }

    #cbtn-selectors .status-open {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffe69c;
    }

    #cbtn-selectors .status-close {
        background: #d1e7dd;
        color: #0f5132;
        border: 1px solid #badbcc;
    }

    #cbtn-selectors .aksi-cell {
        white-space: nowrap !important;
        text-align: center;
    }

    #cbtn-selectors .aksi-cell .badge {
        margin: 2px;
    }

    table.dataTable td,
    table.dataTable th {
        white-space: normal !important;
    }

    .dataTables_wrapper .dt-buttons {
        margin-bottom: 10px;
    }

    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 12px;
    }

    #pc-datepicker-10 .btn {
        min-height: 38px;
        line-height: 1.2;
    }

    #pc-datepicker-10 a.btn,
    #pc-datepicker-10 button.btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    #pc-datepicker-10 .form-control {
        min-height: 38px;
    }
    .text-cell{
        white-space: pre-wrap;
    }

    @media (max-width: 767.98px) {

        /* Susunan utama header */
        .page-header .mb-3 {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 12px !important;
        }

        /* Filter memenuhi lebar layar */
        .page-header .mb-3 > div:first-child {
            width: 100% !important;
        }

        .page-header .mb-3 > div:first-child form {
            width: 100% !important;
        }

        /* Susunan input filter */
        #pc-datepicker-8 {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
            gap: 7px;
            width: 100%;
        }

        #pc-datepicker-8 .form-control {
            width: 100% !important;
            max-width: none !important;
            min-width: 0 !important;
            min-height: 40px;
            border-radius: 6px !important;
            font-size: 13px;
            padding: 7px 9px;
        }

        /* Tanggal */
        #pc-datepicker-8 input[name="rangeStart"] {
            grid-column: 1;
        }

        #pc-datepicker-8 .input-group-text {
            grid-column: 2;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0 5px;
            font-size: 12px;
            background: transparent;
            border: none;
        }

        #pc-datepicker-8 input[name="rangeEnd"] {
            grid-column: 3;
        }

        /* Level dan Status */
        #pc-datepicker-8 select[name="level"] {
            grid-column: 1;
        }

        #pc-datepicker-8 select[name="status"] {
            grid-column: 2 / 4;
        }

        /* Pencarian */
        #pc-datepicker-8 input[name="search"] {
            grid-column: 1 / 4;
        }

        /* Tombol Tampilkan */
        #pc-datepicker-8 button[type="submit"]:not([name="export"]) {
            grid-column: 1 / 3;
            width: 100%;
            min-height: 40px;
            border-radius: 6px !important;
            font-size: 13px;
        }

        /* Tombol Download */
        #pc-datepicker-8 button[name="export"] {
            grid-column: 3;
            width: 100%;
            min-height: 40px;
            border-radius: 6px !important;
            font-size: 13px;
        }

        /* Tombol navigasi */
        .page-header .mb-3 > div:last-child {
            display: flex;
            width: 100%;
            gap: 8px;
        }

        .page-header .mb-3 > div:last-child a {
            flex: 1;
            text-align: center;
        }

        .page-header .mb-3 > div:last-child .badge {
            display: block;
            width: 100%;
            padding: 11px 5px !important;
            font-size: 12px !important;
        }
    }


</style>

<section class="pc-container">
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="javascript: void(0)">Daftar Laporan Inspeksi</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-12">
                        <div class="mb-3 d-flex flex-wrap flex-md-nowrap align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center">
                                <form action="" method="GET">
                                    <div class="input-group input-group-sm" id="pc-datepicker-8">

                                        <input type="text"
                                            class="form-control"
                                            placeholder="Start date"
                                            name="rangeStart"
                                            value="{{ request('rangeStart') }}"
                                            style="max-width:160px"
                                            id="range-start">

                                        <span class="input-group-text">s/d</span>

                                        <input type="text"
                                            class="form-control"
                                            placeholder="End date"
                                            name="rangeEnd"
                                            value="{{ request('rangeEnd') }}"
                                            style="max-width:160px"
                                            id="range-end">

                                        {{-- Filter Level --}}
                                        <select name="level" class="form-control" style="max-width:110px">
                                            <option value="">All Level</option>
                                            @foreach ([1, 2, 3, 4] as $level)
                                                <option value="{{ $level }}"
                                                    {{ request('level') == $level ? 'selected' : '' }}>
                                                    Level {{ $level }}
                                                </option>
                                            @endforeach
                                        </select>

                                        {{-- Filter Status --}}
                                        <select name="status" class="form-control" style="max-width:120px">
                                            <option value="">All Status</option>
                                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                                                Open
                                            </option>
                                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                                                Close
                                            </option>
                                        </select>

                                        <input type="text"
                                            class="form-control"
                                            name="search"
                                            value="{{ request('search') }}"
                                            placeholder="Cari NIK, Nama, Area, Temuan..."
                                            style="min-width:250px">

                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> Tampilkan
                                        </button>

                                        @php
                                            $akses = json_decode(
                                                \App\Models\RefConf::where('id', 36)->value('value') ?? '[]',
                                                true
                                            ) ?: [];
                                        @endphp

                                        @if(in_array(Auth::user()->role, ['ADMIN', 'MANAGEMENT']) || in_array(Auth::user()->nik, $akses))
                                            <button type="submit" name="export" value="excel" class="btn btn-success">
                                                <i class="fas fa-download"></i> Download
                                            </button>
                                        @endif

                                    </div>
                                </form>
                            </div>


                            {{-- ACTION BUTTON --}}
                            <div class="d-flex flex-wrap gap-2">

                                {{-- Kembali --}}
                                <a href="{{ url()->previous() }}">
                                    <span class="badge bg-secondary px-3 py-2" style="font-size:14px">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </span>
                                </a>

                                {{-- FOREMAN & SUPERVISOR --}}
                                @if (canAccess('form-pengawas-sap.index'))
                                    <a href="{{ route('form-pengawas-sap.index') }}">
                                        <span class="badge bg-success px-3 py-2" style="font-size:14px">
                                            <i class="fas fa-plus"></i> Isi Inpeksi
                                        </span>
                                    </a>
                                @endif

                                {{-- ADMIN & MANAGEMENT --}}
                                {{--
                                @if (canAccess('inspeksi.workshop.bundlepdf'))
                                    <a href="{{ route('inspeksi.workshop.bundlepdf') }}" target="_blank">
                                        <span class="badge bg-primary px-3 py-2" style="font-size:14px">
                                            <i class="fas fa-download"></i> Bundle PDF
                                        </span>
                                    </a>
                                @endif
                                --}}

                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="row mode-desktop">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="dt-responsive table-responsive">
                            <table id="cbtn-selectors" class="table table-striped table-hover table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;" rowspan="2">No</th>
                                        <th style="width: 95px;" rowspan="2">Tanggal Inspeksi</th>
                                        <th style="width: 50px;" colspan="2">Pembuat</th>
                                        <th style="width: 120px;" rowspan="2">Level</th>
                                        <th style="width: 120px;" rowspan="2">Lokasi</th>
                                        <th style="width: 120px;" rowspan="2">Inspektor</th>
                                        <th style="width: 220px;" rowspan="2">Uraian Temuan</th>
                                        {{-- <th style="width: 110px;">Dokumentasi Temuan</th> --}}
                                        <th style="width: 95px;" rowspan="2">Tingkat Risiko</th>
                                        <th style="width: 220px;" rowspan="2">Tindak Lanjut Perbaikan</th>
                                        <th style="width: 95px;" rowspan="2">Due Date</th>
                                        <th style="width: 110px;" rowspan="2">PIC</th>
                                        <th style="width: 105px;" rowspan="2">Tanggal Perbaikan</th>
                                        {{-- <th style="width: 120px;">Dokumentasi Tindakan Perbaikan</th> --}}
                                        <th style="width: 90px;" rowspan="2">Status</th>
                                        <th style="width: 120px;" rowspan="2">Aksi</th>
                                    </tr>
                                    <tr>
                                        <th>NIK</th>
                                        <th>Nama</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($report as $item)
                                        {{-- @php
                                            $fotoTemuan = array_values(array_filter([
                                                $item->file_temuan ?? null,
                                                $item->file_temuan2 ?? null,
                                                $item->file_temuan3 ?? null,
                                            ]));

                                            $fotoPerbaikan = array_values(array_filter([
                                                $item->file_tindakLanjut ?? null,
                                                $item->file_tindakLanjut2 ?? null,
                                                $item->file_tindakLanjut3 ?? null,
                                            ]));
                                        @endphp --}}

                                        <tr>
                                            <td class="text-center-cell">{{ $loop->iteration }}</td>
                                            <td class="text-center-cell">
                                                {{ \Carbon\Carbon::parse($item->tanggal_kejadian)->format('d-m-Y') ?? '-' }}
                                                {{ \Carbon\Carbon::parse($item->jam_kejadian)->format('H:i') ?? '-' }}
                                            </td>
                                            <td class="text-cell">{{ $item->nik_pic ?? '-' }}</td>
                                            <td class="text-cell">{{ $item->pic ?? '-' }}</td>
                                            <td class="text-cell">{{ $item->level ?? '-' }}</td>
                                            <td class="text-cell">{{ $item->area ?? '-' }}</td>
                                            <td class="text-cell">
                                                @php
                                                    $inspektors = [];

                                                    if($item->inspektor1){
                                                        $inspektors[] = $item->inspektor1 .
                                                            ($item->departemen_inspektor1 ? "\nDept : ".$item->departemen_inspektor1 : '');
                                                    }

                                                    if($item->inspektor2){
                                                        $inspektors[] = $item->inspektor2 .
                                                            ($item->departemen_inspektor2 ? "\nDept : ".$item->departemen_inspektor2 : '');
                                                    }

                                                    if($item->inspektor3){
                                                        $inspektors[] = $item->inspektor3 .
                                                            ($item->departemen_inspektor3 ? "\nDept : ".$item->departemen_inspektor3 : '');
                                                    }

                                                    if($item->inspektor4){
                                                        $inspektors[] = $item->inspektor4 .
                                                            ($item->departemen_inspektor4 ? "\nDept : ".$item->departemen_inspektor4 : '');
                                                    }

                                                    if($item->inspektor5){
                                                        $inspektors[] = $item->inspektor5 .
                                                            ($item->departemen_inspektor5 ? "\nDept : ".$item->departemen_inspektor5 : '');
                                                    }
                                                @endphp

                                                {!! nl2br(e(implode("\n\n", $inspektors))) !!}
                                            </td>
                                            <td class="text-cell">{{ $item->temuan ?? '-' }}</td>

                                            {{-- <td class="img-cell">
                                                @if (count($fotoTemuan))
                                                    <div class="img-group">
                                                        @foreach ($fotoTemuan as $foto)
                                                            <a href="{{ $foto }}" target="_blank" class="img-item">
                                                                <img src="{{ $foto }}" alt="Dokumentasi Temuan">
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div class="img-empty">-</div>
                                                @endif
                                            </td> --}}

                                            <td class="text-center-cell">{{ $item->tingkat_risiko ?? '-' }}</td>
                                            <td class="text-cell">{{ $item->tindak_lanjut ?? '-' }}</td>
                                            <td class="text-center-cell">
                                                {{ $item->due_date ? date('d-m-Y', strtotime($item->due_date)) : '-' }}
                                            </td>
                                            <td class="text-cell">{{ $item->departemen ?? '-' }}</td>
                                            <td class="text-center-cell">
                                                {{ $item->tanggal_perbaikan ? date('d-m-Y', strtotime($item->tanggal_perbaikan)) : '-' }}
                                            </td>

                                            {{-- <td class="img-cell">
                                                @if (count($fotoPerbaikan))
                                                    <div class="img-group">
                                                        @foreach ($fotoPerbaikan as $foto)
                                                            <a href="{{ $foto }}" target="_blank" class="img-item">
                                                                <img src="{{ $foto }}" alt="Dokumentasi Tindakan Perbaikan">
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div class="img-empty">-</div>
                                                @endif
                                            </td> --}}

                                            <td class="text-center-cell">
                                                @if ($item->is_finish)
                                                    <span class="status-badge status-close">Close</span>
                                                @else
                                                    <span class="status-badge status-open">Open</span>
                                                @endif
                                            </td>

                                            <td class="aksi-cell">
                                                <a href="{{ route('form-pengawas-sap.rincian', $item->uuid) }}">
                                                    <span class="badge bg-success">Rincian</span>
                                                </a>

                                                @if (Auth::user()->role == 'ADMIN' || Auth::user()->nik == $item->nik_pic)
                                                    <a href="#">
                                                        <span
                                                            class="badge bg-danger"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteLaporanSAP{{ $item->uuid }}"
                                                        >
                                                            <i class="fas fa-trash-alt"></i> Hapus
                                                        </span>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>

                                        @include('form-sap.delete')
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@include('layout.footer')

<script>
    (function () {
        new DateRangePicker(document.querySelector('#pc-datepicker-8'), {
            buttonClass: 'btn'
        });
    })();
</script>

<script>
    $('#basic-btn').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'print']
    });

    $('#cbtn-selectors').DataTable({
    dom: 'Bfrtip',
    pageLength: 25,
    autoWidth: false,
    scrollX: false,
    columnDefs: [
        { targets: [0, 1, 8, 10, 11, 12], className: 'text-center align-middle' },
        { targets: [12], orderable: false, searchable: false }
    ],
    buttons: [
        {
            extend: 'copyHtml5',
            exportOptions: {
                columns: [0, 1, 2, 3, 4, 6, 7, 8, 9, 10, 11]
            }
        },
        {
            extend: 'excelHtml5',
            exportOptions: {
                columns: [0, 1, 2, 3, 4, 6, 7, 8, 9, 10, 11]
            }
        },
        {
            extend: 'pdfHtml5',
            orientation: 'landscape',
            pageSize: 'A4',
            exportOptions: {
                columns: [0, 1, 2, 3, 4, 6, 7, 8, 9, 10, 11]
            },
            customize: function (doc) {
                doc.content[1].margin = [10, 10, 10, 10];
                doc.styles.tableHeader.alignment = 'center';
                doc.styles.tableHeader.fontSize = 9;
                doc.defaultStyle.fontSize = 8;
            }
        },
        'colvis'
    ]
});

    $('#excel-bg').DataTable({
        dom: 'Bfrtip',
        buttons: [{
            extend: 'excelHtml5',
            customize: function (xlsx) {
                var sheet = xlsx.xl.worksheets['sheet1.xml'];
                $('row c[r^="F"]', sheet).each(function () {
                    if ($('is t', this).text().replace(/[^\d]/g, '') * 1 >= 500000) {
                        $(this).attr('s', '20');
                    }
                });
            }
        }]
    });

    $('#pdf-json').DataTable({
        dom: 'Bfrtip',
        buttons: [{
            text: 'JSON',
            action: function (e, dt, button, config) {
                var data = dt.buttons.exportData();
                $.fn.dataTable.fileSave(new Blob([JSON.stringify(data)]), 'Export.json');
            }
        }]
    });
</script>

