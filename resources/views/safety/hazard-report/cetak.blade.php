<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Hazard Report</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" defer></script>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #eef2f7; color: #172033; font-family: Arial, Helvetica, sans-serif; font-size: 12px; line-height: 1.45; }
        .toolbar { padding: 12px; text-align: center; }
        .toolbar button { border: 0; border-radius: 6px; padding: 10px 18px; color: #fff; background: #1d4ed8; font-weight: 700; cursor: pointer; }
        .status-message { display: inline-block; margin-left: 10px; color: #334155; }
        .sheet { width: 794px; min-height: 1123px; margin: 12px auto 24px; padding: 38px 42px; background: #fff; box-shadow: 0 2px 16px #0002; }
        .header { display: flex; align-items: center; gap: 16px; border-bottom: 2px solid #1e3a5f; padding-bottom: 10px; margin-bottom: 10px; }
        .logo { width: 125px; max-height: 48px; object-fit: contain; object-position: left center; }
        .header-title { flex: 1; text-align: right; }
        h1 { margin: 0; color: #102a47; font-size: 21px; letter-spacing: .4px; }
        .subtitle { margin-top: 3px; color: #64748b; font-size: 10px; }
        .summary { display: flex; flex-wrap: wrap; gap: 6px; margin: 10px 0 12px; }
        .tag { border: 1px solid #bdcadd; border-radius: 4px; padding: 4px 8px; font-size: 10px; }
        .tag strong { color: #163d68; }
        .section { margin-top: 12px; }
        .section h2 { margin: 0 0 7px; padding: 7px 9px; background: #eaf0f7; border-left: 3px solid #1e4d82; color: #123456; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        td, th { border: 1px solid #cfd8e3; padding: 6px 8px; vertical-align: top; overflow-wrap: anywhere; }
        td.label { width: 22%; background: #f7f9fc; font-weight: 700; }
        td.value { width: 28%; }
        .text-label { margin: 8px 0 4px; font-weight: 700; font-size: 11px; }
        .text-box { min-height: 34px; padding: 7px 9px; border: 1px solid #cfd8e3; white-space: pre-wrap; overflow-wrap: anywhere; }
        .muted { color: #64748b; font-style: italic; }
        .checklist { margin: 0; padding-left: 18px; }
        .checklist li { margin: 2px 0; }
        .photos { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; margin-top: 6px; }
        .photo { margin: 0; padding: 5px; border: 1px solid #cfd8e3; break-inside: avoid; }
        .photo img { display: block; width: 100%; height: 145px; object-fit: contain; background: #f8fafc; }
        .photo figcaption { padding-top: 4px; border-top: 1px solid #e2e8f0; text-align: center; font-size: 9px; }
        .response-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .response-card { border: 1px solid #cfd8e3; padding: 8px; min-height: 90px; }
        .response-title { margin-bottom: 5px; color: #163d68; font-weight: 700; }
        .response-meta { margin-top: 5px; color: #64748b; font-size: 9px; }
        .footer { margin-top: 14px; padding-top: 6px; border-top: 1px solid #bfcbd8; color: #64748b; text-align: right; font-size: 9px; }
        .export-sheet { width: 794px !important; min-height: 0 !important; margin: 0 !important; padding: 28px !important; box-shadow: none !important; font-size: 10px !important; line-height: 1.3 !important; }
        .export-sheet .header { padding-bottom: 5px; margin-bottom: 5px; }
        .export-sheet .logo { width: 105px; max-height: 38px; }
        .export-sheet h1 { font-size: 16px; }
        .export-sheet .summary { margin: 5px 0; gap: 4px; }
        .export-sheet .tag { padding: 2px 5px; font-size: 8px; }
        .export-sheet .section { margin-top: 6px; }
        .export-sheet .section h2 { margin-bottom: 3px; padding: 4px 6px; font-size: 11px; }
        .export-sheet td, .export-sheet th { padding: 3px 5px; }
        .export-sheet .text-label { margin: 4px 0 2px; font-size: 9px; }
        .export-sheet .text-box { min-height: 0; padding: 4px 6px; }
        .export-sheet .photos { gap: 4px; margin-top: 3px; }
        .export-sheet .photo { padding: 3px; }
        .export-sheet .photo img { height: 105px; }
        .export-sheet .photo figcaption, .export-sheet .response-meta { font-size: 8px; }
        .export-sheet .response-card { padding: 5px; min-height: 65px; }
        .export-sheet .footer { margin-top: 6px; font-size: 8px; }
        @media print { .toolbar { display: none; } body { background: #fff; } .sheet { margin: 0; box-shadow: none; } }
    </style>
</head>
<body>
@php
    $value = fn ($v) => filled($v) ? $v : '-';
    // Normalisasi path foto agar tidak menghasilkan /storage/storage/...
    $imageUrl = function ($path) {
        if (blank($path)) return null;

        $path = trim((string) $path);

        // URL penuh atau data URI
        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://', 'data:'])) {
            return $path;
        }

        // Path yang sudah diawali /storage atau storage/
        if (\Illuminate\Support\Str::startsWith($path, ['/storage/', 'storage/'])) {
            return asset(ltrim($path, '/'));
        }

        // Path public/... biasanya tersimpan relatif terhadap folder public
        if (\Illuminate\Support\Str::startsWith($path, ['public/'])) {
            $path = substr($path, 7);
        }

        // Path relatif pada disk public Laravel
        return \Illuminate\Support\Facades\Storage::disk('public')->url(ltrim($path, '/'));
    };
    $fotoTemuan = array_values(array_filter([
        $imageUrl($data->dokumentasi_1 ?? null),
        $imageUrl($data->dokumentasi_2 ?? null),
    ]));
    $fotoPerbaikan = array_values(array_filter([
        $imageUrl($data->dokumentasi_perbaikan_1 ?? null),
        $imageUrl($data->dokumentasi_perbaikan_2 ?? null),
    ]));
    $detailTemuan = $data->detail_temuan ?? [];
    if (is_string($detailTemuan)) $detailTemuan = json_decode($detailTemuan, true) ?? [];
    if (!is_array($detailTemuan)) $detailTemuan = [];
    $tanggalLaporan = !empty($data->tanggal_pelaporan)
        ? \Carbon\Carbon::parse($data->tanggal_pelaporan)->locale('id')->translatedFormat('d F Y H:i')
        : '-';
    $statusLabel = ($data->status ?? null) == 2 ? 'Selesai / Close' : ((($data->verified_scc ?? null) === 'reject') ? 'Ditolak Safety' : 'Open / Dalam Proses');
    $sccStatus = ($data->verified_scc ?? null) === 'accept' ? 'Accepted' : ((($data->verified_scc ?? null) === 'reject') ? 'Rejected' : 'Belum diverifikasi');
    $deptStatus = ($data->verified_penerima ?? null) === 'accept' ? 'Accepted / Selesai' : ((($data->verified_penerima ?? null) === 'reject') ? 'Rejected' : 'Belum diverifikasi');
@endphp

<div class="toolbar">
    <button type="button" id="downloadPng">Download PNG A4</button>
    <span class="status-message" id="downloadStatus">Menyiapkan cetakan Hazard Report...</span>
</div>

<main class="sheet" id="hazardSheet">
    <header class="header">
        <img class="logo" src="{{ asset('dashboard/assets/images/logo-full.png') }}" alt="Logo Perusahaan">
        <div class="header-title">
            <h1>HAZARD REPORT</h1>
        </div>
    </header>

    <div class="summary">
        <div class="tag">No. Report: <strong>{{ $value($data->no_inspeksi ?? null) }}</strong></div>
        <div class="tag">Status: <strong>{{ $statusLabel }}</strong></div>
        <div class="tag">Tingkat Risiko: <strong>{{ $value($data->tingkat_risiko ?? null) }}</strong></div>
    </div>

    <section class="section">
        <h2>1. Informasi Laporan</h2>
        <table><tbody>
            <tr>
                <td class="label">No. Inspeksi</td><td class="value">{{ $value($data->no_inspeksi ?? null) }}</td>
                <td class="label">Perusahaan</td><td class="value">{{ $value($data->perusahaan ?? null) }}</td>
            </tr>
            <tr>
                <td class="label">Kepada</td><td class="value">{{ $value($data->kepada ?? null) }}</td>
                <td class="label">Departemen Tujuan</td><td class="value">{{ $value($data->nama_departemen ?? null) }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Report</td><td class="value">{{ $tanggalLaporan }}</td>
                <td class="label">Shift</td><td class="value">{{ $value($data->shift ?? null) }}</td>
            </tr>
            <tr>
                <td class="label" colspan="2">Lokasi</td><td class="value" colspan="2">{{ $value($data->lokasi ?? null) }}</td>
            </tr>
        </tbody></table>
    </section>

    <section class="section">
        <h2>2. Identifikasi Bahaya</h2>
        <table><tbody>
            <tr>
                <td class="label">Tingkat Risiko</td><td class="value">{{ $value($data->tingkat_risiko ?? null) }}</td>
                <td class="label">Kategori Bahaya</td><td class="value">{{ $value($data->kategori_bahaya ?? null) }}</td>
            </tr>
            <tr>
                <td class="label">Type Bahaya</td><td class="value">{{ $value($data->type_bahaya ?? null) }}</td>
                <td class="label">Trend Temuan</td>
                <td class="value">
                    @if(count($detailTemuan))
                        <ul class="checklist">@foreach($detailTemuan as $item)<li>{{ is_scalar($item) ? $item : json_encode($item, JSON_UNESCAPED_UNICODE) }}</li>@endforeach</ul>
                    @else - @endif
                </td>
            </tr>
        </tbody></table>
        <div class="text-label">Deskripsi Bahaya</div>
        <div class="text-box">{{ $value($data->bahaya ?? null) }}</div>
        <div class="text-label">Risiko yang Ditimbulkan</div>
        <div class="text-box">{{ $value($data->risiko ?? null) }}</div>
        <div class="text-label">Foto Dokumentasi Temuan</div>
        @if(count($fotoTemuan))
            <div class="photos">
                @foreach($fotoTemuan as $i => $img)
                    <figure class="photo"><img src="{{ $img }}" alt="Dokumentasi Temuan {{ $i + 1 }}"><figcaption>Dokumentasi Temuan {{ $i + 1 }}</figcaption></figure>
                @endforeach
            </div>
        @else
            <div class="text-box muted">Belum ada foto dokumentasi temuan.</div>
        @endif
    </section>

    <section class="section">
        <h2>3. Pengendalian dan Rekomendasi Perbaikan</h2>
        <div class="text-label">Pengendalian Awal Saat Ini</div>
        <div class="text-box">{{ $value($data->pengendalian_awal ?? null) }}</div>
        <div class="text-label">Rekomendasi Tindakan Perbaikan</div>
        <div class="text-box">{{ $value($data->tindakan_perbaikan ?? null) }}</div>
    </section>

    <section class="section">
        <h2>4. Verifikasi dan Tanggapan</h2>
        <div class="response-grid">
            <div class="response-card">
                <div class="response-title">Verifikasi Safety (SCC)</div>
                <strong>{{ $value($data->nama_scc ?? null) }}</strong><br>
                Status: <strong>{{ $sccStatus }}</strong>
                <div class="text-label">Catatan Safety</div>
                <div>{{ $value($data->catatan_verified_scc ?? null) }}</div>
                <div class="response-meta">{{ !empty($data->verified_datetime_scc) ? \Carbon\Carbon::parse($data->verified_datetime_scc)->locale('id')->translatedFormat('d F Y H:i') : 'Tanggal verifikasi: -' }}</div>
            </div>
            <div class="response-card">
                <div class="response-title">Tanggapan Departemen</div>
                <strong>{{ $value($data->nama_penerima ?? null) }}</strong><br>
                Status: <strong>{{ $deptStatus }}</strong>
                <div class="text-label">Catatan Penyelesaian</div>
                <div>{{ $value($data->catatan_verified_penerima ?? null) }}</div>
                <div class="response-meta">{{ !empty($data->verified_datetime_penerima) ? \Carbon\Carbon::parse($data->verified_datetime_penerima)->locale('id')->translatedFormat('d F Y H:i') : 'Tanggal verifikasi: -' }}</div>
            </div>
        </div>
    </section>

    <section class="section">
        <h2>5. Dokumentasi Perbaikan</h2>
        @if(count($fotoPerbaikan))
            <div class="photos">
                @foreach($fotoPerbaikan as $i => $img)
                    <figure class="photo"><img src="{{ $img }}" alt="Dokumentasi Perbaikan {{ $i + 1 }}"><figcaption>Dokumentasi Perbaikan {{ $i + 1 }}</figcaption></figure>
                @endforeach
            </div>
        @else
            <div class="text-box muted">Belum ada foto dokumentasi perbaikan.</div>
        @endif
    </section>

    <footer class="footer">Dicetak pada {{ now()->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB</footer>
</main>

<script>
    async function downloadHazardPNG() {
        const sheet = document.getElementById('hazardSheet');
        const status = document.getElementById('downloadStatus');
        const button = document.getElementById('downloadPng');
        button.disabled = true;
        status.textContent = 'Sedang membuat PNG...';
        try {
            if (typeof html2canvas !== 'function') throw new Error('Library html2canvas belum berhasil dimuat.');
            await document.fonts.ready;
            // Tunggu seluruh gambar selesai dimuat. img.complete saja tidak cukup:
            // gambar yang gagal dimuat juga bisa bernilai complete=true.
            const images = Array.from(sheet.querySelectorAll('img'));
            await Promise.all(images.map(async (img) => {
                if (!img.complete) {
                    await new Promise(resolve => {
                        img.addEventListener('load', resolve, { once: true });
                        img.addEventListener('error', resolve, { once: true });
                        setTimeout(resolve, 15000);
                    });
                }
                if (img.decode && img.complete && img.naturalWidth > 0) {
                    try { await img.decode(); } catch (e) {}
                }
            }));

            const failedImages = images.filter(img => !img.naturalWidth || !img.naturalHeight);
            if (failedImages.length) {
                console.warn('Foto gagal dimuat:', failedImages.map(img => img.src));
                throw new Error(
                    'Ada foto yang tidak berhasil dimuat. Periksa path dokumentasi_1/dokumentasi_2 atau URL penyimpanan foto. Lihat Console browser untuk URL yang gagal.'
                );
            }

            sheet.classList.add('export-sheet');
            const sourceCanvas = await html2canvas(sheet, {
                backgroundColor: '#ffffff', scale: 3, useCORS: true,
                allowTaint: false, imageTimeout: 15000, logging: false, windowWidth: 1100
            });
            const output = document.createElement('canvas');
            output.width = 2480;
            output.height = 3508;
            const ctx = output.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, output.width, output.height);
            const padding = 70;
            const scale = Math.min((output.width - padding * 2) / sourceCanvas.width, (output.height - padding * 2) / sourceCanvas.height);
            const width = sourceCanvas.width * scale;
            const height = sourceCanvas.height * scale;
            ctx.drawImage(sourceCanvas, (output.width - width) / 2, padding, width, height);
            const blob = await new Promise(resolve => output.toBlob(resolve, 'image/png'));
            if (!blob) throw new Error('Gagal membuat file PNG.');
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = @json('Hazard-Report-' . ($data->no_inspeksi ?? $data->uuid ?? $data->id ?? 'report') . '.png');
            document.body.appendChild(link);
            link.click();
            link.remove();
            setTimeout(() => URL.revokeObjectURL(url), 60000);
            status.textContent = 'PNG berhasil dibuat. Klik tombol untuk mengunduh ulang jika diperlukan.';
        } catch (error) {
            status.textContent = 'Gagal membuat PNG: ' + error.message;
        } finally {
            sheet.classList.remove('export-sheet');
            button.disabled = false;
        }
    }
    document.getElementById('downloadPng').addEventListener('click', downloadHazardPNG);
    window.addEventListener('load', () => setTimeout(downloadHazardPNG, 500));
</script>
</body>
</html>
