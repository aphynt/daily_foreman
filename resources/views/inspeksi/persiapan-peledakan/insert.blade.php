@include('layout.head', ['title' => 'Inspeksi Persiapan Peledakan'])
@include('layout.sidebar')
@include('layout.header')

<section class="pc-container">
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-sm-12 col-md-6 col-xxl-4">
                        <h3>Inspeksi Persiapan Peledakan</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="container mt-3">
                            <form action="{{ route('inspeksi.persiapanpeledakan.post') }}" method="POST" id="submitFormInspeksiPersiapanPeledakan" enctype="multipart/form-data">
                                @csrf
                                <div class="row mb-3">
                                    <div class="col-md-12 col-12 px-2 py-2">
                                        <label for="lokasi">Pit/Lokasi</label>
                                        <input type="text" name="lokasi" id="lokasi" class="form-control form-control-sm pb-2 mt-2" placeholder="Lokasi Pemeriksaan" required />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6 col-12 px-2 py-2">
                                        <label for="date">Hari / Tanggal</label>
                                        <input type="date" class="form-control form-control-sm pb-2" id="date" name="date" required>
                                    </div>
                                    <div class="col-md-6 col-12 px-2 py-2">
                                        <label for="time">Jam</label>
                                        <input type="time" class="form-control form-control-sm pb-2" id="time" name="time" required>
                                    </div>
                                </div>
                                <hr>
                                <h5>Element Penilaian Terhadap Area Peledakan</h5>
                                <hr>

                                {{-- 1. PEMASANGAN TANDA PEMBERITAHUAN --}}
                                <h6 class="fw-bold p-2" style="background-color: #eef2f7;">
                                    1. Pemasangan Tanda Pemberitahuan Ada Peledakan Hari Ini
                                </h6>

                                <div class="mb-3">
                                    <label>1. Apakah papan informasi peledakan sudah terpasang bendera merah?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_1_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_1_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_1_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_1_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>2. Apakah tanggal, bulan, tahun dan waktu peledakan di papan pengumuman sudah terpasang dengan benar?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_2_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_2_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_2_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_2_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>3. Apakah sudah dipasang bendera merah pada jarak 200 meter sebagai batas aman unit?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_3_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_3_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_3_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_3_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>4. Apakah sudah dipasang bendera hijau pada jarak 500 meter sebagai batas aman manusia?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_4_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_4_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_4_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_4_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>


                                {{-- 2. LOKASI RENCANA PELEDAKAN --}}
                                <h6 class="fw-bold p-2" style="background-color: #eef2f7;">
                                    2. Lokasi Rencana Peledakan
                                </h6>

                                <div class="mb-3">
                                    <label>5. Apakah ada jalan masuk ke lokasi peledakan?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_5_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_5_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_5_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_5_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>6. Apakah lokasi sudah terdapat tanggul yang standar?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_6_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_6_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_6_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_6_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>7. Bagaimana kondisi keseluruhan lubang bor (kering, basah, dll.)?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_7_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_7_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_7_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_7_note" class="form-control form-control-sm mt-2" placeholder="Keterangan kondisi lubang">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>8. Apakah jarak antar lubang bor (Spasi) adalah 8/10 m?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_8_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_8_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_8_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_8_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>9. Apakah jarak antar lubang bor (Burden) adalah 7/9 m?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_9_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_9_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_9_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_9_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>10. Apakah kedalaman lubang bor sudah standar (4–7 m)?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_10_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_10_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_10_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_10_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>11. Apakah ada area zona kritis dari Geotek (Crack, Sliding, dll.) dalam radius < 500 m?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_11_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_11_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_11_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_11_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>12. Jika dekat dengan area zona kritis (Crack, Sliding, dll.) dalam radius < 500 m, apakah sudah diinformasikan mengenai hal tersebut?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_12_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_12_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_12_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_12_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>13. Jika dekat dengan slope, apakah jarak lubang/baris lubang terdekat dengan slope sudah sesuai standar?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_13_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_13_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_13_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_13_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>14. Jika dekat dengan lapisan batubara, apakah jarak lubang bor dekat batubara sudah sesuai standar, baik dari sisi benar maupun sisi salahnya?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_14_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_14_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_14_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_14_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>15. Apakah di dekat lokasi blasting terdapat area batubara yang sudah dibersihkan?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_15_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_15_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_15_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_15_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>16. Jika terdapat area batubara yang sudah dibersihkan di dekat lokasi blasting, apakah sudah mendapatkan izin/perintah dari PT. Kideco untuk dilakukan eksekusi peledakan?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_16_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_16_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_16_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_16_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>


                                {{-- 3. PENEMPATAN BAHAN PELEDAK DAN ACCESORIS --}}
                                <h6 class="fw-bold p-2" style="background-color: #eef2f7;">
                                    3. Penempatan Bahan Peledak dan Accesoris
                                </h6>

                                <div class="mb-3">
                                    <label>17. Apakah accesoris terkumpul di tempat yang aman dari kegiatan pengisian bahan peledak dan lalu lintas kendaraan?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_17_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_17_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_17_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_17_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>18. Apakah sudah terdapat kongkrit di setiap lubang ledak?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_18_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_18_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_18_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_18_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>19. Apakah sudah terdapat primer di setiap lubang ledak sebelum dilakukan pengisian bahan peledak?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_19_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_19_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_19_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_19_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>20. Apakah kongkrit sudah dimasukkan ke dalam lubang ledak sebelum dilakukan stemming?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_20_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_20_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_20_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_20_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>21. Apakah ada pelaksanaan improvement yang dilakukan?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_21_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_21_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_21_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_21_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>22. Apakah karyawan yang bekerja sudah menggunakan APD yang standar?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_22_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_22_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_22_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_22_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>


                                {{-- 4. KELENGKAPAN RAMBU --}}
                                <h6 class="fw-bold p-2" style="background-color: #eef2f7;">
                                    4. Kelengkapan Rambu / Tanda Larangan Masuk Area Peledakan Hari Ini
                                </h6>

                                <div class="mb-3">
                                    <label>23. Apakah sign/rambu larangan ada kegiatan Drilling (Dilarang Masuk) sudah dipasang?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_23_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_23_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_23_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_23_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>24. Apakah ID Tag Holder beserta absensi sudah terpasang di posisi depan lokasi masuk area charging Emulsion/ANFO?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_24_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_24_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_24_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_24_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>25. Apakah sign/rambu larangan ada kegiatan Blasting (Dilarang Masuk/Dilarang Merokok) sudah dipasang?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_25_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_25_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_25_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_25_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>


                                {{-- 5. SHELTER / BUNKER BLASTER --}}
                                <h6 class="fw-bold p-2" style="background-color: #eef2f7;">
                                    5. Shelter / Bunker Blaster
                                </h6>

                                <div class="mb-3">
                                    <label>26. Apakah ada shelter pada jarak 300 meter dari peledakan?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_26_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_26_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_26_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_26_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>27. Apabila tidak ada shelter, apakah posisi blaster sudah berada di posisi aman manusia?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_27_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_27_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_27_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_27_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>

                                <div class="mb-3">
                                    <label>28. Apakah penempatan shelter jauh dari tebing dan aman dari lalu lintas jalan?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_28_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_28_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_28_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_28_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>


                                {{-- 6. PARKIR KENDARAAN SUPPORT --}}
                                <h6 class="fw-bold p-2" style="background-color: #eef2f7;">
                                    6. Parkir Kendaraan Support
                                </h6>

                                <div class="mb-3">
                                    <label>29. Apakah kendaraan LV sudah diparkir di luar area pengisian bahan peledak?</label>
                                    <div class="d-flex justify-content-start">
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_29_check" value="true" required> Ya</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_29_check" value="false"> Tidak</label>
                                        <label class="me-3 px-2 py-2"><input type="radio" name="kondisi_lokasi_29_check" value="n/a"> N/A</label>
                                    </div>
                                    <input type="text" name="kondisi_lokasi_29_note" class="form-control form-control-sm mt-2" placeholder="Keterangan">
                                </div>
                                <hr>


                                {{-- CATATAN TAMBAHAN --}}
                                <div class="form-group mt-3">
                                    <label for="notes">Catatan:</label>
                                    <textarea id="notes"
                                            name="additional_notes"
                                            class="form-control form-control-sm pb-2"
                                            rows="3"
                                            placeholder="Tambahkan catatan..."></textarea>
                                </div>

                                <hr>

                                {{-- DIKETAHUI DAN DISETUJUI --}}
                                <div class="row mb-3">
                                    <div class="col-md-6 col-12 px-2 py-2">
                                        <label for="diketahui">Diketahui</label>
                                        <select class="form-control form-control-sm pb-2" id="diketahui" name="diketahui" data-trigger>
                                            <option selected disabled></option>
                                            @foreach ($users['diketahui'] as $si)
                                                <option value="{{ $si->nik }}">{{ $si->name }} ({{ $si->position }})</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6 col-12 px-2 py-2">
                                        <label for="disetujui">Disetujui</label>
                                        <select class="form-control form-control-sm pb-2" id="disetujui" name="disetujui" data-trigger>
                                            <option selected disabled></option>
                                            @foreach ($users['disetujui'] as $si)
                                                <option value="{{ $si->nik }}">{{ $si->name }} ({{ $si->position }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- DOKUMENTASI --}}
                                <div class="row mb-3">
                                    <div class="upload-grid">
                                        <div class="upload-card">
                                            <label>Dokumentasi/Evidence 1</label>
                                            <input type="file" class="form-control form-control-sm" name="dokumentasi_1" accept="image/*">
                                            <div class="upload-note">Format disarankan: JPG, PNG, WEBP.</div>
                                        </div>

                                        <div class="upload-card">
                                            <label>Dokumentasi/Evidence 2 (jika ada)</label>
                                            <input type="file" class="form-control form-control-sm" name="dokumentasi_2" accept="image/*">
                                            <div class="upload-note">Opsional, isi jika ada dokumentasi tambahan.</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center mt-3">
                                    <button type="submit"
                                            class="btn btn-primary btn-lg px-5 py-2"
                                            id="submitButtonInspeksiPersiapanPeledakan">
                                        Submit
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('layout.footer')

<script>

    const formKLKHAreaBlasting = document.getElementById('submitFormInspeksiPersiapanPeledakan');
    const submitButtonInspeksiPersiapanPeledakan = document.getElementById('submitButtonInspeksiPersiapanPeledakan');

    formKLKHAreaBlasting.addEventListener('submit', function() {
    
        submitButtonInspeksiPersiapanPeledakan.disabled = true;
        submitButtonInspeksiPersiapanPeledakan.innerText = 'Processing...';
        setTimeout(function() {
            submitButtonInspeksiPersiapanPeledakan.disabled = false;
            submitButtonInspeksiPersiapanPeledakan.innerText = 'Submit';
        }, 7000);
    });
</script>

<script>
    window.onload = function() {
        var currentDate = new Date();

        // Format tanggal Indonesia (DD-MM-YYYY)
        var dd = ("0" + currentDate.getDate()).slice(-2); 
        var mm = ("0" + (currentDate.getMonth() + 1)).slice(-2); 
        var yyyy = currentDate.getFullYear();
        var formattedDate = yyyy + "-" + mm + "-" + dd;

        var hours = ("0" + currentDate.getHours()).slice(-2); 
        var minutes = ("0" + currentDate.getMinutes()).slice(-2); 
        var formattedTime = hours + ":" + minutes;

        document.getElementById("date").value = formattedDate;
        document.getElementById("time").value = formattedTime;
    }
    document.querySelector("form").addEventListener("submit", function(e) {
        const radioGroups = Array.from(new Set([...document.querySelectorAll("input[type='radio']")].map(r => r
            .name)));
        const incompleteGroups = radioGroups.filter(groupName => {
            return !document.querySelector(`input[name="${groupName}"]:checked`);
        });

        if (incompleteGroups.length > 0) {
            e.preventDefault();
            alert("Silakan isi semua pilihan True/False/N/A sebelum mengirimkan form!");
        }
    });

    document.getElementById('submitFormInspeksiPersiapanPeledakan').addEventListener('submit', function(e) {
        const diketahui = document.getElementById('diketahui');
        const disetujui = document.getElementById('disetujui');

        if (!diketahui.value) {
            e.preventDefault();

            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                text: 'Silakan pilih PIC Diketahui terlebih dahulu.',
                confirmButtonText: 'Mengerti',
                buttonsStyling: false,
                customClass: {
                    popup: 'sims-swal-popup',
                    title: 'sims-swal-title',
                    htmlContainer: 'sims-swal-html',
                    confirmButton: 'sims-swal-confirm',
                    icon: 'sims-swal-icon'
                }
            });

            return;
        }

        if (!disetujui.value) {
            e.preventDefault();

            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                text: 'Silakan pilih PIC Disetujui terlebih dahulu.',
                confirmButtonText: 'Mengerti',
                buttonsStyling: false,
                customClass: {
                    popup: 'sims-swal-popup',
                    title: 'sims-swal-title',
                    htmlContainer: 'sims-swal-html',
                    confirmButton: 'sims-swal-confirm',
                    icon: 'sims-swal-icon'
                }
            });

            return;
        }
    });
</script>
