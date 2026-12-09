@include('layout.head', ['title' => 'Riwayat Complain Fasilitas dari Hazard Report GA'])
@include('layout.sidebar')
@include('layout.header')

<style>
    .ga-summary-card{border:0;border-radius:12px;box-shadow:0 3px 14px rgba(0,0,0,.045);height:100%}
    .ga-summary-label{color:#6b7280;font-size:13px}
    .ga-summary-number{font-size:27px;font-weight:700;line-height:1.4}
    .ga-filter-card,.ga-table-card{border:1px solid #edf0f2;border-radius:10px}
    .ga-filter-card .form-control,.ga-filter-card .form-select{min-height:42px;font-size:13px}
    .ga-table-wrapper{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
    .ga-table{width:100%;min-width:1550px;table-layout:fixed;border-collapse:collapse;font-size:12px;margin-bottom:0}
    .ga-table th{background:#f8fafc;color:#374151;font-size:11px;font-weight:700;text-align:center;text-transform:uppercase;vertical-align:middle;white-space:nowrap;padding:11px 8px}
    .ga-table td{padding:10px 8px;vertical-align:middle;border-color:#e9ecef}
    .ga-table tbody tr:hover{background:#f8fafc}
    .ga-cell{white-space:normal;overflow-wrap:anywhere;word-break:break-word;line-height:1.5}
    .ga-no{width:45px;text-align:center}
    .ga-hazard-no{width:165px}
    .ga-date{width:135px;text-align:center}
    .ga-reporter{width:175px}
    .ga-company{width:155px}
    .ga-department{width:145px}
    .ga-location{width:180px}
    .ga-danger{width:230px}
    .ga-status{width:100px;text-align:center}
    .ga-note{width:260px}
    .ga-action{width:125px;text-align:center}
    .ga-badge{display:inline-block;padding:5px 9px;border-radius:6px;font-size:10px;font-weight:700;white-space:nowrap}
    .ga-badge-reject{color:#fff;background:#dc3545}
    .ga-badge-deleted{color:#fff;background:#e99a00}
    .ga-btn-detail{display:inline-flex;align-items:center;justify-content:center;gap:5px;padding:7px 10px;color:#fff;background:#0d6efd;border-radius:6px;font-size:11px;font-weight:600;text-decoration:none;white-space:nowrap}
    .ga-btn-detail:hover{color:#fff;background:#0b5ed7}
    .ga-empty{padding:45px 15px!important;color:#9ca3af;text-align:center}
    .ga-pagination{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-top:18px}
    @media(max-width:768px){.ga-summary-number{font-size:23px}.ga-filter-card .form-control,.ga-filter-card .form-select{margin-bottom:10px}.ga-filter-card button{width:100%}.ga-page-heading{align-items:flex-start!important}.ga-page-heading .btn{font-size:11px}.ga-table{min-width:1550px}}
/* Pagination Bootstrap */
.ga-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 20px;
}

.ga-pagination-links .pagination {
    margin-bottom: 0;
}

/* Text wrapping */
.ga-table {
    table-layout: fixed;
    width: 100%;
}

.ga-table th,
.ga-table td {
    vertical-align: middle;
}

.ga-table td.ga-cell {
    white-space: normal !important;
    overflow-wrap: anywhere !important;
    word-break: break-word !important;
    line-height: 1.5;
}

/* Kolom bahaya */
.ga-danger {
    width: 230px;
}

/* Kolom lokasi */
.ga-location {
    width: 180px;
}

/* Kolom catatan SCC */
.ga-note {
    width: 260px;
}

/* Batasi tinggi baris agar tidak terlalu panjang */
.ga-table tbody td {
    max-height: 150px;
}

/* Mobile */
@media(max-width: 768px) {
    .ga-pagination {
        flex-direction: column;
        align-items: flex-start;
    }

    .ga-pagination-links {
        width: 100%;
        overflow-x: auto;
    }
}
</style>

<section class="pc-container">
    <div class="pc-content">
        <div class="page-header mb-3">
            <div class="page-block">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('hazard-report.index') }}">Hazard Report</a></li>
                    <li class="breadcrumb-item">Riwayat GA</li>
                </ul>
                <div class="d-flex justify-content-between align-items-center ga-page-heading">
                    <h4 class="mb-0">Riwayat Complain Fasilitas dari Hazard Report GA</h4>
                    <a href="{{ route('hazard-report.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="card ga-filter-card mb-3"><div class="card-body">
            <form method="GET" action="{{ route('hazard-report.riwayat-ga') }}">
                <div class="row g-2 align-items-center">
                    <div class="col-lg-6">
                        <input type="search" name="keyword" class="form-control"
                            placeholder="Cari No. Hazard, Lokasi, Bahaya..." value="{{ request('keyword') }}">
                    </div>
                    {{-- <div class="col-lg-3">
                        <select name="jenis" class="form-select">
                            <option value="">Semua Riwayat</option>
                            <option value="reject" {{ request('jenis') == 'reject' ? 'selected' : '' }}>Rejected</option>
                            <option value="deleted" {{ request('jenis') == 'deleted' ? 'selected' : '' }}>Deleted</option>
                        </select>
                    </div> --}}
                    <div class="col-lg-3">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i> Tampilkan</button>
                        @if(request()->hasAny(['keyword','jenis']))
                            <a href="{{ route('hazard-report.riwayat-ga') }}" class="btn btn-light btn-sm ms-1">Reset</a>
                        @endif
                    </div>
                </div>
            </form>
        </div></div>

        <div class="card ga-table-card"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div><h6 class="mb-1">Daftar Riwayat Hazard Report</h6><small class="text-muted">Departemen Tujuan: General Affair</small></div>
                <span class="badge bg-secondary">{{ $hazard->total() }} Data</span>
            </div>

            <div class="ga-table-wrapper">
                <table class="table table-bordered table-striped ga-table">
                    <thead><tr>
                        <th class="ga-no">No</th><th class="ga-hazard-no">No. Hazard</th><th class="ga-date">Tanggal</th>
                        <th class="ga-company">Perusahaan</th><th class="ga-department">Departemen Tujuan</th>
                        <th class="ga-location">Lokasi</th><th class="ga-danger">Bahaya</th>
                        <th class="ga-action">Aksi</th>
                    </tr></thead>
                    <tbody>
                    @forelse($hazard as $item)
                        <tr>
                            <td class="text-center">{{ $hazard->firstItem() + $loop->index }}</td>
                            <td class="ga-cell"><strong>{{ $item->no_inspeksi ?? '-' }}</strong></td>
                            <td class="text-center">{{ $item->tanggal_pelaporan ? \Carbon\Carbon::parse($item->tanggal_pelaporan)->format('d-m-Y H:i') : '-' }}</td>
                           
                            <td class="ga-cell">{{ $item->perusahaan ?? '-' }}</td>
                            <td class="ga-cell">{{ $item->nama_departemen ?? '-' }}</td>
                            <td class="ga-cell">{{ $item->lokasi ?? '-' }}</td>
                            <td class="ga-cell">{{ $item->bahaya ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('hazard-report.riwayat-ga.show', $item->uuid) }}" class="ga-btn-detail">
                                    <i class="fas fa-eye"></i> Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="11" class="ga-empty">
                            <i class="fas fa-folder-open fa-3x mb-3"></i>
                            <div>Tidak ada riwayat Hazard Report GA.</div>
                        </td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="ga-pagination">

                <small class="text-muted">
                    Menampilkan
                    {{ $hazard->firstItem() ?? 0 }}
                    sampai
                    {{ $hazard->lastItem() ?? 0 }}
                    dari
                    {{ $hazard->total() }} data
                </small>

                <div class="ga-pagination-links">
                    {{ $hazard->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
    </div>
</section>

@include('layout.footer')
