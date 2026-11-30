<?php

namespace App\Http\Controllers\Engineering;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use DateTime;

class InspeksiDrillingBlastingController extends Controller
{
    public function index(Request $request)
    {
        if (empty($request->rangeStart) || empty($request->rangeEnd)) {
            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d');
        } else {
            $startDate = date('Y-m-d', strtotime($request->rangeStart));
            $endDate = date('Y-m-d', strtotime($request->rangeEnd));
        }

        $query = DB::table('eng_inspeksi_drilling_blasting as sp')
            ->leftJoin('users as us', 'sp.pic', '=', 'us.id')
            ->select('sp.*', 'us.name as nama_pic')
            ->where('sp.statusenabled', true)
            ->whereBetween(DB::raw('CONVERT(date, sp.tanggal)'), [$startDate, $endDate]);

        $user = Auth::user();
        $nikBypass = array_merge(getConfigArrayById(28), getConfigArrayById(31));

        if (!in_array($user->nik, $nikBypass)) {
            $query->where(function ($q) use ($user) {
                $q->where('sp.pic', $user->id);
                for ($i = 1; $i <= 4; $i++) {
                    $q->orWhere("sp.inspektor{$i}", $user->nik);
                }
            });
        }

        $sp = $query->orderBy('sp.created_at', 'desc')->get();

        return view('inspeksi.drilling-blasting.index', compact('sp'));
    }

    public function insert()
    {
        $inspektor = User::where(function ($query) {
                $query->whereIn('role', ['FOREMAN', 'SUPERVISOR', 'SUPERINTENDENT', 'MANAGEMENT'])
                    ->orWhereIn('id', [
                        8043, 8044, 8045, 8046, 8047, 8048, 8049,
                        8050, 8051, 8052, 8053, 8054, 8055, 8056, 8058, 8059, 8062,
                        8063, 8066, 8067, 8068, 8069, 8070
                    ]);
            })
            ->where('statusenabled', true)
            ->orderBy('name')
            ->get();

        $users = ['inspektor' => $inspektor];

        return view('inspeksi.drilling-blasting.insert', compact('users'));
    }

    public function post(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'waktu' => ['required', 'date_format:H:i'],
            'lokasi' => ['required', 'string', 'max:255'],
            'cuaca' => ['nullable', 'string', 'max:100'],
            'pit' => ['required', 'in:SM-B1,SM-B2'],
            'inspektor1' => ['required', 'string', 'max:50', 'exists:users,nik'],
            'inspektor2' => ['nullable', 'string', 'max:50', 'exists:users,nik'],
            'inspektor3' => ['nullable', 'string', 'max:50', 'exists:users,nik'],
            'inspektor4' => ['nullable', 'string', 'max:50', 'exists:users,nik'],
            'kondisi_lokasi' => ['nullable', 'array'],
            'kondisi_lokasi.*' => ['string', 'max:50'],
            'tanggul' => ['nullable', 'in:1M,<1M'],
            'sign_drilling_blasting' => ['nullable', 'in:Ada,Tidak Ada'],
            'safety_line' => ['nullable', 'in:Ada,Tidak Ada'],
            'dekat_slope' => ['nullable', 'in:Ya,Tidak'],
            'dekat_batubara' => ['nullable', 'in:Ya,Tidak'],
            'keterangan_lokasi' => ['nullable', 'string'],
            'burden' => ['nullable', 'numeric', 'min:0'],
            'spacing' => ['nullable', 'numeric', 'min:0'],
            'kedalaman' => ['nullable', 'numeric', 'min:0'],
            'jumlah_lubang' => ['nullable', 'integer', 'min:0'],
            'kondisi_lubang' => ['nullable', 'in:Kering,Berair'],
            'jarak_slope' => ['nullable', 'in:16 M,< 16 M'],
            'jarak_batubara' => ['nullable', 'in:6 M,< 6 M'],
            'jenis_handak' => ['nullable', 'in:ANFO,Emulsion'],
            'kedalaman_isian' => ['nullable', 'numeric', 'min:0'],
            'tinggi_stemming' => ['nullable', 'numeric', 'min:0'],
            'waktu_charging_per_hole' => ['nullable', 'numeric', 'min:0'],
            'manuver_mpu' => ['nullable', 'numeric', 'min:0'],
            'total_waktu_charging' => ['nullable', 'numeric', 'min:0'],
            'waktu_kedatangan_mpu' => ['nullable', 'date_format:H:i'],
            'temuan_inspeksi' => ['nullable', 'string'],
            'koordinator_peledakan' => ['nullable', 'string', 'max:255'],
            'tembusan1' => ['nullable', 'string', 'max:255'],
            'tembusan2' => ['nullable', 'string', 'max:255'],
            'dokumentasi_1' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:50120'],
            'dokumentasi_2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:50120'],
        ]);

        $data = $validated;
        unset($data['dokumentasi_1'], $data['dokumentasi_2']);

        $data['uuid'] = (string) Str::uuid();
        $data['pic'] = Auth::id();
        $data['statusenabled'] = true;
        $data['kondisi_lokasi'] = json_encode($validated['kondisi_lokasi'] ?? [], JSON_UNESCAPED_UNICODE);
        $data['created_at'] = Carbon::now();
        $data['updated_at'] = Carbon::now();
        $data['updated_by'] = Auth::id();

        $uploadedFiles = [];

        try {
            if ($request->hasFile('dokumentasi_1')) {
                $file = $request->file('dokumentasi_1');

                if (!$file->isValid()) {
                    throw new \Exception('Upload Dokumentasi 1 gagal.');
                }

                $fileName = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                $folder = 'inspeksi/drilling-blasting/dokumentasi_1';

                Storage::disk('production_public')->putFileAs(
                    $folder,
                    $file,
                    $fileName
                );

                $uploadedFiles[] = $folder . '/' . $fileName;

                $data['dokumentasi_1'] = rtrim(config('app.url'), '/') .
                    '/storage/' . $folder . '/' . $fileName;
            }

            if ($request->hasFile('dokumentasi_2')) {
                $file = $request->file('dokumentasi_2');

                if (!$file->isValid()) {
                    throw new \Exception('Upload Dokumentasi 2 gagal.');
                }

                $fileName = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                $folder = 'inspeksi/drilling-blasting/dokumentasi_2';

                Storage::disk('production_public')->putFileAs(
                    $folder,
                    $file,
                    $fileName
                );

                $uploadedFiles[] = $folder . '/' . $fileName;

                $data['dokumentasi_2'] = rtrim(config('app.url'), '/') .
                    '/storage/' . $folder . '/' . $fileName;
            }

            DB::table('eng_inspeksi_drilling_blasting')->insert($data);

            return redirect()->route('inspeksi.drillingblasting')
                ->with('success', 'Inspeksi Drilling & Blasting berhasil disimpan.');

        } catch (\Throwable $e) {

            foreach ($uploadedFiles as $path) {
                Storage::disk('production_public')->delete($path);
            }

            return back()->withInput()->with('info', 'Data gagal disimpan: ' . $e->getMessage());
        }
    }

    private function getInspection($uuid)
    {
        $sp = DB::table('eng_inspeksi_drilling_blasting as sp')
            ->leftJoin('users as us', 'sp.pic', '=', 'us.id')
            ->leftJoin('users as i1', 'sp.inspektor1', '=', 'i1.nik')
            ->leftJoin('users as i2', 'sp.inspektor2', '=', 'i2.nik')
            ->leftJoin('users as i3', 'sp.inspektor3', '=', 'i3.nik')
            ->leftJoin('users as i4', 'sp.inspektor4', '=', 'i4.nik')
            ->select(
                'sp.*', 'us.name as nama_pic',
                'i1.name as nama_inspektor1', 'i2.name as nama_inspektor2',
                'i3.name as nama_inspektor3', 'i4.name as nama_inspektor4'
            )
            ->where('sp.uuid', $uuid)
            ->where('sp.statusenabled', true)
            ->first();

        abort_if(!$sp, 404);

        $sp->kondisi_lokasi = is_array($sp->kondisi_lokasi)
            ? $sp->kondisi_lokasi
            : (json_decode($sp->kondisi_lokasi ?? '[]', true) ?: []);

        return $sp;
    }

    public function preview($uuid)
    {
        $sp = $this->getInspection($uuid);
        return view('inspeksi.drilling-blasting.preview', compact('sp'));
    }

    public function cetak($uuid)
    {
        $sp = $this->getInspection($uuid);
        return view('inspeksi.drilling-blasting.cetak', compact('sp'));
    }

    public function delete($id)
    {
        DB::table('eng_inspeksi_drilling_blasting')->where('id', $id)->update([
            'statusenabled' => false,
            'deleted_by' => Auth::id(),
            'updated_by' => Auth::id(),
            'updated_at' => Carbon::now(),
        ]);

        return redirect()->route('inspeksi.drillingblasting')->with('success', 'Data inspeksi berhasil dihapus.');
    }
}
