<?php

namespace App\Http\Controllers;

use App\Exports\HazardReportExport;
use App\Models\Departemen;
use App\Models\HazardReport;
use Illuminate\Http\Request;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;
use DateTime;
use App\Models\RefConf;
use Illuminate\Support\Facades\Log as FacadesLog;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class HazardReportController extends Controller
{
    //
    public function index(Request $request)
    {

        session(['requestTimeHazardReport' => $request->all()]);

        if (empty($request->rangeStart) || empty($request->rangeEnd)){
            $time = new DateTime();
            $startDate = $time->format('Y-m-d');
            $endDate = $time->format('Y-m-d');

            $start = new DateTime("$startDate");
            $end = new DateTime("$endDate");

        }else{
            $start = new DateTime("$request->rangeStart");
            $end = new DateTime("$request->rangeEnd");
        }


        $startTimeFormatted = $start->format('Y-m-d');
        $endTimeFormatted = $end->format('Y-m-d');

        $departemen = Departemen::where('statusenabled', true)->get();

        $hazard = DB::table('se_hazard_report as hz')
        ->leftJoin('users as us1', 'hz.pic', 'us1.id')
        ->leftJoin('users as us2', 'hz.pelapor', 'us2.nik')
        ->leftJoin('users as us3', 'hz.scc', 'us3.nik')
        ->leftJoin('users as us4', 'hz.penerima', 'us4.nik')
        ->leftJoin('ref_shift as sh', 'hz.shift', 'sh.id')
        ->leftJoin('ref_departemen as dep', 'hz.departemen', 'dep.id')
        ->leftJoin('ref_departemen as dep2', 'us2.departemen_id', 'dep2.id')
        ->select(
            'hz.id',
            'hz.uuid',
            'us1.name as pic_name',
            'hz.statusenabled',
            'hz.kepada',
            'sh.keterangan as shift',
            'dep.id as id_departemen',
            'dep.keterangan as nama_departemen',
            'dep2.keterangan as departemen_pelapor',
            'us2.departemen_id as departemen_id_pelapor',
            'hz.tanggal_pelaporan',
            'hz.perusahaan',
            'hz.lokasi',
            'hz.bahaya',
            'hz.risiko',
            'hz.tindakan_perbaikan',
            'hz.tingkat_risiko',
            'hz.kategori_bahaya',
            'hz.detail_temuan',
            'hz.type_bahaya',
            'hz.pengendalian_awal',
            'hz.status',
            'hz.no_inspeksi',
            'hz.pelapor as nik_pelapor',
            'us2.name as nama_pelapor',
            'hz.scc as nik_scc',
            'us3.name as nama_scc',
            'hz.penerima as nik_penerima',
            'us4.name as nama_penerima',
            'hz.dokumentasi_1',
            'hz.dokumentasi_2',
            'hz.dokumentasi_perbaikan_1',
            'hz.dokumentasi_perbaikan_2',
            'hz.created_at',
            'hz.verified_scc',
            'hz.verified_penerima',
        )
        ->whereBetween(DB::raw('CONVERT(varchar, hz.tanggal_pelaporan, 23)'), [$startTimeFormatted, $endTimeFormatted])
        ->where('hz.statusenabled', true);

        $user = Auth::user();

        $configSR = DB::table('ref_config')
            ->where('id', 37)
            ->where('statusenabled', true)
            ->value('value');

        $listNikSR = json_decode($configSR ?? '[]', true);

        if (!is_array($listNikSR)) {
            $listNikSR = [];
        }

        $isSR = in_array((string) $user->nik, array_map('strval', $listNikSR), true);

        if (!in_array($user->id, [1, 3]) && $user->role !== 'MANAGEMENT') {
            $hazard->where(function ($query) use ($user, $isSR) {
                $query->where('hz.pelapor', $user->nik);
                if (!is_null($user->departemen_id)) {
                    $query->orWhere('hz.departemen', $user->departemen_id);
                    if ($isSR) {
                        $query->orWhere('us2.departemen_id', $user->departemen_id);
                    }
                }
            });
        }

        if ($request->filled('status')) {

            if (Auth::user()->id == 3) {

                if ($request->status == 'need_review') {
                    $hazard->where('hz.status', 0)
                        ->whereNull('hz.verified_scc');
                }

                elseif ($request->status == 'open') {
                    $hazard->where('hz.status', 1)
                        ->where('hz.verified_scc', 'accept');
                }

                elseif ($request->status == 'need_review_safety') {
                    $hazard->where('hz.status', 2)
                        ->whereNull('hz.verified_scc');
                }

                elseif ($request->status == 'closed') {
                    $hazard->where('hz.status', 2)
                        ->where('hz.verified_scc', 'accept');
                }

                elseif ($request->status == 'reject') {
                    $hazard->where('hz.verified_scc', 'reject');
                }

            } else {
                $hazard->where('hz.status', $request->status);

            }
        }

        if ($request->filled('departemen')) {
            $hazard->where('dep.id', $request->departemen);
        }

        if ($request->filled('keyword')) {

            $keyword = trim($request->keyword);

            $hazard->where(function ($query) use ($keyword) {
                $query->where('hz.no_inspeksi', 'like', "%{$keyword}%")
                    ->orWhere('hz.lokasi', 'like', "%{$keyword}%")
                    ->orWhere('hz.bahaya', 'like', "%{$keyword}%")
                    ->orWhere('hz.perusahaan', 'like', "%{$keyword}%")
                    ->orWhere('dep.keterangan', 'like', "%{$keyword}%")
                    ->orWhere('us2.name', 'like', "%{$keyword}%");
            });

        }

        $hazard = $hazard->get();

        $totalDeleted = HazardReport::where('statusenabled',0)
                ->count();

        $deletedHazard = HazardReport::where('statusenabled',0)
                ->orderByDesc('tanggal_pelaporan')
                ->get();

        if ($request->get('export') === 'excel') {
            $fileName = "($startTimeFormatted - $endTimeFormatted) Hazard Report.xlsx";
            return Excel::download(
            new HazardReportExport($hazard, $startTimeFormatted, $endTimeFormatted),
            $fileName
        );
        }
        return view('safety.hazard-report.index', compact('hazard', 'deletedHazard', 'totalDeleted', 'departemen'));
    }


    public function riwayatGa(Request $request)
    {
        $hazard = DB::table('se_hazard_report as hz')
            ->leftJoin('users as us2', 'hz.pelapor', 'us2.nik')
            ->leftJoin('users as us3', 'hz.scc', 'us3.nik')
            ->leftJoin('ref_shift as sh', 'hz.shift', 'sh.id')
            ->leftJoin('ref_departemen as dep', 'hz.departemen', 'dep.id')
            ->select(
                'hz.id',
                'hz.uuid',
                'hz.no_inspeksi',
                'hz.tanggal_pelaporan',
                'hz.perusahaan',
                'hz.departemen',
                'dep.keterangan as nama_departemen',
                'sh.keterangan as shift',
                'hz.lokasi',
                'hz.bahaya',
                'hz.status',
                'hz.statusenabled',
                'hz.verified_scc',
                'hz.catatan_verified_scc',
                'hz.verified_datetime_scc',
                'hz.pelapor as nik_pelapor',
                'us2.name as nama_pelapor',
                'hz.scc as nik_scc',
                'us3.name as nama_scc',
                'hz.deleted_by'
            )
            // ->where('hz.departemen', 4)
            ->where('hz.catatan_verified_scc', 'LIKE', '%complain fasilitas GA%')
            ->where(function ($query) {
                $query->where('hz.verified_scc', 'reject')
                    ->orWhere('hz.statusenabled', false);
            });

        if ($request->filled('jenis')) {
            if ($request->jenis == 'reject') {
                $hazard->where('hz.verified_scc', 'reject');
            } elseif ($request->jenis == 'deleted') {
                $hazard->where('hz.statusenabled', false);
            }
        }

        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);

            $hazard->where(function ($query) use ($keyword) {
                $query->where('hz.no_inspeksi', 'like', "%{$keyword}%")
                    ->orWhere('us2.name', 'like', "%{$keyword}%")
                    ->orWhere('hz.pelapor', 'like', "%{$keyword}%")
                    ->orWhere('hz.lokasi', 'like', "%{$keyword}%")
                    ->orWhere('hz.bahaya', 'like', "%{$keyword}%")
                    ->orWhere('hz.perusahaan', 'like', "%{$keyword}%");
            });
        }

        $totalReject = (clone $hazard)
            ->where('hz.verified_scc', 'reject')
            ->count();

        $totalDeleted = (clone $hazard)
            ->where('hz.statusenabled', false)
            ->count();

        $hazard = $hazard
            ->orderByDesc('hz.tanggal_pelaporan')
            ->paginate(25)
            ->withQueryString();

        return view(
            'safety.hazard-report.riwayat-ga',
            compact('hazard', 'totalReject', 'totalDeleted')
        );
    }

    public function showRiwayatGa($uuid)
    {

        $data = DB::table('se_hazard_report as hz')
            ->leftJoin('users as us1', 'hz.pic', 'us1.id')
            ->leftJoin('users as us2', 'hz.pelapor', 'us2.nik')
            ->leftJoin('users as us3', 'hz.scc', 'us3.nik')
            ->leftJoin('users as us4', 'hz.penerima', 'us4.nik')
            ->leftJoin('ref_shift as sh', 'hz.shift', 'sh.id')
            ->leftJoin('ref_departemen as dep', 'hz.departemen', 'dep.id')
            ->leftJoin('ref_departemen as dep2', 'us2.departemen_id', 'dep2.id')
            ->select(
                'hz.id',
                'hz.uuid',
                'us1.nik as pic_nik',
                'us1.name as pic_name',
                'hz.statusenabled',
                'hz.no_inspeksi',
                'hz.kepada',
                'hz.shift as shift_id',
                'sh.keterangan as shift',
                'hz.perusahaan',
                'hz.departemen',
                'dep.keterangan as nama_departemen',
                'dep2.keterangan as nama_departemen_pelapor',
                'hz.tanggal_pelaporan',
                'hz.lokasi',
                'hz.bahaya',
                'hz.risiko',
                'hz.tindakan_perbaikan',
                'hz.tingkat_risiko',
                'hz.kategori_bahaya',
                'hz.type_bahaya',
                'hz.pengendalian_awal',
                'hz.status',
                'hz.dokumentasi_1',
                'hz.dokumentasi_2',
                'hz.pelapor as nik_pelapor',
                'us2.name as nama_pelapor',
                'hz.scc as nik_scc',
                'us3.name as nama_scc',
                'hz.verified_scc',
                'hz.catatan_verified_scc',
                'hz.verified_datetime_scc',
                'hz.penerima as nik_penerima',
                'us4.name as nama_penerima',
                'hz.verified_penerima',
                'hz.catatan_verified_penerima',
                'hz.verified_datetime_penerima',
                'hz.created_at',
                'hz.dokumentasi_perbaikan_1',
                'hz.dokumentasi_perbaikan_2',
                'hz.detail_temuan'
            )
            // ->where('hz.departemen', 4)
            ->where('hz.uuid', $uuid)
            ->where(function ($query) {
                $query->where(function ($activeReject) {
                    $activeReject->where('hz.statusenabled', true)
                                 ->where('hz.verified_scc', 'reject');
                })->orWhere('hz.statusenabled', false);
            })
            ->first();

        if (!$data) {
            abort(404, 'Hazard Report tidak ditemukan.');
        }

        $fromRiwayatGa = true;

        return view('safety.hazard-report.show', compact('data', 'fromRiwayatGa'));
    }


    public function insert()
    {
        $shift = Shift::where('statusenabled', true)->get();
        $dep = Departemen::where('statusenabled', true)->get();
        return view('safety.hazard-report.insert', compact('shift', 'dep'));
    }

    public function restore($uuid)
    {
        $hazard = HazardReport::where('uuid', $uuid)->firstOrFail();

        $hazard->update([
            'statusenabled' => 1
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hazard Report berhasil dipulihkan.'
        ]);
    }

    public function post(Request $request)
    {
        DB::beginTransaction();

        $request->validate([
            'dokumentasi_1' => 'required|image|mimes:jpg,jpeg,png,webp',
            'dokumentasi_2' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ], [
            'dokumentasi_1.mimes' => 'Foto temuan harus berformat JPG, JPEG, PNG, atau WEBP.',
            'dokumentasi_2.mimes' => 'Foto temuan harus berformat JPG, JPEG, PNG, atau WEBP.',
        ]);

        try {
            $dokumentasi_1 = null;
            $dokumentasi_2 = null;

            if ($request->hasFile('dokumentasi_1')) {

                $file = $request->file('dokumentasi_1');

                $fileName = time().'_'.$file->getClientOriginalName();

                Storage::disk('production_public')
                    ->putFileAs(
                        'hazard_report/dokumentasi_1',
                        $file,
                        $fileName
                    );

                $dokumentasi_1 = rtrim(config('app.url'), '/') . '/storage/hazard_report/dokumentasi_1/' . $fileName;
            }

            if ($request->hasFile('dokumentasi_2')) {

                $file = $request->file('dokumentasi_2');

                $fileName = time().'_'.$file->getClientOriginalName();

                Storage::disk('production_public')
                    ->putFileAs(
                        'hazard_report/dokumentasi_2',
                        $file,
                        $fileName
                    );

                $dokumentasi_2 = rtrim(config('app.url'), '/') . '/storage/hazard_report/dokumentasi_2/' . $fileName;
            }

            $year = date('Y');
            $prefix = $year . '-HRP-SE-73-01-';

            $last = HazardReport::where('no_inspeksi', 'like', $prefix . '%')
                        ->orderBy('no_inspeksi', 'desc')
                        ->first();

            if ($last) {
                $lastNumber = (int) substr($last->no_inspeksi, -4);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }

            $no_inspeksi = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            HazardReport::create([
                'uuid'                      => (string) Uuid::uuid4()->toString(),
                'no_inspeksi' => $no_inspeksi,
                'pic'                       => Auth::user()->id,
                'status'                    => 0,
                'kepada'                    => $request->kepada,
                'perusahaan'                => $request->perusahaan,
                'departemen'                => $request->departemen,
                'shift'                     => $request->shift,
                'tanggal_pelaporan'         => Carbon::parse($request->tanggal_pelaporan . ' ' . $request->jam_pelaporan),
                'lokasi'                    => $request->lokasi,
                'bahaya'                    => $request->bahaya,
                'risiko'                    => $request->risiko,
                'tingkat_risiko'            => $request->tingkat_risiko,
                'kategori_bahaya'           => $request->kategori_bahaya,
                'type_bahaya'               => $request->type_bahaya,
                'pengendalian_awal'         => $request->pengendalian_awal,
                'tindakan_perbaikan'        => $request->tindakan_perbaikan,
                'dokumentasi_1'             => $dokumentasi_1,
                'dokumentasi_2'             => $dokumentasi_2,
                'pelapor'                   => Auth::user()->nik,
                'verified_pelapor'          => Auth::user()->nik,
                'verified_datetime_pelapor' => Carbon::now(),
            ]);

                $waController = new WhatsAppController();

                $tanggalPelaporan = Carbon::parse($request->tanggal_pelaporan . ' ' . $request->jam_pelaporan)->locale('id');
                $departemen = Departemen::where('id', $request->departemen)->value('keterangan');
                $hariTanggal = $tanggalPelaporan->translatedFormat('l d F Y');
                $jam = $tanggalPelaporan->format('H:i') . ' Wita';

                // $nomorLaporan = (int) substr($no_inspeksi, -4);
                $nomorLaporan = $no_inspeksi;

                $formatBulletList = function ($text) {
                    $lines = preg_split('/\r\n|\r|\n/', trim((string) $text));
                    $lines = array_filter(array_map('trim', $lines));

                    return count($lines) ? "- " . implode("\n- ", $lines) : "-";
                };

                $risikoText = $formatBulletList($request->risiko);
                $pengendalianAwalText = $formatBulletList($request->pengendalian_awal);
                $tindakanPerbaikanText = $formatBulletList($request->tindakan_perbaikan);

                $hazardReportMessage = <<<MSG
                《HAZARD REPORT》

                No. $nomorLaporan

                - Kepada        : {$request->kepada}
                - Prush/Dept.   : {$request->perusahaan} / {$departemen}
                - Hari/tgl.     : $hariTanggal
                - Jam           : $jam
                - Lokasi        : {$request->lokasi}

                *# HAZARD/ BAHAYA*
                - {$request->bahaya}

                *# RISIKO*
                $risikoText

                *# PENGENDALIAN AWAL*
                $pengendalianAwalText

                *# TINDAKAN PERBAIKAN YANG HARUS DI LAKUKAN*
                $tindakanPerbaikanText

                Mohon bantuannya untuk melakukan pengecekan dan verifikasi laporan tersebut di aplikasi Daily Foreman
                _Pesan ini dikirim secara otomatis. Mohon tidak membalas pesan ini._
                MSG;

                $verificationNumber = RefConf::where('id', 27)->value('value');
                $verificationWaResult = $waController->sendMessageImage($verificationNumber, $hazardReportMessage, $dokumentasi_1);

                FacadesLog::info('WA Send Result Verification', [
                    'number' => $verificationNumber,
                    'result' => $verificationWaResult
                ]);


            DB::commit();

            return redirect()->route('hazard-report.index')->with('success', 'Hazard Report berhasil diposting');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()->back()->with('info', 'Hazard Report gagal diposting'. $th->getMessage());

        }
    }

    public function delete($uuid)
    {
        try {
            HazardReport::where('uuid', $uuid)->update([
                'statusenabled' => false,
                'deleted_by' => Auth::user()->id,
            ]);


            return redirect()->back()->with('success', 'Laporan SAP berhasil dihapus');
        } catch (\Throwable $th) {
            return redirect()->back()->with('info', $th->getMessage());
        }
    }

    public function review($uuid)
    {

        $shift = Shift::where('statusenabled', true)->get();
        $dep = Departemen::where('statusenabled', true)->get();

        $data = DB::table('se_hazard_report as hz')
        ->leftJoin('users as us1', 'hz.pic', 'us1.id')
        ->leftJoin('users as us2', 'hz.pelapor', 'us2.nik')
        ->leftJoin('users as us3', 'hz.scc', 'us3.nik')
        ->leftJoin('users as us4', 'hz.penerima', 'us4.nik')
        ->leftJoin('ref_shift as sh', 'hz.shift', 'sh.id')
        ->leftJoin('ref_departemen as dep', 'hz.departemen', 'dep.id')
        ->leftJoin('ref_departemen as dep2', 'us2.departemen_id', 'dep2.id')
        ->select(
            'hz.id',
            'hz.uuid',
            'us1.nik as pic_nik',
            'us1.name as pic_name',
            'hz.statusenabled',
            'hz.no_inspeksi',
            'hz.kepada',
            'hz.shift as shift_id',
            'sh.keterangan as shift',
            'hz.perusahaan',
            'hz.departemen',
            'dep.keterangan as nama_departemen',
            'dep2.keterangan as nama_departemen_pelapor',
            'hz.tanggal_pelaporan',
            'hz.lokasi',
            'hz.bahaya',
            'hz.risiko',
            'hz.tindakan_perbaikan',
            'hz.tingkat_risiko',
            'hz.kategori_bahaya',
            'hz.type_bahaya',
            'hz.pengendalian_awal',
            'hz.status',
            'hz.dokumentasi_1',
            'hz.dokumentasi_2',
            'hz.pelapor as nik_pelapor',
            'us2.name as nama_pelapor',
            'hz.scc as nik_scc',
            'us3.name as nama_scc',
            'hz.verified_scc',
            'hz.catatan_verified_scc',
            'hz.verified_datetime_scc',
            'hz.penerima as nik_penerima',
            'us4.name as nama_penerima',
            'hz.verified_penerima',
            'hz.catatan_verified_penerima',
            'hz.verified_datetime_penerima',
            'hz.created_at',
            'hz.dokumentasi_perbaikan_1',
            'hz.dokumentasi_perbaikan_2',
            'hz.detail_temuan',
        )
        ->where('hz.statusenabled', true)
        ->where('hz.uuid', $uuid)->first();

        if (($data->verified_scc == null || $data->verified_scc == '') && Auth::user()->id == 3) {


            return view('safety.hazard-report.review', compact('data', 'shift', 'dep'));
        }

        if (
            $data->verified_scc == 'accept' &&
            $data->status == 1 &&
            (
                (Auth::user()->departemen_id == $data->departemen && in_array(Auth::user()->role, ['FOREMAN', 'SUPERVISOR', 'SUPERINTENDENT']))
                || Auth::user()->id == 3
            )
        ) {
            return view('safety.hazard-report.review-departemen', compact('data', 'shift', 'dep'));
        }
        return view('safety.hazard-report.show', compact('data'));

    }

    public function cetak($uuid)
    {

        $shift = Shift::where('statusenabled', true)->get();
        $dep = Departemen::where('statusenabled', true)->get();

        $data = DB::table('se_hazard_report as hz')
        ->leftJoin('users as us1', 'hz.pic', 'us1.id')
        ->leftJoin('users as us2', 'hz.pelapor', 'us2.nik')
        ->leftJoin('users as us3', 'hz.scc', 'us3.nik')
        ->leftJoin('users as us4', 'hz.penerima', 'us4.nik')
        ->leftJoin('ref_shift as sh', 'hz.shift', 'sh.id')
        ->leftJoin('ref_departemen as dep', 'hz.departemen', 'dep.id')
        ->leftJoin('ref_departemen as dep2', 'us2.departemen_id', 'dep2.id')
        ->select(
            'hz.id',
            'hz.uuid',
            'us1.nik as pic_nik',
            'us1.name as pic_name',
            'hz.statusenabled',
            'hz.no_inspeksi',
            'hz.kepada',
            'hz.shift as shift_id',
            'sh.keterangan as shift',
            'hz.perusahaan',
            'hz.departemen',
            'dep.keterangan as nama_departemen',
            'dep2.keterangan as nama_departemen_pelapor',
            'hz.tanggal_pelaporan',
            'hz.lokasi',
            'hz.bahaya',
            'hz.risiko',
            'hz.tindakan_perbaikan',
            'hz.tingkat_risiko',
            'hz.kategori_bahaya',
            'hz.type_bahaya',
            'hz.pengendalian_awal',
            'hz.status',
            'hz.dokumentasi_1',
            'hz.dokumentasi_2',
            'hz.pelapor as nik_pelapor',
            'us2.name as nama_pelapor',
            'hz.scc as nik_scc',
            'us3.name as nama_scc',
            'hz.verified_scc',
            'hz.catatan_verified_scc',
            'hz.verified_datetime_scc',
            'hz.penerima as nik_penerima',
            'us4.name as nama_penerima',
            'hz.verified_penerima',
            'hz.catatan_verified_penerima',
            'hz.verified_datetime_penerima',
            'hz.created_at',
            'hz.dokumentasi_perbaikan_1',
            'hz.dokumentasi_perbaikan_2',
            'hz.detail_temuan',
        )
        ->where('hz.statusenabled', true)
        ->where('hz.uuid', $uuid)->first();

        return view('safety.hazard-report.cetak', compact('data'));

    }

    public function updateDepartemen(Request $request, $uuid)
    {

        DB::beginTransaction();

        try {
            $data = HazardReport::where('uuid', $uuid)->firstOrFail();


            if ($data->verified_scc != 'accept') {
                return redirect()->back()->with('info', 'Hazard belum di-accept oleh SCC.');
            }

            $dokumentasi_perbaikan_1 = $data->dokumentasi_perbaikan_1;
            $dokumentasi_perbaikan_2 = $data->dokumentasi_perbaikan_2;

            if ($request->hasFile('dokumentasi_perbaikan_1')) {

                $file = $request->file('dokumentasi_perbaikan_1');

                $fileName = uniqid().'_'.time().'.'.$file->getClientOriginalExtension();

                Storage::disk('production_public')->putFileAs(
                    'hazard_report/dokumentasi_perbaikan_1',
                    $file,
                    $fileName
                );

                $dokumentasi_perbaikan_1 = rtrim(config('app.url'), '/')
                    . '/storage/hazard_report/dokumentasi_perbaikan_1/' . $fileName;
            }

            if ($request->hasFile('dokumentasi_perbaikan_2')) {

                $file = $request->file('dokumentasi_perbaikan_2');

                $fileName = uniqid().'_'.time().'.'.$file->getClientOriginalExtension();

                Storage::disk('production_public')->putFileAs(
                    'hazard_report/dokumentasi_perbaikan_2',
                    $file,
                    $fileName
                );

                $dokumentasi_perbaikan_2 = rtrim(config('app.url'), '/')
                    . '/storage/hazard_report/dokumentasi_perbaikan_2/' . $fileName;
            }

            $verifiedSCC = null;

            if(Auth::user()->id == 3){
                $verifiedSCC = 'accept';
            }

            $data->update([
                'verified_penerima'          => 'accept',
                'verified_scc'               => $verifiedSCC,
                'status'                     => 2,
                'catatan_verified_penerima'  => $request->catatan_verified_penerima,
                'verified_datetime_penerima' => Carbon::now(),
                'penerima'                   => Auth::user()->nik,
                'dokumentasi_perbaikan_1'    => $dokumentasi_perbaikan_1,
                'dokumentasi_perbaikan_2'    => $dokumentasi_perbaikan_2,
            ]);

            DB::commit();

            return redirect()->route('hazard-report.index')->with('success', 'Tanggapan departemen berhasil diupdate');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('info', 'Tanggapan departemen gagal diupdate ' . $th->getMessage());
        }
    }

    public function update(Request $request, $uuid)
    {
        // dd($request->all());
        DB::beginTransaction();

        try {
            $data = HazardReport::where('uuid', $uuid)->firstOrFail();
            if ($data->verified_penerima || $data->status == 2) {
                return redirect()->back()->with('info', 'Hazard Report tidak bisa diedit karena sudah diproses departemen.');
            }

            $detailTemuan = $request->input('detail_temuan', []);
            if (!is_array($detailTemuan)) {
                $detailTemuan = [];
            }
            $detailTemuan = array_values(
                array_unique(
                    array_filter(
                        array_map('trim', $detailTemuan)
                    )
                )
            );


            $dokumentasi_1 = $data->dokumentasi_1;
            $dokumentasi_2 = $data->dokumentasi_2;

            if ($request->hasFile('dokumentasi_1')) {

                $file = $request->file('dokumentasi_1');

                $fileName = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();

                Storage::disk('production_public')->putFileAs(
                    'hazard_report/dokumentasi_1',
                    $file,
                    $fileName
                );

                $dokumentasi_1 = rtrim(config('app.url'), '/') . '/storage/hazard_report/dokumentasi_1/' . $fileName;
            }

            if ($request->hasFile('dokumentasi_2')) {

                $file = $request->file('dokumentasi_2');

                $fileName = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();

                Storage::disk('production_public')->putFileAs(
                    'hazard_report/dokumentasi_2',
                    $file,
                    $fileName
                );

                $dokumentasi_2 = rtrim(config('app.url'), '/') . '/storage/hazard_report/dokumentasi_2/' . $fileName;
            }

            $tanggal_pelaporan = $data->tanggal_pelaporan;
            if ($request->filled('tanggal_pelaporan')) {
                $tanggal_pelaporan = Carbon::parse($request->tanggal_pelaporan);
            }

            $aksi = $request->aksi;

            $updateData = [
                'kepada'             => $request->has('kepada') ? $request->kepada : $data->kepada,
                'perusahaan'         => $request->has('perusahaan') ? $request->perusahaan : $data->perusahaan,
                'departemen'         => $request->has('departemen') ? $request->departemen : $data->departemen,
                'shift'              => $request->has('shift') ? $request->shift : $data->shift,
                'tanggal_pelaporan'  => $tanggal_pelaporan,
                'lokasi'             => $request->has('lokasi') ? $request->lokasi : $data->lokasi,
                'bahaya'             => $request->has('bahaya') ? $request->bahaya : $data->bahaya,
                'risiko'             => $request->has('risiko') ? $request->risiko : $data->risiko,
                'tingkat_risiko'     => $request->has('tingkat_risiko') ? $request->tingkat_risiko : $data->tingkat_risiko,
                'kategori_bahaya'    => $request->has('kategori_bahaya') ? $request->kategori_bahaya : $data->kategori_bahaya,
                'type_bahaya'        => $request->has('type_bahaya') ? $request->type_bahaya : $data->type_bahaya,
                'pengendalian_awal'  => $request->has('pengendalian_awal') ? $request->pengendalian_awal : $data->pengendalian_awal,
                'tindakan_perbaikan' => $request->has('tindakan_perbaikan') ? $request->tindakan_perbaikan : $data->tindakan_perbaikan,
                'dokumentasi_1'      => $dokumentasi_1,
                'dokumentasi_2'      => $dokumentasi_2,
                'catatan_verified_scc' => $request->has('catatan_verified_scc') ? $request->catatan_verified_scc : $data->catatan_verified_scc,
                'detail_temuan' => json_encode(
                    $detailTemuan,
                    JSON_UNESCAPED_UNICODE
                ),
            ];

            if ($aksi == 'terima') {
                $updateData['verified_scc'] = 'accept';
                $updateData['status'] = 1;
                $updateData['catatan_verified_scc'] = $request->catatan_verified_scc;
                $updateData['scc'] = Auth::user()->nik;
                $updateData['verified_datetime_scc'] = Carbon::now();

                //Wa Gateway
                $waController = new WhatsAppController();

                $tanggalPelaporan = Carbon::parse($request->tanggal_pelaporan . ' ' . $request->jam_pelaporan)->locale('id');
                $departemen = Departemen::where('id', $request->departemen)->value('keterangan');
                $hariTanggal = $tanggalPelaporan->translatedFormat('l d F Y');
                $jam = $tanggalPelaporan->format('H:i') . ' Wita';


                $formatBulletList = function ($text) {
                    $lines = preg_split('/\r\n|\r|\n/', trim((string) $text));
                    $lines = array_filter(array_map('trim', $lines));

                    return count($lines) ? "- " . implode("\n- ", $lines) : "-";
                };

                $risikoText = $formatBulletList($request->risiko);
                $pengendalianAwalText = $formatBulletList($request->pengendalian_awal);
                $tindakanPerbaikanText = $formatBulletList($request->tindakan_perbaikan);

                $hazardReportMessage = <<<MSG
                《HAZARD REPORT》

                No. $data->no_inspeksi

                - Kepada        : {$request->kepada}
                - Prush/Dept.   : {$request->perusahaan} / {$departemen}
                - Hari/tgl.     : $hariTanggal
                - Jam           : $jam
                - Lokasi        : {$request->lokasi}

                *# HAZARD/ BAHAYA*
                - {$request->bahaya}

                *# RISIKO*
                $risikoText

                *# PENGENDALIAN AWAL*
                $pengendalianAwalText

                *# TINDAKAN PERBAIKAN YANG HARUS DI LAKUKAN*
                $tindakanPerbaikanText

                Mohon bantuannya untuk melakukan pengecekan dan verifikasi laporan tersebut di aplikasi Daily Foreman
                _Pesan ini dikirim secara otomatis. Mohon tidak membalas pesan ini._
                MSG;

                if($request->departemen == 2){
                    $verificationNumber = RefConf::where('id', 14)->value('value');
                }else if($request->departemen == 3){
                    $verificationNumber = RefConf::where('id', 20)->value('value');
                }else if($request->departemen == 4){
                    $verificationNumber = RefConf::where('id', 18)->value('value');
                }else if($request->departemen == 5){
                    $verificationNumber = RefConf::where('id', 19)->value('value');
                }else if($request->departemen == 6){
                    $verificationNumber = RefConf::where('id', 16)->value('value');
                }else if($request->departemen == 7){
                    $verificationNumber = RefConf::where('id', 17)->value('value');
                }else if($request->departemen == 8){
                    $verificationNumber = RefConf::where('id', 13)->value('value');
                }else if($request->departemen == 10){
                    $verificationNumber = RefConf::where('id', 23)->value('value');
                }else if($request->departemen == 11){
                    $verificationNumber = RefConf::where('id', 21)->value('value');
                }else if($request->departemen == 17){
                    $verificationNumber = RefConf::where('id', 22)->value('value');
                }else if($request->departemen == 23){
                    $verificationNumber = RefConf::where('id', 38)->value('value');
                }else if($request->departemen == 9){
                    $verificationNumber = RefConf::where('id', 24)->value('value');
                }else if($request->departemen == 14 && $request->perusahaan == 'PT. ABM'){
                    $verificationNumber = RefConf::where('id', 33)->value('value');
                }else if($request->departemen == 14 && $request->perusahaan == 'PT. SM'){
                    $verificationNumber = RefConf::where('id', 34)->value('value');
                }else if($request->departemen == 14 && $request->perusahaan == 'PT. KJM'){
                    $verificationNumber = RefConf::where('id', 35)->value('value');
                }else if($request->departemen == 14){
                    $verificationNumber = null;
                }
                $verificationWaResult = $waController->sendMessageImage($verificationNumber, $hazardReportMessage, $dokumentasi_1);

                FacadesLog::info('WA Send Result Verification', [
                    'number' => $verificationNumber,
                    'result' => $verificationWaResult
                ]);


            }

            if ($aksi == 'tolak') {
                $updateData['verified_scc'] = 'reject';
                $updateData['catatan_verified_scc'] = $request->catatan_verified_scc;
                $updateData['scc'] = Auth::user()->nik;
                $updateData['verified_datetime_scc'] = Carbon::now();

                $waController = new WhatsAppController();
                $pelapor = DB::connection('family_day')
                        ->table('FAMILY_DAY_REGISTRATIONS')
                        ->where('nik', $data->pelapor)
                        ->first(['nik', 'nama', 'whatsapp']);

                if ($pelapor && !empty($pelapor->whatsapp)) {

                    $verificationNumber = $pelapor->whatsapp;

                    $hazardReportMessage = <<<MSG
                    《HAZARD REPORT - REJECTED》

                    Yth. $pelapor->nama,

                    No. Laporan : $data->no_inspeksi

                    Laporan Hazard Report yang Anda sampaikan belum dapat diterima karena belum memenuhi persyaratan pelaporan

                    Mohon untuk memeriksa kembali catatan atau alasan penolakan yang telah dicantumkan pada laporan Anda sebagai bahan perbaikan

                    Terima kasih atas kepedulian, partisipasi, dan kontribusi Anda dalam mendukung terciptanya lingkungan kerja yang aman dan selamat

                    _Salam Safety_
                    _Pesan ini dikirim secara otomatis oleh sistem Daily Foreman. Mohon tidak membalas pesan ini._
                    MSG;

                    $verificationWaResult = $waController->sendMessageImage($verificationNumber, $hazardReportMessage, $dokumentasi_1);

                    FacadesLog::info('WA Send Result Verification', [
                        'number' => $verificationNumber,
                        'result' => $verificationWaResult
                    ]);

                } else {
                    FacadesLog::warning('WhatsApp pelapor tidak ditemukan di FAMILY DAY', [
                        'nik' => $data->pelapor,
                        'no_inspeksi' => $data->no_inspeksi
                    ]);
                }
            }

            $data->update($updateData);

            DB::commit();

            if ($aksi == 'terima') {
                return redirect()->route('hazard-report.index')->with('success', 'Hazard Report berhasil diterima');
            }

            if ($aksi == 'tolak') {
                return redirect()->route('hazard-report.index')->with('success', 'Hazard Report berhasil ditolak');
            }

            return redirect()->route('hazard-report.index')->with('success', 'Hazard Report berhasil diupdate');

        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('info', 'Hazard Report gagal diproses ' . $th->getMessage());
        }
    }

    public function verifySCC(Request $request)
    {
        $data = HazardReport::where('uuid', $request->uuid)->first();

        $data->scc = Auth::user()->nik;
        $data->verified_scc = $request->status;
        $data->catatan_verified_scc = $request->catatan_scc;
        $data->verified_datetime_scc = now();

        if($request->status == 'accept'){
            $data->status = 1;
        }

        $data->save();

        return back();
    }

    public function closeHazard($uuid)
    {
        $data = HazardReport::where('uuid', $uuid)->first();

        HazardReport::where('uuid', $uuid)->update([
                'verified_penerima' => 'accept',
                'verified_scc' => 'accept',
                'status' => 2,
            ]);

        return redirect()->route('hazard-report.index')->with('success', 'Hazard Report berhasil diupdate');
    }
}
