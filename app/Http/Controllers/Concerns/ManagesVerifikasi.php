<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

trait ManagesVerifikasi
{
    protected function syncPengajuanFromVerifikasi(int $pengajuanId, array $payload): void
    {
        DB::table('pengajuan')->where('id', $pengajuanId)->update([
            'status' => $payload['status'],
            'feedback' => $payload['keterangan'] ?? null,
            'cek_jurnal' => $payload['cek_jurnal'],
            'cek_sk' => $payload['cek_sk'],
            'cek_foto' => $payload['cek_foto'],
            'tanggal_verifikasi' => $payload['tanggal_verifikasi'],
            'updated_at' => now(),
        ]);
    }

    protected function validateVerifikasiRequest(Request $request, array $allowedStatuses): array
    {
        return $request->validate([
            'status' => ['required', Rule::in($allowedStatuses)],
            'feedback' => ['nullable', 'string', 'max:2000'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'tanggal_verifikasi' => ['nullable', 'date'],
        ]);
    }

    protected function buildVerifikasiPayload(Request $request, array $data, string $peran): array
    {
        return [
            'peran_verifikator' => $peran,
            'nama_verifikator' => auth()->user()->name ?? ucfirst($peran),
            'user_id' => auth()->id(),
            'status' => $data['status'],
            'keterangan' => $data['keterangan'] ?? $data['feedback'] ?? null,
            'tanggal_verifikasi' => $data['tanggal_verifikasi'] ?? now()->toDateString(),
            'cek_jurnal' => $request->boolean('cek_jurnal'),
            'cek_sk' => $request->boolean('cek_sk'),
            'cek_foto' => $request->boolean('cek_foto'),
        ];
    }

    protected function passesBerkasChecklist(Request $request, string $status): bool
    {
        if ($status !== 'Selesai') {
            return true;
        }

        return $request->boolean('cek_jurnal')
            && $request->boolean('cek_sk')
            && $request->boolean('cek_foto');
    }

    protected function attachPengajuanRelations($items)
    {
        foreach ($items as $item) {
            $item->berkas = DB::table('berkas_pengajuan')
                ->where('pengajuan_id', $item->id)
                ->orderBy('id')
                ->get();
            $item->anggota = DB::table('anggota_pengajuan')
                ->where('pengajuan_id', $item->id)
                ->orderBy('id')
                ->get();
            $item->verifikasi_list = DB::table('verifikasi_pengajuan')
                ->where('pengajuan_id', $item->id)
                ->orderByDesc('tanggal_verifikasi')
                ->orderByDesc('id')
                ->get();
        }

        return $items;
    }
}
