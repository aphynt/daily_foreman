<?php

namespace App\Http\Controllers\Safety;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;
use DateTime;

class InspeksiDTHDController extends Controller
{
    public function index(Request $request)
    {
        session(['requestTimeInspeksiDTHD' => $request->all()]);

        if (empty($request->rangeStart) || empty($request->rangeEnd)) {
            $start = new DateTime(date('Y-m-d'));
            $end = new DateTime(date('Y-m-d'));
        } else {
            $start = new DateTime($request->rangeStart);
            $end = new DateTime($request->rangeEnd);
        }

        $startDate = $start->format('Y-m-d');
        $endDate = $end->format('Y-m-d');

        $baseQuery = DB::table('se_inspeksi_dthd as sp')
            ->leftJoin('users as us', 'sp.pic', '=', 'us.id')
            ->select(
                'sp.*',
                'sp.pic as pic_id',
                'us.name as pic',
                'us.nik as nik_pic',
                DB::raw('CONVERT(varchar, sp.created_at, 120) as tanggal_pembuatan')
            )
            ->where('sp.statusenabled', true)
            ->whereBetween(DB::raw('CONVERT(varchar, sp.tanggal_jam, 23)'), [$startDate, $endDate]);

        for ($i = 1; $i <= 8; $i++) {
            $alias = 'idx' . $i;
            $baseQuery->leftJoin("users as {$alias}", "sp.inspektor{$i}", '=', "{$alias}.nik")
                ->addSelect("{$alias}.name as nama_inspektor{$i}");
        }

        $user = Auth::user();
        $nikBypass = array_merge(getConfigArrayById(28), getConfigArrayById(31));

        if (!in_array($user->nik, $nikBypass)) {
            $baseQuery->where(function ($query) use ($user) {
                $query->where('sp.pic', $user->id);
                for ($i = 1; $i <= 8; $i++) {
                    $query->orWhere("sp.inspektor{$i}", $user->nik);
                }
            });
        }

        $sp = $baseQuery->orderBy('sp.created_at', 'desc')->get();

        return view('inspeksi.dt-hd.index', compact('sp'));
    }

    public function insert()
    {
        $penanggungjawab = User::where(function ($query) {
        $query->whereIn('role', ['FOREMAN', 'SUPERVISOR', 'SUPERINTENDENT', 'MANAGEMENT'])
                ->orWhereIn('id', [
                    8043, 8044, 8045, 8046, 8047, 8048, 8049,
                    8050, 8051, 8052, 8053, 8054, 8055, 8056, 8058, 8059, 8062,
                    8063, 8066, 8067, 8068, 8069, 8070
                ]);
        })
        ->where('statusenabled', true)
        ->orderBy('name')->get();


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

        $users = [
            'inspektor' => $inspektor,
            'penanggungjawab' => $penanggungjawab,
        ];

        return view('inspeksi.dt-hd.insert', compact('users'));
    }

    public function post(Request $request)
    {
        $rules = [
            'tanggal_jam' => ['required', 'date'],
            'lokasi_area' => ['required', 'string', 'max:255'],
            'penanggung_jawab_area' => ['required', 'string', 'max:255'],
            'unit_numbers' => ['required', 'array'],
            'unit_numbers.*' => ['nullable', 'string', 'max:100'],
            'checks' => ['required', 'array'],
            'checks.*' => ['array'],
            'checks.*.*' => ['nullable', 'in:√,X,N/A'],
            'catatan_temuan' => ['nullable', 'string'],
            'dokumentasi_1' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'dokumentasi_2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];

        for ($i = 1; $i <= 8; $i++) {
            $rules["inspektor{$i}"] = [$i === 1 ? 'required' : 'nullable', 'nullable', 'string', 'max:50', 'exists:users,nik'];
        }

        $validated = $request->validate($rules);

        try {
            $usedUnits = [];
            foreach ($validated['unit_numbers'] as $slot => $number) {
                $number = trim((string) $number);
                if ($number !== '') {
                    $usedUnits[$slot] = $number;
                }
            }

            if (!$usedUnits) {
                throw ValidationException::withMessages(['unit_numbers' => 'Isi minimal satu nomor unit.']);
            }

            if (count($usedUnits) > 7) {
                throw ValidationException::withMessages(['unit_numbers' => 'Maksimal 7 unit dalam satu kali inspeksi.']);
            }

            $itemNumbers = range(1, 27);
            $allowedStatuses = ['√', 'X', 'N/A'];
            foreach ($usedUnits as $slot => $number) {
                foreach ($itemNumbers as $itemNo) {
                    $status = data_get($validated['checks'], $itemNo . '.' . $slot);
                    if (!in_array($status, $allowedStatuses, true)) {
                        throw ValidationException::withMessages([
                            'checks' => "Pemeriksaan nomor {$itemNo} untuk unit {$number} belum diisi."
                        ]);
                    }
                }
            }

            $cleanChecks = [];
            foreach ($itemNumbers as $itemNo) {
                foreach ($usedUnits as $slot => $number) {
                    $cleanChecks[$itemNo][$slot] = $validated['checks'][$itemNo][$slot];
                }
            }

            $now = Carbon::now();
            $dokumentasi = [];
            $uploadedFiles = [];

            for ($i = 1; $i <= 2; $i++) {
                $field = "dokumentasi_{$i}";
                $dokumentasi[$field] = null;

                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $fileName = time() . '_' . $i . '_' . $file->getClientOriginalName();
                    $path = "inspeksi/dthd/{$field}";

                    Storage::disk('production_public')->putFileAs($path, $file, $fileName);

                    $dokumentasi[$field] = rtrim(config('app.url'), '/') . "/storage/{$path}/{$fileName}";
                    $uploadedFiles[] = "{$path}/{$fileName}";
                }
            }

            $data = [
                'uuid' => (string) Str::uuid(),
                'pic' => Auth::id(),
                'statusenabled' => true,
                'tanggal_jam' => Carbon::parse($validated['tanggal_jam']),
                'lokasi_area' => $validated['lokasi_area'],
                'penanggung_jawab_area' => $validated['penanggung_jawab_area'],
                'unit_numbers' => json_encode($usedUnits, JSON_UNESCAPED_UNICODE),
                'checks' => json_encode($cleanChecks, JSON_UNESCAPED_UNICODE),
                'catatan_temuan' => $validated['catatan_temuan'] ?? null,
                'dokumentasi_1' => $dokumentasi['dokumentasi_1'],
                'dokumentasi_2' => $dokumentasi['dokumentasi_2'],
                'created_at' => $now,
                'updated_at' => $now,
            ];

            for ($i = 1; $i <= 8; $i++) {
                $selectedNik = $validated["inspektor{$i}"] ?? null;

                $data["inspektor{$i}"] = $selectedNik;
                $data["verified_inspektor{$i}"] = $selectedNik;
                $data["date_verified_inspektor{$i}"] = $selectedNik ? $now : null;
                $data["catatan_verified_inspektor{$i}"] = null;
            }

            DB::table('se_inspeksi_dthd')->insert($data);

            return redirect()->route('inspeksi.dthd')->with('success', 'Inspeksi DT & HD berhasil disimpan.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $th) {
            foreach (($uploadedFiles ?? []) as $filePath) {
                Storage::disk('production_public')->delete($filePath);
            }

            return redirect()->back()->withInput()
                ->with('info', 'Inspeksi DT & HD gagal disimpan: ' . $th->getMessage());
        }
    }

    private function getInspection($uuid)
    {
        $query = DB::table('se_inspeksi_dthd as sp')
            ->leftJoin('users as us', 'sp.pic', '=', 'us.id')
            ->leftJoin('users as pj', 'sp.penanggung_jawab_area', '=', 'pj.nik')
            ->select(
                'sp.*',
                'pj.name as nama_penanggung_jawab_area',
                'pj.nik as nik_penanggung_jawab_area',
                'sp.pic as pic_id',
                'us.name as pic',
                'us.nik as nik_pic',
                DB::raw('CONVERT(varchar, sp.created_at, 120) as tanggal_pembuatan')
            );

        for ($i = 1; $i <= 8; $i++) {
            $alias = 'u' . $i;
            $query->leftJoin("users as {$alias}", "sp.inspektor{$i}", '=', "{$alias}.nik")
                ->addSelect(
                    "sp.inspektor{$i} as nik_inspektor{$i}",
                    "{$alias}.name as nama_inspektor{$i}",
                    "{$alias}.position as jabatan_inspektor{$i}"
                );
        }

        $item = $query->where('sp.uuid', $uuid)->where('sp.statusenabled', true)->first();

        abort_if(!$item, 404);

        $item->unit_numbers = is_array($item->unit_numbers)
            ? $item->unit_numbers : (json_decode($item->unit_numbers ?? '[]', true) ?: []);
        $item->checks = is_array($item->checks)
            ? $item->checks : (json_decode($item->checks ?? '{}', true) ?: []);

        return $item;
    }

    private function prepareInspectorQr($item)
    {
        $qrTempFolder = storage_path('app/public/qr-temp');
        if (!File::exists($qrTempFolder)) {
            File::makeDirectory($qrTempFolder, 0755, true);
        }

        for ($i = 1; $i <= 8; $i++) {
            $nik = $item->{"verified_inspektor{$i}"} ?? null;
            if ($nik) {
                $fileName = "verified_inspektor{$i}_{$item->uuid}.png";
                $filePath = $qrTempFolder . DIRECTORY_SEPARATOR . $fileName;

                QrCode::size(220)->format('png')->generate(
                    route('verified.index', ['encodedNik' => base64_encode($nik)]),
                    $filePath
                );

                $item->{"qr_verified_inspektor{$i}"} = asset('storage/qr-temp/' . $fileName);
            } else {
                $item->{"qr_verified_inspektor{$i}"} = null;
            }
        }

        return $item;
    }

    public function preview($uuid)
    {
        $sp = $this->prepareInspectorQr($this->getInspection($uuid));

        return view('inspeksi.dt-hd.preview', compact('sp'));
    }

    public function cetak($uuid)
    {
        $sp = $this->prepareInspectorQr($this->getInspection($uuid));

        return view('inspeksi.dt-hd.cetak', compact('sp'));
    }

    public function delete($id)
    {
        try {
            DB::table('se_inspeksi_dthd')->where('id', $id)->update([
                'statusenabled' => false,
                'deleted_by' => Auth::id(),
                'updated_at' => Carbon::now(),
            ]);

            return redirect()->route('inspeksi.dthd')->with('success', 'Inspeksi DT & HD berhasil dihapus.');
        } catch (\Throwable $th) {
            return redirect()->route('inspeksi.dthd')->with('info', 'Inspeksi DT & HD gagal dihapus: ' . $th->getMessage());
        }
    }
}
