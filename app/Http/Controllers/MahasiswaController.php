<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesVerifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    use ManagesVerifikasi;

    private function mahasiswaId(): ?int
    {
        $user = auth()->user();
        if (!$user) {
            return null;
        }

        $id = DB::table('mahasiswa')->where('user_id', $user->id)->value('id');
        if ($id) {
            return (int) $id;
        }

        return (int) DB::table('mahasiswa')->insertGetId([
            'user_id' => $user->id,
            'nim' => 'MHS-' . $user->id,
            'nama' => $user->name,
            'aktif' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function ownedPengajuan($id)
    {
        $pengajuan = DB::table('pengajuan')
            ->where('id', $id)
            ->where('mahasiswa_id', $this->mahasiswaId())
            ->first();
        abort_unless($pengajuan, 404);

        return $pengajuan;
    }

    public function index()
    {
        $items = DB::table('pengajuan')
            ->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->leftJoin('dosen', 'dosen.id', '=', 'mata_kuliah.dosen_id')
            ->where('pengajuan.mahasiswa_id', $this->mahasiswaId())
            ->select('pengajuan.*', 'mata_kuliah.nama as nama_matkul', 'mata_kuliah.kode as kode_matkul', 'dosen.nama as nama_dosen')
            ->latest('pengajuan.created_at')
            ->get();

        $this->attachPengajuanRelations($items);

        return view('mahasiswa.dashboard', compact('items'));
    }

    public function create()
    {
        $matkul = DB::table('mata_kuliah')->orderBy('nama')->get();

        return view('mahasiswa.pengajuan', compact('matkul'));
    }

    public function store(Request $r)
    {
        $mahasiswaId = $this->mahasiswaId();
        abort_unless($mahasiswaId, 403, 'Profil mahasiswa belum terhubung.');

        $data = $r->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'jenis_pengajuan' => ['nullable', Rule::in(['Individu', 'Kelompok'])],
            'semester' => 'required|integer|min:1|max:14',
            'tahun_akademik' => 'required|string|max:20',
            'jurnal' => 'required|file|mimes:pdf|max:10240',
            'sk' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'foto' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'catatan' => 'nullable|string|max:2000',
            'anggota_nim' => 'nullable|array',
            'anggota_nim.*' => 'nullable|string|max:30',
            'anggota_nama' => 'nullable|array',
            'anggota_nama.*' => 'nullable|string|max:255',
        ]);

        $jenis = $data['jenis_pengajuan'] ?? 'Individu';

        DB::transaction(function () use ($r, $data, $mahasiswaId, $jenis) {
            $id = DB::table('pengajuan')->insertGetId([
                'mahasiswa_id' => $mahasiswaId,
                'jenis_pengajuan' => $jenis,
                'mata_kuliah_id' => $data['mata_kuliah_id'],
                'semester' => $data['semester'],
                'tahun_akademik' => $data['tahun_akademik'],
                'tanggal_pengajuan' => now()->toDateString(),
                'status' => 'Belum diproses',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('pengajuan')->where('id', $id)->update([
                'kode_pengajuan' => sprintf('SIP-%s-%04d', date('Y'), $id),
            ]);

            if ($jenis === 'Kelompok' && !empty($data['anggota_nama'])) {
                foreach ($data['anggota_nama'] as $idx => $namaAnggota) {
                    $namaAnggota = trim((string) $namaAnggota);
                    $nimAnggota = trim((string) ($data['anggota_nim'][$idx] ?? ''));
                    if ($namaAnggota !== '' && $nimAnggota !== '') {
                        DB::table('anggota_pengajuan')->insert([
                            'pengajuan_id' => $id,
                            'nim' => $nimAnggota,
                            'nama' => $namaAnggota,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            foreach (['jurnal' => 'Jurnal harian', 'sk' => 'SK', 'foto' => 'Sertifikat fakultas'] as $key => $label) {
                $path = $r->file($key)->store('pengajuan', 'public');
                DB::table('berkas_pengajuan')->insert([
                    'pengajuan_id' => $id,
                    'jenis' => $label,
                    'file_path' => $path,
                    'catatan' => $key === 'foto' ? ($data['catatan'] ?? null) : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()->route('mahasiswa.dashboard')->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function edit($id)
    {
        $pengajuan = $this->ownedPengajuan($id);
        $matkul = DB::table('mata_kuliah')->orderBy('nama')->get();
        $anggota = DB::table('anggota_pengajuan')->where('pengajuan_id', $id)->orderBy('id')->get();
        $berkas = DB::table('berkas_pengajuan')->where('pengajuan_id', $id)->orderBy('id')->get();

        return view('mahasiswa.pengajuan-edit', compact('pengajuan', 'matkul', 'anggota', 'berkas'));
    }

    public function update(Request $request, $id)
    {
        $pengajuan = $this->ownedPengajuan($id);
        if (!in_array($pengajuan->status, ['Belum diproses', 'Dibatalkan'], true)) {
            return back()->withErrors(['status' => 'Pengajuan yang sedang diproses atau sudah selesai tidak dapat diubah.']);
        }

        $data = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'jenis_pengajuan' => ['required', Rule::in(['Individu', 'Kelompok'])],
            'semester' => 'required|integer|min:1|max:14',
            'tahun_akademik' => 'required|string|max:20',
        ]);

        DB::table('pengajuan')->where('id', $id)->update([
            'mata_kuliah_id' => $data['mata_kuliah_id'],
            'jenis_pengajuan' => $data['jenis_pengajuan'],
            'semester' => $data['semester'],
            'tahun_akademik' => $data['tahun_akademik'],
            'status' => 'Belum diproses',
            'updated_at' => now(),
        ]);

        return redirect()->route('mahasiswa.pengajuan.edit', $id)->with('success', 'Data pengajuan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pengajuan = $this->ownedPengajuan($id);
        if (!in_array($pengajuan->status, ['Belum diproses', 'Dibatalkan'], true)) {
            return back()->withErrors(['status' => 'Hanya pengajuan berstatus Belum diproses atau Dibatalkan yang dapat dihapus.']);
        }

        $files = DB::table('berkas_pengajuan')->where('pengajuan_id', $id)->pluck('file_path');
        foreach ($files as $path) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        DB::table('pengajuan')->where('id', $id)->delete();

        return redirect()->route('mahasiswa.dashboard')->with('success', 'Pengajuan berhasil dihapus.');
    }

    public function storeAnggota(Request $request, $id)
    {
        $this->ownedPengajuan($id);
        $data = $request->validate([
            'nim' => 'required|string|max:30',
            'nama' => 'required|string|max:255',
        ]);

        DB::table('anggota_pengajuan')->insert($data + [
            'pengajuan_id' => $id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('pengajuan')->where('id', $id)->update(['jenis_pengajuan' => 'Kelompok', 'updated_at' => now()]);

        return back()->with('success', 'Anggota kelompok berhasil ditambahkan.');
    }

    public function updateAnggota(Request $request, $id)
    {
        $anggota = DB::table('anggota_pengajuan')->where('id', $id)->first();
        abort_unless($anggota, 404);
        $this->ownedPengajuan($anggota->pengajuan_id);

        $data = $request->validate([
            'nim' => 'required|string|max:30',
            'nama' => 'required|string|max:255',
        ]);

        DB::table('anggota_pengajuan')->where('id', $id)->update($data + ['updated_at' => now()]);

        return back()->with('success', 'Data anggota kelompok berhasil diperbarui.');
    }

    public function deleteAnggota($id)
    {
        $anggota = DB::table('anggota_pengajuan')->where('id', $id)->first();
        abort_unless($anggota, 404);
        $this->ownedPengajuan($anggota->pengajuan_id);

        DB::table('anggota_pengajuan')->where('id', $id)->delete();

        return back()->with('success', 'Anggota kelompok berhasil dihapus.');
    }

    public function berkas($id)
    {
        $pengajuan = DB::table('pengajuan')
            ->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->where('pengajuan.id', $id)
            ->where('pengajuan.mahasiswa_id', $this->mahasiswaId())
            ->select('pengajuan.*', 'mata_kuliah.nama as nama_matkul')
            ->first();
        abort_unless($pengajuan, 404);

        $berkas = DB::table('berkas_pengajuan')->where('pengajuan_id', $id)->orderBy('id')->get();

        return view('mahasiswa.berkas', compact('pengajuan', 'berkas'));
    }

    public function storeBerkas(Request $request, $id)
    {
        $this->ownedPengajuan($id);
        $data = $request->validate([
            'jenis' => ['required', Rule::in(['Jurnal harian', 'SK', 'Foto bukti', 'Sertifikat fakultas'])],
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'catatan' => 'nullable|string|max:2000',
        ]);

        $path = $request->file('file')->store('pengajuan', 'public');
        DB::table('berkas_pengajuan')->insert([
            'pengajuan_id' => $id,
            'jenis' => $data['jenis'],
            'file_path' => $path,
            'catatan' => $data['catatan'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Berkas persyaratan berhasil ditambahkan.');
    }

    public function updateBerkas(Request $request, $id)
    {
        $berkas = DB::table('berkas_pengajuan')->where('id', $id)->first();
        abort_unless($berkas, 404);
        $this->ownedPengajuan($berkas->pengajuan_id);

        $data = $request->validate([
            'jenis' => ['required', Rule::in(['Jurnal harian', 'SK', 'Foto bukti', 'Sertifikat fakultas'])],
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'catatan' => 'nullable|string|max:2000',
        ]);

        $path = $berkas->file_path;
        if ($request->hasFile('file')) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            $path = $request->file('file')->store('pengajuan', 'public');
        }

        DB::table('berkas_pengajuan')->where('id', $id)->update([
            'jenis' => $data['jenis'],
            'file_path' => $path,
            'catatan' => $data['catatan'] ?? null,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Berkas persyaratan berhasil diperbarui.');
    }

    public function deleteBerkas($id)
    {
        $berkas = DB::table('berkas_pengajuan')->where('id', $id)->first();
        abort_unless($berkas, 404);
        $this->ownedPengajuan($berkas->pengajuan_id);

        if ($berkas->file_path && Storage::disk('public')->exists($berkas->file_path)) {
            Storage::disk('public')->delete($berkas->file_path);
        }

        DB::table('berkas_pengajuan')->where('id', $id)->delete();

        return back()->with('success', 'Berkas persyaratan berhasil dihapus.');
    }

    public function profil()
    {
        $profile = DB::table('mahasiswa')->where('user_id', auth()->id())->first();

        return view('mahasiswa.profil', compact('profile'));
    }

    public function updateProfil(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:50',
            'alamat' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:4',
        ]);

        DB::transaction(function () use ($data) {
            $userUpdate = ['name' => $data['nama'], 'updated_at' => now()];
            if (!empty($data['password'])) {
                $userUpdate['password'] = Hash::make($data['password']);
            }
            DB::table('users')->where('id', Auth::id())->update($userUpdate);

            DB::table('mahasiswa')->where('user_id', Auth::id())->update([
                'nama' => $data['nama'],
                'kelas' => $data['kelas'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Profil mahasiswa berhasil diperbarui.');
    }
}
