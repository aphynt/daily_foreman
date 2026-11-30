@include('layout.head', ['title' => 'Inspeksi Kegiatan Drilling & Blasting'])
@include('layout.sidebar')
@include('layout.header')

<section class="pc-container">
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="javascript:void(0)">Inspeksi</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="javascript:void(0)">Drilling &amp; Blasting</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-12">
                        <div class="index-toolbar">
                            <form action="{{ route('inspeksi.drillingblasting') }}" method="GET" class="date-filter">
                                <div class="input-group input-group-sm">
                                    <input
                                        type="date"
                                        class="form-control"
                                        name="rangeStart"
                                        value="{{ request('rangeStart', date('Y-m-d')) }}"
                                    >
                                    <span class="input-group-text">s/d</span>
                                    <input
                                        type="date"
                                        class="form-control"
                                        name="rangeEnd"
                                        value="{{ request('rangeEnd', date('Y-m-d')) }}"
                                    >
                                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                                </div>
                            </form>

                            <div class="index-actions">
                                <a href="{{ url()->previous() }}" class="index-btn index-btn-back">
                                    <i class="ti ti-arrow-left"></i>
                                    <span>Kembali</span>
                                </a>

                                @if (canAccess('inspeksi.drillingblasting.insert'))
                                    <a href="{{ route('inspeksi.drillingblasting.insert') }}" class="index-btn index-btn-add">
                                        <i class="ti ti-plus"></i>
                                        <span>Isi Inspeksi</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('info'))
            <div class="alert alert-warning">{{ session('info') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="dt-responsive table-responsive">
                    <table id="table-inspeksi" class="table table-striped table-hover table-bordered nowrap">
                        <thead class="text-center align-middle">
                            <tr>
                                <th rowspan="2">No</th>
                                <th rowspan="2">Tgl Inspeksi</th>
                                <th rowspan="2">Waktu</th>
                                <th rowspan="2">Lokasi</th>
                                <th rowspan="2">Pit</th>
                                <th colspan="2">PIC</th>
                                <th rowspan="2">Aksi</th>
                            </tr>
                            <tr>
                                <th>NIK</th>
                                <th>Nama</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sp as $i => $item)
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td>{{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') : '-' }}</td>
                                    <td>{{ $item->waktu ? $item->waktu . ' Wita' : '-' }}</td>
                                    <td>{{ $item->lokasi ?: '-' }}</td>
                                    <td>{{ $item->pit ?: '-' }}</td>
                                    <td>{{ $item->pic ?? '-' }}</td>
                                    <td>{{ $item->nama_pic ?? '-' }}</td>
                                    <td class="text-center text-nowrap">
                                        <a
                                            href="{{ route('inspeksi.drillingblasting.preview', $item->uuid) }}"
                                            class="btn btn-primary btn-sm action-icon"
                                            title="Preview"
                                        >
                                            <i class="ti ti-eye"></i>
                                        </a>

                                        @if (canAccess('inspeksi.drillingblasting.delete'))
                                            <form
                                                action="{{ route('inspeksi.drillingblasting.delete', $item->id) }}"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Hapus data inspeksi ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm action-icon" title="Hapus">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .index-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .date-filter {
        flex: 1 1 420px;
        max-width: 620px;
    }

    .date-filter .input-group {
        flex-wrap: nowrap;
    }

    .date-filter .form-control {
        min-width: 145px;
    }

    .index-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
    }

    .index-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 36px;
        padding: 8px 13px;
        border: 1px solid transparent;
        border-radius: 5px;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        line-height: 1;
        text-decoration: none;
        white-space: nowrap;
    }

    .index-btn i {
        font-size: 16px;
    }

    .index-btn-back {
        background: #6c757d;
        border-color: #6c757d;
    }

    .index-btn-back:hover {
        color: #fff;
        background: #5c636a;
    }

    .index-btn-add {
        background: #198754;
        border-color: #198754;
    }

    .index-btn-add:hover {
        color: #fff;
        background: #157347;
    }

    .action-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        padding: 0;
    }

    .action-icon i {
        font-size: 16px;
    }

    #table-inspeksi thead th {
        vertical-align: middle;
        text-align: center;
        white-space: nowrap;
    }

    #table-inspeksi tbody td {
        vertical-align: middle;
    }

    @media (max-width: 767.98px) {
        .date-filter {
            flex-basis: 100%;
            max-width: 100%;
        }

        .date-filter .form-control {
            min-width: 0;
        }

        .index-actions {
            width: 100%;
            justify-content: flex-start;
        }
    }
</style>

@include('layout.footer')

<script>
    $(document).ready(function () {
        if ($.fn.DataTable.isDataTable('#table-inspeksi')) {
            $('#table-inspeksi').DataTable().destroy();
        }

        $('#table-inspeksi').DataTable({
            dom: 'Bfrtip',
            scrollX: true,
            order: [],
            language: {
                emptyTable: 'Belum ada data inspeksi pada rentang tanggal ini.',
                zeroRecords: 'Data inspeksi tidak ditemukan.',
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data untuk ditampilkan',
                infoFiltered: '(difilter dari _MAX_ total data)',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            },
            buttons: [
                {
                    extend: 'copyHtml5',
                    exportOptions: {
                        columns: ':visible'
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
                        columns: ':visible'
                    }
                },
                'colvis'
            ]
        });
    });
</script>
