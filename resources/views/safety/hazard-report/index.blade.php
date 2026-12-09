@include('layout.head', ['title' => 'Daftar Laporan Inspeksi'])
@include('layout.sidebar')
@include('layout.header')

<style>
    .mode-desktop {
        display: block;
    }
    .mode-hp {
        display: none;
    }

    @media (max-width: 768px) {
        .mode-desktop {
            display: none;
        }
        .mode-hp {
            display: block;
        }
    }
    .accordion-modern .accordion-item{
        border:none;
        border-radius:12px;
        margin-bottom:12px;
        overflow:hidden;
        box-shadow:0 4px 14px rgba(0,0,0,0.06);
    }

    .accordion-modern .accordion-button{
        background:#ffffff;
        font-weight:600;
        font-size:11px;
        padding:14px 18px;
    }

    .accordion-modern .accordion-button:not(.collapsed){
        background:#f8fafc;
        color:#111;
        box-shadow:none;
    }

    .accordion-modern .accordion-body{
        background:#fafafa;
        padding:20px;
    }

    .info-label{
        font-size:13px;
        font-weight:600;
        color:#666;
        margin-bottom:4px;
    }

    .info-value{
        font-size:14px;
        color:#222;
    }

    .btn-action{
        padding:6px 14px;
        border-radius:8px;
        font-size:13px;
        font-weight:500;
        text-decoration:none;
    }

    .btn-rincian{
        background:#22c55e;
        color:white;
    }

    .btn-rincian:hover{
        background:#16a34a;
    }

    .btn-hapus{
        background:#ef4444;
        color:white;
    }

    .btn-hapus:hover{
        background:#dc2626;
    }

    .text-wrap-cell {
        white-space: normal !important;
        word-break: break-word;
        overflow-wrap: break-word;
        max-width: 180px;
        min-width: 140px;
        vertical-align: top;
    }

    .mobile-filter{
        display:none;
    }

    @media (max-width:768px){

        .mobile-filter{
            display:block;
            margin-bottom:15px;
        }

        .mobile-filter .form-control,
        .mobile-filter .form-select{
            height:46px;
            margin-bottom:10px;
            border-radius:10px;
            font-size:14px;
        }

        .mobile-filter .btn{
            width:100%;
            height:30px;
            border-radius:10px;
            margin-bottom:10px;
        }

        .mobile-action{
            display:flex;
            gap:10px;
        }

        .mobile-action a{
            flex:1;
        }

    }

    #mobile-datepicker .form-control{
        height:46px;
        font-size:14px;
    }

    #mobile-datepicker .input-group-text{
        height:46px;
        font-size:13px;
        padding:0 10px;
    }

</style>



<section class="pc-container">
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <ul class="breadcrumb">
                            {{-- <li class="breadcrumb-item"><a href="javascript: void(0)">Home</a></li> --}}
                            <li class="breadcrumb-item"><a href="javascript: void(0)">Daftar Laporan Hazard</a></li>
                        </ul>
                    </div>
                    <div class="col-12 d-none d-md-block">
                        <div class="mb-3 d-flex flex-wrap flex-md-nowrap align-items-center justify-content-between gap-2">

                            {{-- FILTER TANGGAL --}}
                            <div class="d-flex align-items-center">
                                <form action="" method="get">
                                    <div class="input-group" id="pc-datepicker-10">
                                        <input
                                            type="text"
                                            class="form-control form-control-sm"
                                            placeholder="Start date"
                                            name="rangeStart"
                                            style="max-width: 200px;"
                                            id="range-start"
                                            value="{{ request('rangeStart') }}"
                                        >

                                        <span class="input-group-text">s/d</span>

                                        <input
                                            type="text"
                                            class="form-control form-control-sm"
                                            placeholder="End date"
                                            name="rangeEnd"
                                            style="max-width: 200px;"
                                            id="range-end"
                                            value="{{ request('rangeEnd') }}"
                                        >

                                        <span class="input-group-text">Departemen</span>
                                        <select
                                            name="departemen"
                                            class="form-select form-select-sm"
                                            style="max-width: 150px;"
                                        >
                                            <option value="" {{ request()->filled('departemen') ? '' : 'selected' }}>All</option>

                                            @foreach ($departemen as $depar)
                                                <option value="{{ $depar->id }}"
                                                    {{ request('departemen') == $depar->id ? 'selected' : '' }}>
                                                    {{ $depar->keterangan }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <span class="input-group-text">Status</span>
                                        <select name="status" class="form-select form-select-sm" style="max-width: 180px;">
                                            @if (Auth::user()->id == 3)
                                                <option value="" {{ request('status') == '' ? 'selected' : '' }}>All</option>
                                                <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                                                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                                                <option value="need_review" {{ request('status') == 'need_review' ? 'selected' : '' }}>Need Review</option>
                                                <option value="need_review_safety" {{ request('status') == 'need_review_safety' ? 'selected' : '' }}>Need Review Safety</option>
                                                <option value="reject" {{ request('status') == 'reject' ? 'selected' : '' }}>Reject</option>
                                            @else

                                                <option value="" {{ request('status') == '' ? 'selected' : '' }}>All</option>
                                                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Open</option>
                                                <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Close</option>

                                            @endif
                                        </select>

                                        <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>

                                        @php
                                            $akses = json_decode(\App\Models\RefConf::where('id', 36)->value('value') ?? '[]', true) ?: [];
                                            $aksesComplainGA = json_decode(\App\Models\RefConf::where('id', 39)->value('value') ?? '[]', true) ?: [];
                                        @endphp

                                        @if(Auth::user()->id == 3 || in_array(Auth::user()->nik, $akses))
                                            <button
                                                type="submit"
                                                name="export"
                                                value="excel"
                                                class="btn btn-success btn-sm d-inline-flex align-items-center justify-content-center gap-1 px-2"
                                            >
                                                <i class="fas fa-download"></i>
                                                <span>Download</span>
                                            </button>
                                        @endif
                                        @if(Auth::user()->id == 3 || in_array(Auth::user()->nik, $aksesComplainGA))
                                        <a href="{{ route('hazard-report.riwayat-ga') }}"
                                            class="btn btn-danger btn-sm d-inline-flex align-items-center justify-content-center gap-1 px-2">
                                                <i class="fas fa-history"></i>
                                                Complain Fasilitas GA
                                            </a>
                                        @endif
                                        @if(Auth::user()->id == 3)
                                            <button
                                                type="button"
                                                class="btn btn-warning btn-sm d-inline-flex align-items-center justify-content-center gap-1 px-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#trashHazardModal">

                                                <i class="fas fa-trash-restore-alt me-1"></i>
                                                <span>Recycle Bin</span>

                                                @if(isset($totalDeleted) && $totalDeleted > 0)
                                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                        {{ $totalDeleted }}
                                                    </span>
                                                @endif

                                            </button>
                                            @include('safety.hazard-report.modal.recycle-bin')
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
                                @if (canAccess('hazard-report.insert'))
                                    <a href="{{ route('hazard-report.insert') }}">
                                        <span class="badge bg-success px-3 py-2" style="font-size:14px">
                                            <i class="fas fa-plus"></i> Buat Hazard Report
                                        </span>
                                    </a>
                                @endif

                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="mobile-filter">

            <form method="GET">

                <input
                    type="search"
                    name="keyword"
                    class="form-control"
                    placeholder="🔍 Cari No. Hazard, Departemen, Bahaya..."
                    value="{{ request('keyword') }}">

                <div class="input-group mb-2" id="mobile-datepicker">
                    <input
                        type="text"
                        id="range-start-mobile"
                        name="rangeStart"
                        class="form-control"
                        placeholder="Tanggal Awal"
                        value="{{ request('rangeStart') }}">

                    <span class="input-group-text">s/d</span>

                    <input
                        type="text"
                        id="range-end-mobile"
                        name="rangeEnd"
                        class="form-control"
                        placeholder="Tanggal Akhir"
                        value="{{ request('rangeEnd') }}">
                </div>

                <select class="form-select" name="status">

                    @if (Auth::user()->id == 3)
                        <option value="">All</option>
                        <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                        <option value="need_review" {{ request('status') == 'need_review' ? 'selected' : '' }}>Need Review</option>
                        <option value="need_review_safety" {{ request('status') == 'need_review_safety' ? 'selected' : '' }}>Need Review Safety</option>
                        <option value="reject" {{ request('status') == 'reject' ? 'selected' : '' }}>Reject</option>

                    @else
                        <option value="">All</option>
                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Open</option>
                        <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Close</option>
                    @endif

                </select>

                <button class="btn btn-primary">
                    <i class="fas fa-search"></i>
                    Tampilkan
                </button>

            </form>

            <div class="mobile-action">

            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>

            @if (canAccess('hazard-report.insert'))
            <a href="{{ route('hazard-report.insert') }}" class="btn btn-success">
                <i class="fas fa-plus"></i>
                Buat
            </a>
            @endif

            </div>

            </div>

        <div class="row mode-hp">
            <div class="col-sm-12">
                <div class="card">
                    <div class="accordion accordion-modern" id="accordionFlushExample">
                        @foreach ($hazard as $item)
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapse{{ $item->uuid }}">

                                    <div class="d-flex justify-content-between w-100 align-items-center">

                                        <span>
                                        {{ $loop->iteration }}.
                                        {{ date('d M Y', strtotime($item->tanggal_pelaporan)) }}
                                        {{ date('H:m', strtotime($item->tanggal_pelaporan)) }}
                                        •
                                        {{ $item->nama_departemen ?? '-' }}
                                        </span>
                                            @if ($item->status == 0 && $item->verified_penerima == null)
                                                -
                                            @elseif($item->status == 1 && $item->verified_penerima == null)
                                                <span class="badge bg-warning">Open</span>
                                            @elseif($item->status == 2 && $item->verified_scc == null)
                                                <span class="badge bg-info">Need Review Safety</span>
                                            @elseif($item->status == 2 && $item->verified_scc != null)
                                                <span class="badge bg-success">Close</span>
                                            @else
                                                No Status
                                            @endif



                                    </div>

                                </button>
                            </h2>
                            <div id="flush-collapse{{ $item->uuid }}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">

                                <div class="row">

                                    <div class="col-12 mb-3">
                                        <div class="info-label">No. Hazard</div>
                                        <div class="info-value">{{ $item->no_inspeksi ?? '-' }}</div>
                                    </div>

                                    <div class="col-6 mb-3">
                                        <div class="info-label">Shift</div>
                                        <div class="info-value">{{ $item->shift ?? '-' }}</div>
                                    </div>

                                    <div class="col-6 mb-3">
                                        <div class="info-label">Perusahaan</div>
                                        <div class="info-value">{{ $item->perusahaan ?? '-' }}</div>
                                    </div>

                                    <div class="col-6 mb-3">
                                        <div class="info-label">Departemen</div>
                                        <div class="info-value">{{ $item->nama_departemen ?? '-' }}</div>
                                    </div>

                                    <div class="col-6 mb-3">
                                        <div class="info-label">Lokasi</div>
                                        <div class="info-value">{{ $item->lokasi ?? '-' }}</div>
                                     </div>

                                    <div class="col-6 mb-3">
                                        <div class="info-label">Bahaya</div>
                                        <div class="info-value">{{ $item->bahaya ?? '-' }}</div>
                                     </div>

                                </div>

                                    <div class="mt-3">

                                        <a href="{{ route('hazard-report.review', $item->uuid) }}"
                                            class="btn-action btn-rincian me-2">
                                            Lihat
                                        </a>

                                        @if (Auth::user()->role == 'ADMIN')
                                        <a href="#"
                                            class="btn-action btn-hapus"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteHazardReport{{ $item->uuid }}">
                                            Hapus
                                        </a>
                                        @endif

                                    </div>

                                </div>

                            </div>
                        </div>
                        {{-- @include('safety.hazard-report.delete') --}}

                        @endforeach

                      </div>
                </div>
            </div>
        </div>

        <div class="row mode-desktop">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="dt-responsive table-responsive">
                            <table id="cbtn-selectors" class="table table-striped table-hover table-bordered">
                                <thead style="text-align: center; vertical-align: middle;">
                                    <tr>
                                        <th>No</th>
                                        <th>No. Hazard</th>
                                        <th>Tanggal Pelaporan</th>
                                        <th>Waktu</th>
                                        <th>Shift</th>
                                        <th>Perusahaan</th>
                                        <th>Departemen Tujuan</th>
                                        <th>Lokasi</th>
                                        <th>Bahaya</th>
                                        <th>Status SCC</th>
                                        <th>Status Penerima</th>
                                        <th>Aksi</th>
                                    </tr>

                                </thead>
                                <tbody>
                                    @foreach ($hazard as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->no_inspeksi }}</td>
                                        <td>{{ date('d-m-Y', strtotime($item->tanggal_pelaporan)) }}</td>
                                        <td>{{ date('H:i', strtotime($item->tanggal_pelaporan)) }}</td>
                                        <td>{{ $item->shift }}</td>
                                        <td>{{ $item->perusahaan }}</td>
                                        <td>{{ $item->nama_departemen }}</td>
                                        <td class="text-wrap-cell">{{ $item->lokasi }}</td>
                                        <td class="text-wrap-cell">{{ $item->bahaya }}</td>
                                        <td>
                                            @if ($item->verified_scc == 'reject')
                                                <span class="badge bg-danger">Reject</span>
                                            @elseif($item->verified_scc == 'accept')
                                                <span class="badge bg-success">Accepted</span>
                                            @elseif($item->status == 2 && $item->verified_scc == 'accept')
                                                <span class="badge bg-info">Close</span>
                                            @elseif($item->status == 0 && $item->verified_scc == null)
                                                <span class="badge bg-info">Need Review Safety</span>
                                            @elseif($item->status == 2 && $item->verified_penerima != null && $item->verified_scc == null)
                                            <span class="badge bg-info">Need Review</span>
                                            @else
                                                No Status
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->status == 0 && $item->verified_penerima == null)
                                                -
                                            @elseif($item->status == 1 && $item->verified_penerima == null)
                                                <span class="badge bg-warning">Open</span>
                                            @elseif($item->status == 2 && $item->verified_scc == null)
                                                <span class="badge bg-info">Need Review Safety</span>
                                            @elseif($item->status == 2 && $item->verified_scc != null)
                                                <span class="badge bg-success">Close</span>
                                            @else
                                                No Status
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('hazard-report.review', $item->uuid) }}"
                                                class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                                                    <i class="fas fa-eye me-1"></i> Lihat
                                                </a>

                                                @if ($item->verified_scc == null || $item->verified_scc == '' || Auth::user()->id == 3)
                                                    <button class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteHazardReport{{ $item->uuid }}">
                                                        <i class="fas fa-trash-alt me-1"></i> Hapus
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @include('safety.hazard-report.delete')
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
        const datepicker_range = new DateRangePicker(document.querySelector('#pc-datepicker-10'), {
            buttonClass: 'btn'
        });
    })();

</script>
<script>

document.getElementById('searchDeleted').addEventListener('keyup', function () {

    let value = this.value.toLowerCase();

    document.querySelectorAll('#deletedTable tbody tr').forEach(function(row){

        row.style.display = row.innerText.toLowerCase().includes(value)
            ? ''
            : 'none';

    });

});

$(document).on('click', '.btnRestore', function () {

    let btn = $(this);
    let uuid = btn.data('id');

    // Optional: disable tombol agar tidak diklik berkali-kali
    btn.prop('disabled', true);

    $.ajax({

        url: '/hazard-report/restore/' + uuid + '',
        type: 'POST',

        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },

        success: function (res) {

            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Hazard Report berhasil dipulihkan.',
                timer: 1200,
                showConfirmButton: false
            });

            // Tutup modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('trashHazardModal'));
            modal.hide();

            // Refresh halaman
            setTimeout(function () {
                location.reload();
            }, 1200);

        },

        error: function () {

            btn.prop('disabled', false);

            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Data gagal dipulihkan.'
            });

        }

    });

});

</script>
<script>
    $('#basic-btn').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'print']
    });

    $('#cbtn-selectors').DataTable({
        dom: 'Bfrtip',
        pageLength: 25,
        buttons: [{
                extend: 'copyHtml5',
                exportOptions: {
                    columns: [0, ':visible']
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'pdfHtml5',
                orientation: 'landscape',
                pageSize: 'A4',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14]
                },
                customize: function (doc) {
                    doc.content[1].margin = [10, 10, 10, 10];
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

    // [ Custom File (JSON) ]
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

    const mobilePicker = new DateRangePicker(
        document.querySelector('#mobile-datepicker'),
        {
            buttonClass: 'btn',
            autohide: true
        }
    );

</script>

