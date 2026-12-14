<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesVerifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DosenController extends Controller
{
    use ManagesVerifikasi;

    private function dosenId(): ?int
    {
        $user = auth()->user();
        if (!$user) {
            return null;
        }

        $id = DB::table('dosen')->where('user_id', $user->id)->value('id');
        if ($id) {
            return (int) $id;
        }

        return (int) DB::table('dosen')->insertGetId([
            'user_id' => $user->id,
            'nip' => 'DSN-' . $user->id,
            'nama' => $user->name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function index()
    {
        $id = $this->dosenId();
        $matkul = $id ? DB::table('mata_kuliah')->whereNotNull('dosen_id')->where('dosen_id', $id)->count() : 0;
        $pending = $id ? DB::table('pengajuan')
            ->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->whereNotNull('mata_kuliah.dosen_id')
            ->where('mata_kuliah.dosen_id', $id)
            ->whereIn('pengajuan.status', ['Belum diproses', 'Proses'])
            ->count() : 0;
        $asistenCount = $id ? DB::table('konfirmasi_asisten')
            ->where('dosen_id', $id)
            ->where('status_konfirmasi', 'Terkonfirmasi')
            ->count() : 0;
        $latest = $id ? DB::table('pengajuan')
            ->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->join('mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')
            ->whereNotNull('mata_kuliah.dosen_id')
            ->where('mata_kuliah.dosen_id', $id)
            ->select('pengajuan.*', 'mahasiswa.nama as nama_mahasiswa', 'mata_kuliah.nama as nama_matkul')
            ->latest('pengajuan.created_at')
            ->limit(5)
            ->get() : collect();

        return view('dosen.dashboard', compact('matkul', 'pending', 'asistenCount', 'latest'));
    }

    public function mataKuliah()
    {
        $dosenId = $this->dosenId();
        $items = $dosenId
            ? DB::table('mata_kuliah')->whereNotNull('dosen_id')->where('dosen_id', $dosenId)->orderBy('nama')->get()
            : collect();
        foreach ($items as $item) {
            $item->asisten = DB::table('pengajuan')
                ->join('mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')
                ->where('pengajuan.mata_kuliah_id', $item->id)
                ->where('pengajuan.status', 'Selesai')
                ->select('mahasiswa.nama', 'mahasiswa.nim')
                ->distinct()
                ->get();

            $item->konfirmasi = DB::table('konfirmasi_asisten')
                ->join('mahasiswa', 'mahasiswa.id', '=', 'konfirmasi_asisten.mahasiswa_id')
                ->where('konfirmasi_asisten.mata_kuliah_id', $item->id)
                ->where('konfirmasi_asisten.dosen_id', $dosenId)
                ->select('konfirmasi_asisten.*', 'mahasiswa.nama as nama_mahasiswa', 'mahasiswa.nim')
                ->orderByDesc('konfirmasi_asisten.created_at')
                ->get();
        }
        $mahasiswaList = DB::table('mahasiswa')->orderBy('nama')->get();

        return view('dosen.matakuliah', compact('items', 'mahasiswaList'));
    }

    public function storeAsisten(Request $request)
    {
        $dosenId = $this->dosenId();
        abort_unless($dosenId, 403);

        $data = $request->validate([
            'mata_kuliah_id' => ['required', 'exists:mata_kuliah,id'],
            'mahasiswa_id' => ['required', 'exists:mahasiswa,id'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'tahun_akademik' => ['required', 'string', 'max:20'],
            'status_konfirmasi' => ['required', Rule::in(['Menunggu', 'Terkonfirmasi', 'Ditolak'])],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $ownsCourse = DB::table('mata_kuliah')
            ->where('id', $data['mata_kuliah_id'])
            ->where('dosen_id', $dosenId)
            ->exists();
        abort_unless($ownsCourse, 403);

        DB::table('konfirmasi_asisten')->insert($data + [
            'dosen_id' => $dosenId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Konfirmasi asisten praktikum berhasil ditambahkan.');
    }

    public function updateAsisten(Request $request, $id)
    {
        $dosenId = $this->dosenId();
        $row = DB::table('konfirmasi_asisten')->where('id', $id)->where('dosen_id', $dosenId)->first();
        abort_unless($row, 403);

        $data = $request->validate([
            'status_konfirmasi' => ['required', Rule::in(['Menunggu', 'Terkonfirmasi', 'Ditolak'])],
            'semester' => ['nullable', 'integer', 'min:1', 'max:14'],
            'tahun_akademik' => ['nullable', 'string', 'max:20'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::table('konfirmasi_asisten')->where('id', $id)->update([
            'status_konfirmasi' => $data['status_konfirmasi'],
            'semester' => $data['semester'] ?? $row->semester,
            'tahun_akademik' => $data['tahun_akademik'] ?? $row->tahun_akademik,
            'catatan' => $data['catatan'] ?? null,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Konfirmasi asisten praktikum berhasil diperbarui.');
    }

    public function deleteAsisten($id)
    {
        $dosenId = $this->dosenId();
        $deleted = DB::table('konfirmasi_asisten')->where('id', $id)->where('dosen_id', $dosenId)->delete();
        abort_unless($deleted, 403);

        return back()->with('success', 'Data konfirmasi asisten praktikum berhasil dihapus.');
    }

    public function pengajuan()
    {
        $dosenId = $this->dosenId();
        $items = $dosenId ? DB::table('pengajuan')
            ->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->join('mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')
            ->whereNotNull('mata_kuliah.dosen_id')
            ->where('mata_kuliah.dosen_id', $dosenId)
            ->select('pengajuan.*', 'mahasiswa.nama as nama_mahasiswa', 'mahasiswa.nim', 'mata_kuliah.nama as nama_matkul')
            ->latest('pengajuan.created_at')
            ->get() : collect();

        $this->attachPengajuanRelations($items);

        return view('dosen.pengajuan', compact('items'));
    }

    public function verifikasi(Request $request, $id)
    {
        $data = $this->validateVerifikasiRequest($request, ['Proses', 'Selesai', 'Dibatalkan']);
        if (!$this->passesBerkasChecklist($request, $data['status'])) {
            return back()->withErrors(['status' => 'Centang seluruh berkas yang sudah sesuai sebelum menyelesaikan pengajuan.']);
        }

        $valid = DB::table('pengajuan')
            ->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->where('pengajuan.id', $id)
            ->where('mata_kuliah.dosen_id', $this->dosenId())
            ->exists();
        abort_unless($valid, 403);

        $payload = $this->buildVerifikasiPayload($request, $data, 'dosen');

        DB::transaction(function () use ($id, $payload) {
            $this->syncPengajuanFromVerifikasi((int) $id, $payload);
            DB::table('verifikasi_pengajuan')->insert($payload + [
                'pengajuan_id' => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Verifikasi berhasil disimpan.');
    }

    public function storeVerifikasi(Request $request, $id)
    {
        return $this->verifikasi($request, $id);
    }

    public function updateVerifikasi(Request $request, $id)
    {
        $verifikasi = DB::table('verifikasi_pengajuan')->where('id', $id)->first();
        abort_unless($verifikasi, 404);

        $valid = DB::table('pengajuan')
            ->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->where('pengajuan.id', $verifikasi->pengajuan_id)
            ->where('mata_kuliah.dosen_id', $this->dosenId())
            ->exists();
        abort_unless($valid && (int) $verifikasi->user_id === (int) auth()->id(), 403);

        $data = $this->validateVerifikasiRequest($request, ['Proses', 'Selesai', 'Dibatalkan']);
        if (!$this->passesBerkasChecklist($request, $data['status'])) {
            return back()->withErrors(['status' => 'Centang seluruh berkas yang sudah sesuai sebelum menyelesaikan pengajuan.']);
        }

        $payload = $this->buildVerifikasiPayload($request, $data, 'dosen');

        DB::transaction(function () use ($id, $verifikasi, $payload) {
            DB::table('verifikasi_pengajuan')->where('id', $id)->update([
                'status' => $payload['status'],
                'keterangan' => $payload['keterangan'],
                'tanggal_verifikasi' => $payload['tanggal_verifikasi'],
                'cek_jurnal' => $payload['cek_jurnal'],
                'cek_sk' => $payload['cek_sk'],
                'cek_foto' => $payload['cek_foto'],
                'updated_at' => now(),
            ]);

            $latest = DB::table('verifikasi_pengajuan')
                ->where('pengajuan_id', $verifikasi->pengajuan_id)
                ->orderByDesc('tanggal_verifikasi')
                ->orderByDesc('id')
                ->first();
            if ($latest) {
                $this->syncPengajuanFromVerifikasi((int) $verifikasi->pengajuan_id, (array) $latest);
            }
        });

        return back()->with('success', 'Catatan verifikasi berhasil diperbarui.');
    }

    public function deleteVerifikasi($id)
    {
        $verifikasi = DB::table('verifikasi_pengajuan')->where('id', $id)->first();
        abort_unless($verifikasi, 404);

        $valid = DB::table('pengajuan')
            ->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->where('pengajuan.id', $verifikasi->pengajuan_id)
            ->where('mata_kuliah.dosen_id', $this->dosenId())
            ->exists();
        abort_unless($valid && (int) $verifikasi->user_id === (int) auth()->id(), 403);

        DB::transaction(function () use ($id, $verifikasi) {
            DB::table('verifikasi_pengajuan')->where('id', $id)->delete();

            $latest = DB::table('verifikasi_pengajuan')
                ->where('pengajuan_id', $verifikasi->pengajuan_id)
                ->orderByDesc('tanggal_verifikasi')
                ->orderByDesc('id')
                ->first();
            if ($latest) {
                $this->syncPengajuanFromVerifikasi((int) $verifikasi->pengajuan_id, (array) $latest);
            }
        });

        return back()->with('success', 'Catatan verifikasi berhasil dihapus.');
    }
}
