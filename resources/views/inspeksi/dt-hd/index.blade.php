@include('layout.head', ['title' => 'Inspeksi Dump Truck & HD'])
@include('layout.sidebar')
@include('layout.header')

<section class="pc-container">
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Inspeksi</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Dump Truck &amp; HD</a></li>
                        </ul>
                    </div>

                    <div class="col-12">
                        <div class="mb-3 d-flex flex-wrap flex-md-nowrap align-items-center justify-content-between gap-2">
<div class="d-flex align-items-center">
                                <form action="{{ route('inspeksi.dthd') }}" method="GET">
                                    <div class="input-group input-group-sm" id="pc-datepicker-8">
                                        <input type="text"
                                               class="form-control form-control-sm"
                                               placeholder="Start date"
                                               name="rangeStart"
                                               style="max-width:160px"
                                               id="range-start"
                                               value="{{ request('rangeStart') }}">

                                        <span class="input-group-text">s/d</span>

                                        <input type="text"
                                               class="form-control form-control-sm"
                                               placeholder="End date"
                                               name="rangeEnd"
                                               style="max-width:160px"
                                               id="range-end"
                                               value="{{ request('rangeEnd') }}">

                                        <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
                                    </div>
                                </form>
                            </div>
<div class="d-flex flex-wrap gap-2">
                                <a href="{{ url()->previous() }}">
                                    <span class="badge bg-secondary px-3 py-2" style="font-size:14px">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </span>
                                </a>

                                @if (canAccess('inspeksi.dthd.insert'))
                                    <a href="{{ route('inspeksi.dthd.insert') }}">
                                        <span class="badge bg-success px-3 py-2" style="font-size:14px">
                                            <i class="fas fa-plus"></i> Isi Inspeksi
                                        </span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if (session('info'))
                            <div class="alert alert-warning">{{ session('info') }}</div>
                        @endif

                        <div class="dt-responsive table-responsive">
                            <table id="cbtn-selectors" class="table table-striped table-hover table-bordered nowrap">
                                <thead style="text-align:center; vertical-align:middle;">
                                    <tr>
                                        <th>No</th>
                                        <th>Tgl Pembuatan</th>
                                        <th>NIK PIC</th>
                                        <th>Nama PIC</th>
                                        <th>Tanggal / Jam Inspeksi</th>
                                        <th>Lokasi / Area</th>
                                        <th>Jumlah Unit</th>
                                        <th>Penanggung Jawab Area</th>
                                        <th>Nama Inspektor</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sp as $item)
                                        @php
                                            $unitNumbers = is_array($item->unit_numbers)
                                                ? $item->unit_numbers
                                                : (json_decode($item->unit_numbers ?? '[]', true) ?: []);
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                {{ $item->tanggal_pembuatan
                                                    ? date('d-m-Y H:i', strtotime($item->tanggal_pembuatan))
                                                    : '-' }}
                                            </td>
                                            <td>{{ $item->nik_pic ?? '-' }}</td>
                                            <td>{{ $item->pic ?? '-' }}</td>
                                            <td>
                                                {{ $item->tanggal_jam
                                                    ? date('d-m-Y H:i', strtotime($item->tanggal_jam))
                                                    : '-' }}
                                            </td>
                                            <td>{{ $item->lokasi_area ?? '-' }}</td>
                                            <td>{{ $item->penanggung_jawab_area ?? '-' }}</td>
                                            <td class="text-center">{{ count($unitNumbers) }}</td>
                                            <td>
                                                @php
                                                    $namaInspektor = [];
                                                    for ($i = 1; $i <= 8; $i++) {
                                                        $nama = $item->{'nama_inspektor'.$i} ?? null;
                                                        if ($nama) $namaInspektor[] = $nama;
                                                    }
                                                @endphp
                                                {{ count($namaInspektor) ? implode(', ', $namaInspektor) : '-' }}
                                            </td>
                                            <td class="text-center">
                                                @if (Route::has('inspeksi.dthd.preview'))
                                                    <a href="{{ route('inspeksi.dthd.preview', $item->uuid) }}"
                                                       class="avtar avtar-s btn btn-primary btn-sm"
                                                       title="Preview">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                @endif

                                                @if (Route::has('inspeksi.dthd.delete'))
                                                    <a href="#"
                                                       class="avtar avtar-s btn btn-danger btn-sm"
                                                       data-bs-toggle="modal"
                                                       data-bs-target="#deleteDTHD{{ $item->id }}"
                                                       title="Hapus">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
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
        </div>
    </div>
</section>

@include('layout.footer')

<script>
    (function () {
        const pickerElement = document.querySelector('#pc-datepicker-8');
        if (pickerElement && typeof DateRangePicker !== 'undefined') {
            new DateRangePicker(pickerElement, {
                buttonClass: 'btn'
            });
        }
    })();
    $(document).ready(function () {
        if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#cbtn-selectors')) {
            $('#cbtn-selectors').DataTable({
                dom: 'Bfrtip',
                scrollX: true,
                language: {
                    emptyTable: 'Belum ada data inspeksi DT & HD.',
                    zeroRecords: 'Data inspeksi tidak ditemukan.'
                },
                buttons: [
                    {
                        extend: 'copyHtml5',
                        exportOptions: { columns: ':visible' }
                    },
                    {
                        extend: 'excelHtml5',
                        exportOptions: { columns: ':visible' }
                    },
                    {
                        extend: 'pdfHtml5',
                        orientation: 'landscape',
                        pageSize: 'A4',
                        exportOptions: { columns: ':visible' }
                    },
                    'colvis'
                ]
            });
        }
    });
</script>
