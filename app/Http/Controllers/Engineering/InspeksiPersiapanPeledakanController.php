<?php

namespace App\Http\Controllers\Engineering;

use App\Http\Controllers\Controller;
use App\Models\InspeksiPersiapanPeledakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Ramsey\Uuid\Uuid;
use DateTime;
use App\Models\Area;
use App\Models\User;
use Carbon\Carbon;

class InspeksiPersiapanPeledakanController extends Controller
{
    //
    public function index(Request $request)
    {
        session(['requestTimePersiapanPeledakan' => $request->all()]);

        if (empty($request->rangeStart) || empty($request->rangeEnd)) {
            $start = new DateTime();
            $end = new DateTime();
        } else {
            $start = new DateTime($request->rangeStart);
            $end = new DateTime($request->rangeEnd);
        }

        $startTimeFormatted = $start->format('Y-m-d');
        $endTimeFormatted = $end->format('Y-m-d');

        $user = Auth::user();

        $nikBypass = array_merge(
            getConfigArrayById(28),
            getConfigArrayById(31)
        );

        $baseQuery = DB::table('eng_inspeksi_persiapanpeledakan as ab')
            ->leftJoin('users as us', 'ab.pic', '=', 'us.id')
            ->leftJoin('users as us3', 'ab.pengawas', '=', 'us3.nik')
            ->leftJoin('users as us4', 'ab.diketahui', '=', 'us4.nik')
            ->leftJoin('users as us5', 'ab.disetujui', '=', 'us5.nik')
            ->select(
                'ab.id',
                'ab.uuid',
                'ab.pic as pic_id',
                'us.name as pic',
                'us.nik as nik_pic',
                DB::raw('CONVERT(varchar, ab.created_at, 120) as tanggal_pembuatan'),
                'ab.statusenabled',
                'ab.lokasi',
                'us3.name as nama_pengawas',
                'ab.pengawas as nik_pengawas',
                'ab.verified_pengawas',
                'us4.name as nama_diketahui',
                'ab.diketahui as nik_diketahui',
                'ab.verified_diketahui',
                'us5.name as nama_disetujui',
                'ab.disetujui as nik_disetujui',
                'ab.verified_disetujui',
                'ab.date',
                'ab.time'
            )
            ->where('ab.statusenabled', 1)
            ->whereBetween(
                DB::raw('CONVERT(varchar, ab.date, 23)'),
                [$startTimeFormatted, $endTimeFormatted]
            );

        if (!in_array($user->nik, $nikBypass)) {
            $baseQuery->where(function ($query) use ($user) {
                $query->where('ab.pengawas', $user->nik)
                    ->orWhere('ab.diketahui', $user->nik)
                    ->orWhere('ab.disetujui', $user->nik);
            });
        }

        $ab = $baseQuery->get();

        return view('inspeksi.persiapan-peledakan.index', compact('ab'));
    }

    public function insert()
    {
        $diketahui = User::where('departemen_id', 2)
        ->whereIn('role', ['FOREMAN', 'SUPERVISOR', 'SUPERINTENDENT'])->where('statusenabled', true)->get();

        $disetujui = User::where('departemen_id', 2)
        ->whereIn('role', ['FOREMAN', 'SUPERVISOR', 'SUPERINTENDENT'])->where('statusenabled', true)->get();

        $users = [
            'diketahui' => $diketahui,
            'disetujui' => $disetujui,
        ];

        return view('inspeksi.persiapan-peledakan.insert', compact('users'));
    }

    public function post(Request $request)
    {
        try {

            $data = $request->all();
            $dokumentasi = [];
            for ($i = 1; $i <= 3; $i++) {
                $field = "dokumentasi_{$i}";
                $dokumentasi[$field] = null;

                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $fileName = time() . '_' . $i . '_' . $file->getClientOriginalName();
                    $path = "inspeksi/persiapanpeledakan/{$field}";

                    Storage::disk('production_public')->putFileAs($path, $file, $fileName);
                    $dokumentasi[$field] = rtrim(config('app.url'), '/') . "/storage/{$path}/{$fileName}";
                }
            }

            
        $dataToInsert = [
            'uuid' => (string) Uuid::uuid4(),
            'pic' => Auth::user()->id,
            'statusenabled' => true,
            'lokasi' => $data['lokasi'],
            'date' => $data['date'],
            'time' => $data['time'],

            // =====================================================
            // 1. PEMASANGAN TANDA PEMBERITAHUAN PELEDAKAN
            // =====================================================

            // 1. Papan informasi peledakan dan bendera merah
            'kondisi_lokasi_1_check' => $data['kondisi_lokasi_1_check'] ?? null,
            'kondisi_lokasi_1_note' => $data['kondisi_lokasi_1_note'] ?? null,

            // 2. Tanggal, bulan, tahun dan waktu peledakan
            'kondisi_lokasi_2_check' => $data['kondisi_lokasi_2_check'] ?? null,
            'kondisi_lokasi_2_note' => $data['kondisi_lokasi_2_note'] ?? null,

            // 3. Bendera merah jarak 200 meter batas aman unit
            'kondisi_lokasi_3_check' => $data['kondisi_lokasi_3_check'] ?? null,
            'kondisi_lokasi_3_note' => $data['kondisi_lokasi_3_note'] ?? null,

            // 4. Bendera hijau jarak 500 meter batas aman manusia
            'kondisi_lokasi_4_check' => $data['kondisi_lokasi_4_check'] ?? null,
            'kondisi_lokasi_4_note' => $data['kondisi_lokasi_4_note'] ?? null,


            // =====================================================
            // 2. LOKASI RENCANA PELEDAKAN
            // =====================================================

            // 5. Jalan masuk ke lokasi peledakan
            'kondisi_lokasi_5_check' => $data['kondisi_lokasi_5_check'] ?? null,
            'kondisi_lokasi_5_note' => $data['kondisi_lokasi_5_note'] ?? null,

            // 6. Tanggul standar di lokasi
            'kondisi_lokasi_6_check' => $data['kondisi_lokasi_6_check'] ?? null,
            'kondisi_lokasi_6_note' => $data['kondisi_lokasi_6_note'] ?? null,

            // 7. Kondisi keseluruhan lubang bor
            'kondisi_lokasi_7_check' => $data['kondisi_lokasi_7_check'] ?? null,
            'kondisi_lokasi_7_note' => $data['kondisi_lokasi_7_note'] ?? null,

            // 8. Jarak antar lubang bor (Spasi) 8/10 meter
            'kondisi_lokasi_8_check' => $data['kondisi_lokasi_8_check'] ?? null,
            'kondisi_lokasi_8_note' => $data['kondisi_lokasi_8_note'] ?? null,

            // 9. Jarak antar lubang bor (Burden) 7/9 meter
            'kondisi_lokasi_9_check' => $data['kondisi_lokasi_9_check'] ?? null,
            'kondisi_lokasi_9_note' => $data['kondisi_lokasi_9_note'] ?? null,

            // 10. Kedalaman lubang bor standar 4-7 meter
            'kondisi_lokasi_10_check' => $data['kondisi_lokasi_10_check'] ?? null,
            'kondisi_lokasi_10_note' => $data['kondisi_lokasi_10_note'] ?? null,

            // 11. Zona kritis Geotek (Crack, Sliding) radius < 500 meter
            'kondisi_lokasi_11_check' => $data['kondisi_lokasi_11_check'] ?? null,
            'kondisi_lokasi_11_note' => $data['kondisi_lokasi_11_note'] ?? null,

            // 12. Informasi zona kritis Geotek
            'kondisi_lokasi_12_check' => $data['kondisi_lokasi_12_check'] ?? null,
            'kondisi_lokasi_12_note' => $data['kondisi_lokasi_12_note'] ?? null,

            // 13. Jarak lubang bor terdekat dengan slope
            'kondisi_lokasi_13_check' => $data['kondisi_lokasi_13_check'] ?? null,
            'kondisi_lokasi_13_note' => $data['kondisi_lokasi_13_note'] ?? null,

            // 14. Jarak lubang bor dekat lapisan batubara
            'kondisi_lokasi_14_check' => $data['kondisi_lokasi_14_check'] ?? null,
            'kondisi_lokasi_14_note' => $data['kondisi_lokasi_14_note'] ?? null,

            // 15. Area batubara yang sudah dibersihkan
            'kondisi_lokasi_15_check' => $data['kondisi_lokasi_15_check'] ?? null,
            'kondisi_lokasi_15_note' => $data['kondisi_lokasi_15_note'] ?? null,

            // 16. Izin/perintah PT. Kideco untuk eksekusi peledakan
            'kondisi_lokasi_16_check' => $data['kondisi_lokasi_16_check'] ?? null,
            'kondisi_lokasi_16_note' => $data['kondisi_lokasi_16_note'] ?? null,


            // =====================================================
            // 3. PENEMPATAN BAHAN PELEDAK DAN ACCESORIS
            // =====================================================

            // 17. Penempatan accesoris di tempat aman
            'kondisi_lokasi_17_check' => $data['kondisi_lokasi_17_check'] ?? null,
            'kondisi_lokasi_17_note' => $data['kondisi_lokasi_17_note'] ?? null,

            // 18. Kongkrit di setiap lubang ledak
            'kondisi_lokasi_18_check' => $data['kondisi_lokasi_18_check'] ?? null,
            'kondisi_lokasi_18_note' => $data['kondisi_lokasi_18_note'] ?? null,

            // 19. Primer di setiap lubang ledak sebelum pengisian
            'kondisi_lokasi_19_check' => $data['kondisi_lokasi_19_check'] ?? null,
            'kondisi_lokasi_19_note' => $data['kondisi_lokasi_19_note'] ?? null,

            // 20. Kongkrit dimasukkan sebelum stemming
            'kondisi_lokasi_20_check' => $data['kondisi_lokasi_20_check'] ?? null,
            'kondisi_lokasi_20_note' => $data['kondisi_lokasi_20_note'] ?? null,

            // 21. Pelaksanaan improvement
            'kondisi_lokasi_21_check' => $data['kondisi_lokasi_21_check'] ?? null,
            'kondisi_lokasi_21_note' => $data['kondisi_lokasi_21_note'] ?? null,

            // 22. Penggunaan APD standar oleh karyawan
            'kondisi_lokasi_22_check' => $data['kondisi_lokasi_22_check'] ?? null,
            'kondisi_lokasi_22_note' => $data['kondisi_lokasi_22_note'] ?? null,


            // =====================================================
            // 4. KELENGKAPAN RAMBU / TANDA LARANGAN MASUK
            // =====================================================

            // 23. Rambu larangan masuk kegiatan Drilling
            'kondisi_lokasi_23_check' => $data['kondisi_lokasi_23_check'] ?? null,
            'kondisi_lokasi_23_note' => $data['kondisi_lokasi_23_note'] ?? null,

            // 24. ID Tag Holder dan absensi area charging
            'kondisi_lokasi_24_check' => $data['kondisi_lokasi_24_check'] ?? null,
            'kondisi_lokasi_24_note' => $data['kondisi_lokasi_24_note'] ?? null,

            // 25. Rambu larangan masuk kegiatan Blasting
            'kondisi_lokasi_25_check' => $data['kondisi_lokasi_25_check'] ?? null,
            'kondisi_lokasi_25_note' => $data['kondisi_lokasi_25_note'] ?? null,


            // =====================================================
            // 5. SHELTER / BUNKER BLASTER
            // =====================================================

            // 26. Shelter pada jarak 300 meter dari peledakan
            'kondisi_lokasi_26_check' => $data['kondisi_lokasi_26_check'] ?? null,
            'kondisi_lokasi_26_note' => $data['kondisi_lokasi_26_note'] ?? null,

            // 27. Posisi aman blaster apabila tidak ada shelter
            'kondisi_lokasi_27_check' => $data['kondisi_lokasi_27_check'] ?? null,
            'kondisi_lokasi_27_note' => $data['kondisi_lokasi_27_note'] ?? null,

            // 28. Penempatan shelter jauh dari tebing dan lalu lintas
            'kondisi_lokasi_28_check' => $data['kondisi_lokasi_28_check'] ?? null,
            'kondisi_lokasi_28_note' => $data['kondisi_lokasi_28_note'] ?? null,


            // =====================================================
            // 6. PARKIR KENDARAAN SUPPORT
            // =====================================================

            // 29. Kendaraan LV parkir di luar area pengisian bahan peledak
            'kondisi_lokasi_29_check' => $data['kondisi_lokasi_29_check'] ?? null,
            'kondisi_lokasi_29_note' => $data['kondisi_lokasi_29_note'] ?? null,


            // =====================================================
            // INFORMASI TAMBAHAN DAN VERIFIKASI
            // =====================================================

            'additional_notes' => $data['additional_notes'] ?? null,

            'pengawas' => Auth::user()->nik,
            'verified_pengawas' => Auth::user()->nik,
            'date_verified_pengawas' => Carbon::now(),
            'catatan_verified_pengawas' => $data['catatan_verified_pengawas'] ?? null,

            // Dokumentasi
            'dokumentasi_1' => $dokumentasi['dokumentasi_1'],
            'dokumentasi_2' => $dokumentasi['dokumentasi_2'],

            // Persetujuan
            'diketahui' => $data['diketahui'] ?? null,
            'disetujui' => $data['disetujui'] ?? null,
        ];



            InspeksiPersiapanPeledakan::create($dataToInsert);

            return redirect()->route('inspeksi.persiapanpeledakan')->with('success', 'Inspeksi berhasil disimpan');

        } catch (\Throwable $th) {
            return redirect()->back()->with('info', 'Inspeksi gagal disimpan' . $th->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            InspeksiPersiapanPeledakan::where('id', $id)->update([
                'statusenabled' => false,
                'deleted_by' => Auth::user()->id,
            ]);

            return redirect()->route('inspeksi.persiapanpeledakan')->with('success', 'Inspeksi berhasil dihapus');

        } catch (\Throwable $th) {
            return redirect()->route('inspeksi.persiapanpeledakan')->with('info', nl2br('Inspeksi gagal dihapus..\n' . $th->getMessage()));
        }
    }

    public function preview($uuid)
    {
        $ab = DB::table('eng_inspeksi_persiapanpeledakan as ab')
        ->leftJoin('users as us', 'ab.pic', '=', 'us.id')
        ->leftJoin('users as us3', 'ab.pengawas', '=', 'us3.nik')
        ->leftJoin('users as us4', 'ab.diketahui', '=', 'us4.nik')
        ->leftJoin('users as us5', 'ab.disetujui', '=', 'us5.nik')
        ->select(
            'ab.*',
            'us.name as nama_pic',
            'us3.name as nama_pengawas',
            'us4.name as nama_diketahui',
            'us5.name as nama_disetujui'
            )
        ->where('ab.statusenabled', true)
        ->where('ab.uuid', $uuid)->first();

        if($ab == null){
            return redirect()->back()->with('info', 'Maaf, data tidak ditemukan');
        }else {
            $item = $ab;

            $qrTempFolder = storage_path('app/public/qr-temp');
            if (!File::exists($qrTempFolder)) {
                File::makeDirectory($qrTempFolder, 0755, true);
            }

            if ($item->verified_pengawas != null) {
                $fileName = 'verified_pengawas' . $item->uuid . '.png';
                $filePath = $qrTempFolder . DIRECTORY_SEPARATOR . $fileName;

                QrCode::size(150)
                    ->format('png')
                    ->generate(route('verified.index', ['encodedNik' => base64_encode($item->verified_pengawas)]), $filePath);

                $item->verified_pengawas = asset('storage/qr-temp/' . $fileName);
            } else {
                $item->verified_pengawas = null;
            }

            if ($item->verified_diketahui != null) {
                $fileName = 'verified_diketahui' . $item->uuid . '.png';
                $filePath = $qrTempFolder . DIRECTORY_SEPARATOR . $fileName;

                QrCode::size(150)
                    ->format('png')
                    ->generate(route('verified.index', ['encodedNik' => base64_encode($item->verified_diketahui)]), $filePath);

                $item->verified_diketahui = asset('storage/qr-temp/' . $fileName);
            } else {
                $item->verified_diketahui = null;
            }

            if ($item->verified_disetujui != null) {
                $fileName = 'verified_disetujui' . $item->uuid . '.png';
                $filePath = $qrTempFolder . DIRECTORY_SEPARATOR . $fileName;

                QrCode::size(150)
                    ->format('png')
                    ->generate(route('verified.index', ['encodedNik' => base64_encode($item->verified_disetujui)]), $filePath);

                $item->verified_disetujui = asset('storage/qr-temp/' . $fileName);
            } else {
                $item->verified_disetujui = null;
            }

        }

        return view('inspeksi.persiapan-peledakan.preview', compact('ab'));
    }

    public function verifiedAll(Request $request, $uuid)
    {
        $inspeksi =  InspeksiPersiapanPeledakan::where('uuid', $uuid)->first();

        try {
            InspeksiPersiapanPeledakan::where('id', $inspeksi->id)->update([
                'verified_pengawas' => $inspeksi->pengawas,
                'verified_diketahui' => $inspeksi->diketahui,
                'verified_disetujui' => $inspeksi->disetujui,
                'updated_by' => Auth::user()->id,
                'catatan_verified_diketahui' => $request->catatan_verified_all,
                'catatan_verified_disetujui' => $request->catatan_verified_all,
                'date_verified_pengawas' => Carbon::now(),
                'date_verified_diketahui' => Carbon::now(),
                'date_verified_disetujui' => Carbon::now(),
            ]);

            return redirect()->back()->with('success', 'Inspeksi berhasil diverifikasi');

        } catch (\Throwable $th) {
            return redirect()->back()->with('info', nl2br('Inspeksi gagal diverifikasi..\n' . $th->getMessage()));
        }
    }

    public function verifiedPengawas(Request $request, $uuid)
    {
        $inspeksi =  InspeksiPersiapanPeledakan::where('uuid', $uuid)->first();

        try {
            InspeksiPersiapanPeledakan::where('id', $inspeksi->id)->update([
                'verified_pengawas' => (string)Auth::user()->nik,
                'updated_by' => Auth::user()->id,
                'catatan_verified_pengawas' => $request->catatan_verified_pengawas,
                'date_verified_pengawas' => Carbon::now(),
            ]);

            return redirect()->back()->with('success', 'Inspeksi berhasil diverifikasi');

        } catch (\Throwable $th) {
            return redirect()->back()->with('info', nl2br('Inspeksi gagal diverifikasi..\n' . $th->getMessage()));
        }
    }

    public function verifiedDiketahui(Request $request, $uuid)
    {
        $inspeksi =  InspeksiPersiapanPeledakan::where('uuid', $uuid)->first();

        try {
            InspeksiPersiapanPeledakan::where('id', $inspeksi->id)->update([
                'verified_diketahui' => (string)Auth::user()->nik,
                'updated_by' => Auth::user()->id,
                'catatan_verified_diketahui' => $request->catatan_verified_diketahui,
                'date_verified_diketahui' => Carbon::now(),
            ]);

            return redirect()->back()->with('success', 'Inspeksi berhasil diverifikasi');

        } catch (\Throwable $th) {
            return redirect()->route('inspeksi.persiapanpeledakan')->with('info', nl2br('Inspeksi gagal diverifikasi..\n' . $th->getMessage()));
        }
    }

    public function verifiedDisetujui(Request $request, $uuid)
    {
        $inspeksi =  InspeksiPersiapanPeledakan::where('uuid', $uuid)->first();

        try {
            InspeksiPersiapanPeledakan::where('id', $inspeksi->id)->update([
                'verified_disetujui' => (string)Auth::user()->nik,
                'updated_by' => Auth::user()->id,
                'catatan_verified_disetujui' => $request->catatan_verified_disetujui,
                'date_verified_disetujui' => Carbon::now(),
            ]);

            return redirect()->back()->with('success', 'Inspeksi berhasil diverifikasi');

        } catch (\Throwable $th) {
            return redirect()->route('inspeksi.persiapanpeledakan')->with('info', nl2br('Inspeksi gagal diverifikasi..\n' . $th->getMessage()));
        }
    }

    public function cetak($uuid)
    {
        $ab = DB::table('eng_inspeksi_persiapanpeledakan as ab')
        ->leftJoin('users as us', 'ab.pic', '=', 'us.id')
        ->leftJoin('users as us3', 'ab.pengawas', '=', 'us3.nik')
        ->leftJoin('users as us4', 'ab.diketahui', '=', 'us4.nik')
        ->leftJoin('users as us5', 'ab.disetujui', '=', 'us5.nik')
        ->select(
            'ab.*',
            'us.name as nama_pic',
            'us3.name as nama_pengawas',
            'us4.name as nama_diketahui',
            'us5.name as nama_disetujui'
            )
        ->where('ab.statusenabled', true)
        ->where('ab.uuid', $uuid)->first();

        if($ab == null){
            return redirect()->back()->with('info', 'Maaf, data tidak ditemukan');
        }else {
            $item = $ab;

            $qrTempFolder = storage_path('app/public/qr-temp');
            if (!File::exists($qrTempFolder)) {
                File::makeDirectory($qrTempFolder, 0755, true);
            }

            if ($item->verified_pengawas != null) {
                $fileName = 'verified_pengawas' . $item->uuid . '.png';
                $filePath = $qrTempFolder . DIRECTORY_SEPARATOR . $fileName;

                QrCode::size(150)
                    ->format('png')
                    ->generate(route('verified.index', ['encodedNik' => base64_encode($item->verified_pengawas)]), $filePath);

                $item->verified_pengawas = asset('storage/qr-temp/' . $fileName);
            } else {
                $item->verified_pengawas = null;
            }


            if ($item->verified_diketahui != null) {
                $fileName = 'verified_diketahui' . $item->uuid . '.png';
                $filePath = $qrTempFolder . DIRECTORY_SEPARATOR . $fileName;

                QrCode::size(150)
                    ->format('png')
                    ->generate(route('verified.index', ['encodedNik' => base64_encode($item->verified_diketahui)]), $filePath);

                $item->verified_diketahui = asset('storage/qr-temp/' . $fileName);
            } else {
                $item->verified_diketahui = null;
            }

            if ($item->verified_disetujui != null) {
                $fileName = 'verified_disetujui' . $item->uuid . '.png';
                $filePath = $qrTempFolder . DIRECTORY_SEPARATOR . $fileName;

                QrCode::size(150)
                    ->format('png')
                    ->generate(route('verified.index', ['encodedNik' => base64_encode($item->verified_disetujui)]), $filePath);

                $item->verified_disetujui = asset('storage/qr-temp/' . $fileName);
            } else {
                $item->verified_disetujui = null;
            }
        }

        return view('inspeksi.persiapan-peledakan.cetak', compact('ab'));
    }
}

