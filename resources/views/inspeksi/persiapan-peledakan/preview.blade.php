@include('layout.head', ['title' => 'INSPEKSI PERSIAPAN PELEDAKAN'])
@include('layout.sidebar')
@include('layout.header')
@php
    use Carbon\Carbon;
    use Illuminate\Support\Str;

    $report = $ab;

    $isChecked = function ($value) {
        return (int) $value === 1 ? 'checked' : '';
    };

    $imageUrl = function ($path) {
        if (!$path) return null;

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    };

    $foto1 = $imageUrl($report->dokumentasi_1 ?? null);
    $foto2 = $imageUrl($report->dokumentasi_2 ?? null);

@endphp
<section class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row g-3">
                           <div class="col-12">
                                <div class="row align-items-center">

                                    <div class="col-6">
                                        <img src="{{ asset('dashboard/assets') }}/images/logo-full.png"
                                            class="img-fluid"
                                            alt="images"
                                            style="max-width:160px;">
                                    </div>

                                    <div class="col-6 text-end">
                                        <h6 class="mb-0">FM-ENG-DB-37/02/30/11/26</h6>
                                    </div>

                                </div>
                            </div>
                            <h5 style="text-align: center;">INSPEKSI PERSIAPAN PELEDAKAN</h5>
                            <div class="col-sm-2">
                                <div class="border rounded p-3">
                                    <h6 class="mb-0">Pit/Lokasi:</h6>
                                    <h5>{{ $ab->lokasi }}</h5>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="border rounded p-3">
                                    <h6 class="mb-0">Hari/ Waktu:</h6>
                                    <h5>{{ Carbon::parse($ab->date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }} {{ Carbon::parse($ab->time)->locale('id')->isoFormat('HH:mm') }}</h5>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="text-center">
                                            <tr>
                                                <th rowspan="2">No</th>
                                                <th rowspan="2">Point Yang Diperiksa</th>
                                                <th colspan="3">Cek</th>
                                                <th rowspan="2">Keterangan</th>
                                            </tr>
                                            <tr>
                                                <th>Ya</th>
                                                <th>Tidak</th>
                                                <th>N/A</th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody>

                                            {{-- 1. PEMASANGAN TANDA PEMBERITAHUAN --}}
                                            <tr>
                                                <th colspan="6">1. Pemasangan Tanda Pemberitahuan Ada Peledakan Hari Ini</th>
                                            </tr>
                                            <tr>
                                                <td>1</td>
                                                <td>Apakah papan informasi peledakan sudah terpasang bendera merah?</td>
                                                <td>{{ $ab->kondisi_lokasi_1_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_1_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_1_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_1_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td>Apakah tanggal, bulan, tahun dan waktu peledakan di papan pengumuman sudah terpasang dengan benar?</td>
                                                <td>{{ $ab->kondisi_lokasi_2_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_2_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_2_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_2_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td>Apakah sudah dipasang bendera merah pada jarak 200 meter sebagai batas aman unit?</td>
                                                <td>{{ $ab->kondisi_lokasi_3_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_3_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_3_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_3_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>4</td>
                                                <td>Apakah sudah dipasang bendera hijau pada jarak 500 meter sebagai batas aman manusia?</td>
                                                <td>{{ $ab->kondisi_lokasi_4_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_4_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_4_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_4_note }}</td>
                                            </tr>

                                            {{-- 2. LOKASI RENCANA PELEDAKAN --}}
                                            <tr>
                                                <th colspan="6">2. Lokasi Rencana Peledakan</th>
                                            </tr>
                                            <tr>
                                                <td>5</td>
                                                <td>Apakah ada jalan masuk ke lokasi peledakan?</td>
                                                <td>{{ $ab->kondisi_lokasi_5_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_5_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_5_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_5_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>6</td>
                                                <td>Apakah lokasi sudah terdapat tanggul yang standar?</td>
                                                <td>{{ $ab->kondisi_lokasi_6_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_6_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_6_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_6_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>7</td>
                                                <td>Bagaimana kondisi keseluruhan lubang bor (kering, basah, dll.)?</td>
                                                <td>{{ $ab->kondisi_lokasi_7_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_7_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_7_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_7_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>8</td>
                                                <td>Apakah jarak antar lubang bor (Spasi) adalah 8/10 m?</td>
                                                <td>{{ $ab->kondisi_lokasi_8_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_8_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_8_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_8_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>9</td>
                                                <td>Apakah jarak antar lubang bor (Burden) adalah 7/9 m?</td>
                                                <td>{{ $ab->kondisi_lokasi_9_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_9_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_9_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_9_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>10</td>
                                                <td>Apakah kedalaman lubang bor sudah standar (4–7 m)?</td>
                                                <td>{{ $ab->kondisi_lokasi_10_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_10_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_10_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_10_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>11</td>
                                                <td>Apakah ada area zona kritis dari Geotek (Crack, Sliding, dll.) dalam radius kurang dari 500 m?</td>
                                                <td>{{ $ab->kondisi_lokasi_11_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_11_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_11_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_11_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>12</td>
                                                <td>Jika dekat dengan area zona kritis (Crack, Sliding, dll.) dalam radius kurang dari 500 m, apakah sudah diinformasikan mengenai hal tersebut?</td>
                                                <td>{{ $ab->kondisi_lokasi_12_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_12_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_12_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_12_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>13</td>
                                                <td>Jika dekat dengan slope, apakah jarak lubang/baris lubang terdekat dengan slope sudah sesuai standar?</td>
                                                <td>{{ $ab->kondisi_lokasi_13_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_13_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_13_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_13_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>14</td>
                                                <td>Jika dekat dengan lapisan batubara, apakah jarak lubang bor dekat batubara sudah sesuai standar, baik dari sisi benar maupun sisi salahnya?</td>
                                                <td>{{ $ab->kondisi_lokasi_14_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_14_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_14_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_14_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>15</td>
                                                <td>Apakah di dekat lokasi blasting terdapat area batubara yang sudah dibersihkan?</td>
                                                <td>{{ $ab->kondisi_lokasi_15_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_15_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_15_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_15_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>16</td>
                                                <td>Jika terdapat area batubara yang sudah dibersihkan di dekat lokasi blasting, apakah sudah mendapatkan izin/perintah dari PT. Kideco untuk dilakukan eksekusi peledakan?</td>
                                                <td>{{ $ab->kondisi_lokasi_16_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_16_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_16_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_16_note }}</td>
                                            </tr>

                                            {{-- 3. PENEMPATAN BAHAN PELEDAK DAN ACCESORIS --}}
                                            <tr>
                                                <th colspan="6">3. Penempatan Bahan Peledak dan Accesoris</th>
                                            </tr>
                                            <tr>
                                                <td>17</td>
                                                <td>Apakah accesoris terkumpul di tempat yang aman dari kegiatan pengisian bahan peledak dan lalu lintas kendaraan?</td>
                                                <td>{{ $ab->kondisi_lokasi_17_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_17_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_17_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_17_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>18</td>
                                                <td>Apakah sudah terdapat kongkrit di setiap lubang ledak?</td>
                                                <td>{{ $ab->kondisi_lokasi_18_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_18_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_18_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_18_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>19</td>
                                                <td>Apakah sudah terdapat primer di setiap lubang ledak sebelum dilakukan pengisian bahan peledak?</td>
                                                <td>{{ $ab->kondisi_lokasi_19_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_19_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_19_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_19_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>20</td>
                                                <td>Apakah kongkrit sudah dimasukkan ke dalam lubang ledak sebelum dilakukan stemming?</td>
                                                <td>{{ $ab->kondisi_lokasi_20_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_20_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_20_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_20_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>21</td>
                                                <td>Apakah ada pelaksanaan improvement yang dilakukan?</td>
                                                <td>{{ $ab->kondisi_lokasi_21_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_21_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_21_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_21_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>22</td>
                                                <td>Apakah karyawan yang bekerja sudah menggunakan APD yang standar?</td>
                                                <td>{{ $ab->kondisi_lokasi_22_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_22_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_22_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_22_note }}</td>
                                            </tr>

                                            {{-- 4. KELENGKAPAN RAMBU --}}
                                            <tr>
                                                <th colspan="6">4. Kelengkapan Rambu / Tanda Larangan Masuk Area Peledakan Hari Ini</th>
                                            </tr>
                                            <tr>
                                                <td>23</td>
                                                <td>Apakah sign/rambu larangan ada kegiatan Drilling (Dilarang Masuk) sudah dipasang?</td>
                                                <td>{{ $ab->kondisi_lokasi_23_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_23_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_23_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_23_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>24</td>
                                                <td>Apakah ID Tag Holder beserta absensi sudah terpasang di posisi depan lokasi masuk area charging Emulsion/ANFO?</td>
                                                <td>{{ $ab->kondisi_lokasi_24_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_24_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_24_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_24_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>25</td>
                                                <td>Apakah sign/rambu larangan ada kegiatan Blasting (Dilarang Masuk/Dilarang Merokok) sudah dipasang?</td>
                                                <td>{{ $ab->kondisi_lokasi_25_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_25_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_25_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_25_note }}</td>
                                            </tr>

                                            {{-- 5. SHELTER / BUNKER BLASTER --}}
                                            <tr>
                                                <th colspan="6">5. Shelter / Bunker Blaster</th>
                                            </tr>
                                            <tr>
                                                <td>26</td>
                                                <td>Apakah ada shelter pada jarak 300 meter dari peledakan?</td>
                                                <td>{{ $ab->kondisi_lokasi_26_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_26_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_26_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_26_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>27</td>
                                                <td>Apabila tidak ada shelter, apakah posisi blaster sudah berada di posisi aman manusia?</td>
                                                <td>{{ $ab->kondisi_lokasi_27_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_27_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_27_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_27_note }}</td>
                                            </tr>
                                            <tr>
                                                <td>28</td>
                                                <td>Apakah penempatan shelter jauh dari tebing dan aman dari lalu lintas jalan?</td>
                                                <td>{{ $ab->kondisi_lokasi_28_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_28_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_28_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_28_note }}</td>
                                            </tr>

                                            {{-- 6. PARKIR KENDARAAN SUPPORT --}}
                                            <tr>
                                                <th colspan="6">6. Parkir Kendaraan Support</th>
                                            </tr>
                                            <tr>
                                                <td>29</td>
                                                <td>Apakah kendaraan LV sudah diparkir di luar area pengisian bahan peledak?</td>
                                                <td>{{ $ab->kondisi_lokasi_29_check == 'true' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_29_check == 'false' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_29_check == 'n/a' ? '✔️' : '' }}</td>
                                                <td>{{ $ab->kondisi_lokasi_29_note }}</td>
                                            </tr>
                                        </tbody>

                                    </table>
                                </div>
                                <div class="text-start">
                                    <hr class="mb-2 mt-1 border-secondary border-opacity-50">
                                </div>
                            </div>
                            <div class="col-12"><label class="form-label">Catatan:</label>
                                <p class="mb-0">{{ $ab->additional_notes }}</p>
                            </div>
                            <div class="row mb-3">
                                @if($foto1 || $foto2)
                                    <div class="photo-grid">
                                        @if($foto1)
                                            <div class="photo-card">
                                                <a href="{{ $foto1 }}" target="_blank">
                                                    <img src="{{ $foto1 }}" alt="Dokumentasi/Evidence 1">
                                                </a>
                                                <div class="photo-meta">Dokumentasi/Evidence 1</div>
                                            </div>
                                        @endif

                                        @if($foto2)
                                            <div class="photo-card">
                                                <a href="{{ $foto2 }}" target="_blank">
                                                    <img src="{{ $foto2 }}" alt="Dokumentasi/Evidence 2">
                                                </a>
                                                <div class="photo-meta">Dokumentasi/Evidence 2</div>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <div class="empty-photo">
                                        Tidak ada dokumentasi.
                                    </div>
                                @endif
                            </div>
                            <div class="col-sm-4">
                                <div class="border rounded p-3">
                                    <h6>Inspektor</h6>

                                    @if ($ab->verified_pengawas)
                                        <h5>
                                            <img src="{{ $ab->verified_pengawas }}" style="max-width: 70px;">
                                        </h5>
                                    @endif

                                    <h5>{{ $ab->nama_pengawas ?? '.......................' }}</h5>

                                    @if ($ab->catatan_verified_pengawas)
                                        <p>
                                            <img src="{{ asset('dashboard/assets/images/widget/writing.png') }}" alt="">
                                            : {{ $ab->catatan_verified_pengawas }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="border rounded p-3">
                                    <h6>Diperiksa Oleh</h6>

                                    @if ($ab->verified_diketahui)
                                        <h5>
                                            <img src="{{ $ab->verified_diketahui }}" style="max-width: 70px;">
                                        </h5>
                                    @endif

                                    <h5>{{ $ab->nama_diketahui ?? '.......................' }}</h5>

                                    @if ($ab->catatan_verified_diketahui)
                                        <p>
                                            <img src="{{ asset('dashboard/assets/images/widget/writing.png') }}" alt="">
                                            : {{ $ab->catatan_verified_diketahui }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="border rounded p-3">
                                    <h6>Diketahui Oleh</h6>

                                    @if ($ab->verified_disetujui)
                                        <h5>
                                            <img src="{{ $ab->verified_disetujui }}" style="max-width: 70px;">
                                        </h5>
                                    @endif

                                    <h5>{{ $ab->nama_disetujui ?? '.......................' }}</h5>

                                    @if ($ab->catatan_verified_disetujui)
                                        <p>
                                            <img src="{{ asset('dashboard/assets/images/widget/writing.png') }}" alt="">
                                            : {{ $ab->catatan_verified_disetujui }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                           <div class="card-body p-3">

                                @if(canAccess('inspeksi.persiapanpeledakan.verified.all'))
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#verifiedAll{{ $ab->uuid }}">
                                        <span class="badge bg-success" style="font-size:14px">Verifikasi Semua</span>
                                    </a>
                                @endif

                                @if(
                                    Auth::user()->nik == $ab->pengawas &&
                                    $ab->verified_pengawas == null
                                )
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#verifiedPengawas{{ $ab->uuid }}">
                                        <span class="badge bg-success" style="font-size:14px">Verifikasi Pengawas</span>
                                    </a>
                                @endif

                                @if(
                                    Auth::user()->nik == $ab->diketahui &&
                                    $ab->verified_diketahui == null
                                )
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#verifiedDiketahui{{ $ab->uuid }}">
                                        <span class="badge bg-success" style="font-size:14px">Verifikasi Diketahui</span>
                                    </a>
                                @endif

                                @if(
                                    Auth::user()->nik == $ab->disetujui &&
                                    $ab->verified_disetujui == null
                                )
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#verifiedDisetujui{{ $ab->uuid }}">
                                        <span class="badge bg-success" style="font-size:14px">Verifikasi Disetujui</span>
                                    </a>
                                @endif

                                @include('inspeksi.persiapan-peledakan.modal.verifiedAll')
                                @include('inspeksi.persiapan-peledakan.modal.verifiedPengawas')
                                @include('inspeksi.persiapan-peledakan.modal.verifiedDiketahui')
                                @include('inspeksi.persiapan-peledakan.modal.verifiedDisetujui')

                                <ul class="list-inline ms-auto mb-0 d-flex justify-content-end flex-wrap">

                                    <li class="list-inline-item align-bottom me-2">
                                        <a href="#" onclick="window.history.back()" class="avtar avtar-s btn-link-secondary">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><defs><path id="stashArrowReplyDuotone0" fill="currentColor" d="M10.296 6.889L4.833 11.18a.5.5 0 0 0 0 .786l5.463 4.292a.5.5 0 0 0 .801-.482l-.355-1.955c5.016-1.204 7.108 1.494 7.914 3.235c.118.254.614.205.64-.073c.645-7.201-4.082-8.244-8.57-7.567l.371-2.046a.5.5 0 0 0-.8-.482"/></defs><use href="#stashArrowReplyDuotone0" opacity="0.5"/><use href="#stashArrowReplyDuotone0" fill-opacity="0.5" fill-rule="evenodd" clip-rule="evenodd"/><path fill="currentColor" d="m4.833 11.18l-.308-.392zm5.463-4.291l.31.393zm-5.463 5.078l-.308.393zm5.463 4.292l-.309.394zm.801-.482l.492-.09zm-.355-1.955l-.492.09a.5.5 0 0 1 .375-.576zm7.914 3.235l-.453.21zm.64-.073l-.498-.045zm-8.57-7.567l.074.494a.5.5 0 0 1-.567-.583zm.371-2.046l.492.09zm-6.572 3.417l5.462-4.293l.618.787l-5.463 4.292zm0 1.572a1 1 0 0 1 0-1.572l.617.786zm5.462 4.293L4.525 12.36l.617-.786l5.463 4.292zm1.602-.966c.165.906-.878 1.534-1.602.966l.618-.787zm-.355-1.954l.355 1.954l-.984.18l-.355-1.955zm-.609-.397c2.614-.627 4.528-.249 5.908.57c1.367.81 2.148 2.016 2.577 2.941l-.907.42c-.378-.815-1.046-1.829-2.18-2.501c-1.122-.665-2.762-1.034-5.164-.457zm8.485 3.511a.23.23 0 0 0-.114-.116c-.024-.01-.037-.008-.04-.008a.1.1 0 0 0-.058.028a.27.27 0 0 0-.1.188l.996.09c-.044.486-.481.661-.73.688c-.252.027-.676-.049-.861-.45zm-.312.092c.312-3.488-.68-5.332-2.134-6.273c-1.506-.975-3.657-1.087-5.864-.755l-.15-.988c2.282-.344 4.739-.274 6.557.903c1.87 1.211 2.92 3.489 2.587 7.202zm-7.209-9.478l-.372 2.046l-.984-.18l.372-2.045zm-1.602-.966c.724-.568 1.767.06 1.602.966l-.984-.18z"/></svg>
                                        </a>
                                    </li>

                                    {{-- <li class="list-inline-item align-bottom me-2">
                                        <a href="{{ route('inspeksi.persiapanpeledakan.download', $ab->uuid) }}" target="_blank" class="avtar avtar-s btn-link-secondary">
                                            <i class="ph-duotone ph-download-simple f-22"></i>
                                        </a>
                                    </li>
                                    --}}

                                    <li class="list-inline-item align-bottom me-2">
                                        <a href="{{ route('inspeksi.persiapanpeledakan.cetak', $ab->uuid) }}" target="_blank" class="avtar avtar-s btn-link-secondary">
                                            <i class="ph-duotone ph-printer f-22"></i>
                                        </a>
                                    </li> 

                                </ul>
                            </div>

                            {{-- <div class="col-12 text-end d-print-none">
                                <button class="btn btn-outline-secondary btn-print-invoice">Download</button>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('layout.footer')


