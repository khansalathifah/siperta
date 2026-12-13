<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesVerifikasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    use ManagesVerifikasi;

    private function pengajuanQuery()
    {
        return DB::table('pengajuan')
            ->join('mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')
            ->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->leftJoin('dosen', 'dosen.id', '=', 'mata_kuliah.dosen_id')
            ->select(
                'pengajuan.*',
                'mahasiswa.nama as nama_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.prodi',
                'mata_kuliah.nama as nama_matkul',
                'mata_kuliah.kode as kode_matkul',
                'dosen.nama as nama_dosen'
            );
    }

    private function masterConfig(): array
    {
        return [
            'mahasiswa' => ['table' => 'mahasiswa', 'fields' => ['nim', 'nama', 'prodi', 'kelas', 'angkatan', 'alamat', 'aktif']],
            'dosen' => ['table' => 'dosen', 'fields' => ['nip', 'nama', 'jabatan', 'riwayat_pendidikan']],
            'admin' => ['table' => 'admin', 'fields' => ['nip', 'nama']],
            'matakuliah' => ['table' => 'mata_kuliah', 'fields' => ['kode', 'nama', 'sks', 'semester', 'dosen_id']],
        ];
    }

    private function matchesRoleDomain(string $jenis, string $email): bool
    {
        $prefix = ['admin' => 'admin', 'dosen' => 'dosen', 'mahasiswa' => 'student'][$jenis] ?? null;
        if (!$prefix) {
            return false;
        }
        $domain = substr(strrchr(strtolower($email), '@') ?: '', 1);

        return str_starts_with($domain, $prefix);
    }

    public function index()
    {
        return view('admin.dashboard', [
            'total' => DB::table('pengajuan')->count(),
            'proses' => DB::table('pengajuan')->where('status', 'Proses')->count(),
            'selesai' => DB::table('pengajuan')->where('status', 'Selesai')->count(),
            'mahasiswa' => DB::table('mahasiswa')->count(),
            'dosen' => DB::table('dosen')->count(),
            'matkul' => DB::table('mata_kuliah')->count(),
            'latest' => $this->pengajuanQuery()->latest('pengajuan.created_at')->limit(6)->get(),
        ]);
    }

    public function pengajuan(Request $request)
    {
        $query = $this->pengajuanQuery();
        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('pengajuan.kode_pengajuan', 'like', "%{$search}%")
                    ->orWhere('mahasiswa.nama', 'like', "%{$search}%")
                    ->orWhere('mahasiswa.nim', 'like', "%{$search}%")
                    ->orWhere('mata_kuliah.nama', 'like', "%{$search}%");
            });
        }
        if ($status = $request->query('status')) {
            $query->where('pengajuan.status', $status);
        }

        $items = $this->attachPengajuanRelations($query->latest('pengajuan.created_at')->get());
        $mahasiswaList = DB::table('mahasiswa')->orderBy('nama')->get();
        $matkulList = DB::table('mata_kuliah')->orderBy('nama')->get();
        $mode = 'pengajuan';

        return view('shared.pengajuan-admin', compact('items', 'mahasiswaList', 'matkulList', 'mode'));
    }

    public function riwayat(Request $request)
    {
        $query = $this->pengajuanQuery()->whereIn('pengajuan.status', ['Selesai', 'Dibatalkan']);
        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('pengajuan.kode_pengajuan', 'like', "%{$search}%")
                    ->orWhere('mahasiswa.nama', 'like', "%{$search}%")
                    ->orWhere('mahasiswa.nim', 'like', "%{$search}%")
                    ->orWhere('mata_kuliah.nama', 'like', "%{$search}%");
            });
        }

        $items = $this->attachPengajuanRelations($query->latest('pengajuan.updated_at')->get());
        $mahasiswaList = collect();
        $matkulList = collect();
        $mode = 'riwayat';

        return view('shared.pengajuan-admin', compact('items', 'mahasiswaList', 'matkulList', 'mode'));
    }

    public function storePengajuan(Request $request)
    {
        $data = $request->validate([
            'mahasiswa_id' => ['required', 'exists:mahasiswa,id'],
            'mata_kuliah_id' => ['required', 'exists:mata_kuliah,id'],
            'jenis_pengajuan' => ['required', Rule::in(['Individu', 'Kelompok'])],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'tahun_akademik' => ['required', 'string', 'max:20'],
            'tanggal_pengajuan' => ['nullable', 'date'],
        ]);

        DB::transaction(function () use ($data) {
            $id = DB::table('pengajuan')->insertGetId([
                'mahasiswa_id' => $data['mahasiswa_id'],
                'jenis_pengajuan' => $data['jenis_pengajuan'],
                'mata_kuliah_id' => $data['mata_kuliah_id'],
                'semester' => $data['semester'],
                'tahun_akademik' => $data['tahun_akademik'],
                'tanggal_pengajuan' => $data['tanggal_pengajuan'] ?? now()->toDateString(),
                'status' => 'Belum diproses',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('pengajuan')->where('id', $id)->update([
                'kode_pengajuan' => sprintf('SIP-%s-%04d', date('Y'), $id),
            ]);
        });

        return back()->with('success', 'Data pengajuan berhasil ditambahkan.');
    }

    public function updatePengajuan(Request $request, $id)
    {
        $pengajuan = DB::table('pengajuan')->where('id', $id)->first();
        abort_unless($pengajuan, 404);

        $data = $this->validateVerifikasiRequest($request, ['Belum diproses', 'Proses', 'Selesai', 'Dibatalkan']);
        if (!$this->passesBerkasChecklist($request, $data['status'])) {
            return back()->withErrors(['status' => 'Semua berkas harus dicek sesuai sebelum status diubah menjadi Selesai.']);
        }

        $payload = $this->buildVerifikasiPayload($request, $data, 'admin');

        DB::transaction(function () use ($id, $payload) {
            $this->syncPengajuanFromVerifikasi((int) $id, $payload);
            DB::table('verifikasi_pengajuan')->insert($payload + [
                'pengajuan_id' => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Verifikasi pengajuan berhasil diperbarui.');
    }

    public function deletePengajuan($id)
    {
        $pengajuan = DB::table('pengajuan')->where('id', $id)->first();
        abort_unless($pengajuan, 404);

        $files = DB::table('berkas_pengajuan')->where('pengajuan_id', $id)->pluck('file_path');
        foreach ($files as $path) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        DB::table('pengajuan')->where('id', $id)->delete();

        return back()->with('success', 'Data pengajuan berhasil dihapus.');
    }

    public function storeVerifikasi(Request $request, $id)
    {
        return $this->updatePengajuan($request, $id);
    }

    public function updateVerifikasi(Request $request, $id)
    {
        $verifikasi = DB::table('verifikasi_pengajuan')->where('id', $id)->first();
        abort_unless($verifikasi, 404);

        $data = $this->validateVerifikasiRequest($request, ['Belum diproses', 'Proses', 'Selesai', 'Dibatalkan']);
        if (!$this->passesBerkasChecklist($request, $data['status'])) {
            return back()->withErrors(['status' => 'Semua berkas harus dicek sesuai sebelum status diubah menjadi Selesai.']);
        }

        $payload = $this->buildVerifikasiPayload($request, $data, $verifikasi->peran_verifikator);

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

        return back()->with('success', 'Data verifikasi berhasil diperbarui.');
    }

    public function deleteVerifikasi($id)
    {
        $verifikasi = DB::table('verifikasi_pengajuan')->where('id', $id)->first();
        abort_unless($verifikasi, 404);

        DB::transaction(function () use ($id, $verifikasi) {
            DB::table('verifikasi_pengajuan')->where('id', $id)->delete();

            $latest = DB::table('verifikasi_pengajuan')
                ->where('pengajuan_id', $verifikasi->pengajuan_id)
                ->orderByDesc('tanggal_verifikasi')
                ->orderByDesc('id')
                ->first();

            if ($latest) {
                $this->syncPengajuanFromVerifikasi((int) $verifikasi->pengajuan_id, (array) $latest);
            } else {
                DB::table('pengajuan')->where('id', $verifikasi->pengajuan_id)->update([
                    'status' => 'Belum diproses',
                    'feedback' => null,
                    'cek_jurnal' => false,
                    'cek_sk' => false,
                    'cek_foto' => false,
                    'tanggal_verifikasi' => null,
                    'updated_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'Catatan verifikasi berhasil dihapus.');
    }

    public function data(Request $request, $jenis)
    {
        $map = $this->masterConfig();
        abort_unless(isset($map[$jenis]), 404);
        $cfg = $map[$jenis];
        $table = $cfg['table'];
        $search = trim((string) $request->query('q', ''));

        if ($jenis === 'matakuliah') {
            $query = DB::table($table)->leftJoin('dosen', 'dosen.id', '=', $table . '.dosen_id')
                ->select($table . '.*', 'dosen.nama as nama_dosen');
            if ($search !== '') {
                $query->where(function ($q) use ($table, $search) {
                    $q->where($table . '.kode', 'like', "%{$search}%")
                        ->orWhere($table . '.nama', 'like', "%{$search}%")
                        ->orWhere('dosen.nama', 'like', "%{$search}%");
                });
            }
            $items = $query->orderBy($table . '.nama')->get();
        } else {
            $query = DB::table($table)
                ->leftJoin('users', $table . '.user_id', '=', 'users.id')
                ->select($table . '.*', 'users.email');
            if ($search !== '') {
                $query->where(function ($q) use ($table, $search, $jenis) {
                    $q->where($table . '.nama', 'like', "%{$search}%")
                        ->orWhere('users.email', 'like', "%{$search}%");
                    if ($jenis === 'mahasiswa') {
                        $q->orWhere($table . '.nim', 'like', "%{$search}%")
                            ->orWhere($table . '.prodi', 'like', "%{$search}%");
                    } else {
                        $q->orWhere($table . '.nip', 'like', "%{$search}%");
                    }
                });
            }
            $items = $query->orderBy($table . '.nama')->get();
        }

        $dosen = DB::table('dosen')->orderBy('nama')->get();

        return view('admin.data', ['jenis' => $jenis, 'cfg' => $cfg, 'items' => $items, 'dosen' => $dosen]);
    }

    public function storeData(Request $request, $jenis)
    {
        $rules = [
            'mahasiswa' => ['nim' => 'required|string|max:30|unique:mahasiswa,nim', 'nama' => 'required|string|max:255', 'prodi' => 'nullable|string|max:255', 'kelas' => 'nullable|string|max:50', 'angkatan' => 'nullable|string|max:10', 'alamat' => 'nullable|string|max:255', 'aktif' => 'nullable|boolean', 'email' => 'required|email|unique:users,email', 'password' => 'required|string|min:4'],
            'dosen' => ['nip' => 'required|string|max:30|unique:dosen,nip', 'nama' => 'required|string|max:255', 'jabatan' => 'nullable|string|max:100', 'riwayat_pendidikan' => 'nullable|string|max:255', 'email' => 'required|email|unique:users,email', 'password' => 'required|string|min:4'],
            'admin' => ['nip' => 'required|string|max:30|unique:admin,nip', 'nama' => 'required|string|max:255', 'email' => 'required|email|unique:users,email', 'password' => 'required|string|min:4'],
            'matakuliah' => ['kode' => 'required|string|max:20|unique:mata_kuliah,kode', 'nama' => 'required|string|max:255', 'sks' => 'nullable|integer|min:1|max:8', 'semester' => 'required|integer|min:1|max:14', 'dosen_id' => 'nullable|exists:dosen,id'],
        ];
        abort_unless(isset($rules[$jenis]), 404);
        $data = $request->validate($rules[$jenis]);

        if ($jenis !== 'matakuliah' && !$this->matchesRoleDomain($jenis, $data['email'])) {
            $expected = ['admin' => '@admin', 'dosen' => '@dosen', 'mahasiswa' => '@student'][$jenis];

            return back()->withErrors(['email' => "Email untuk {$jenis} harus menggunakan domain {$expected}..."])->withInput();
        }

        DB::transaction(function () use ($jenis, $data) {
            if ($jenis === 'matakuliah') {
                DB::table('mata_kuliah')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

                return;
            }
            $email = strtolower(trim($data['email']));
            $user = User::create([
                'name' => $data['nama'],
                'email' => $email,
                'password' => Hash::make($data['password']),
            ]);
            $table = $jenis;
            unset($data['email'], $data['password']);
            $data['user_id'] = $user->id;
            if ($jenis === 'mahasiswa') {
                $data['aktif'] = array_key_exists('aktif', $data) ? (bool) $data['aktif'] : true;
            }
            DB::table($table)->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        });

        return back()->with('success', 'Data berhasil ditambahkan.');
    }

    public function editData($jenis, $id)
    {
        $map = $this->masterConfig();
        abort_unless(isset($map[$jenis]), 404);
        $cfg = $map[$jenis];

        $item = DB::table($cfg['table'])->where('id', $id)->first();
        abort_unless($item, 404);

        $user = $jenis !== 'matakuliah' && $item->user_id
            ? DB::table('users')->where('id', $item->user_id)->first()
            : null;
        $dosen = DB::table('dosen')->orderBy('nama')->get();

        return view('admin.edit', compact('jenis', 'cfg', 'item', 'user', 'dosen'));
    }

    public function updateData(Request $request, $jenis, $id)
    {
        $map = $this->masterConfig();
        abort_unless(isset($map[$jenis]), 404);
        $table = $map[$jenis]['table'];

        $item = DB::table($table)->where('id', $id)->first();
        abort_unless($item, 404);

        $userId = $item->user_id ?? null;

        $rules = [
            'mahasiswa' => [
                'nim' => ['required', 'string', 'max:30', Rule::unique('mahasiswa', 'nim')->ignore($id)],
                'nama' => 'required|string|max:255',
                'prodi' => 'nullable|string|max:255',
                'kelas' => 'nullable|string|max:50',
                'angkatan' => 'nullable|string|max:10',
                'alamat' => 'nullable|string|max:255',
                'aktif' => 'required|boolean',
                'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
                'password' => 'nullable|string|min:4',
            ],
            'dosen' => [
                'nip' => ['required', 'string', 'max:30', Rule::unique('dosen', 'nip')->ignore($id)],
                'nama' => 'required|string|max:255',
                'jabatan' => 'nullable|string|max:100',
                'riwayat_pendidikan' => 'nullable|string|max:255',
                'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
                'password' => 'nullable|string|min:4',
            ],
            'admin' => [
                'nip' => ['required', 'string', 'max:30', Rule::unique('admin', 'nip')->ignore($id)],
                'nama' => 'required|string|max:255',
                'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
                'password' => 'nullable|string|min:4',
            ],
            'matakuliah' => [
                'kode' => ['required', 'string', 'max:20', Rule::unique('mata_kuliah', 'kode')->ignore($id)],
                'nama' => 'required|string|max:255',
                'sks' => 'nullable|integer|min:1|max:8',
                'semester' => 'required|integer|min:1|max:14',
                'dosen_id' => 'nullable|exists:dosen,id',
            ],
        ];

        $data = $request->validate($rules[$jenis]);

        if ($jenis !== 'matakuliah' && !$this->matchesRoleDomain($jenis, $data['email'])) {
            $expected = ['admin' => '@admin', 'dosen' => '@dosen', 'mahasiswa' => '@student'][$jenis];

            return back()->withErrors(['email' => "Email untuk {$jenis} harus menggunakan domain {$expected}..."])->withInput();
        }

        DB::transaction(function () use ($jenis, $table, $id, $item, $data) {
            if ($jenis === 'matakuliah') {
                DB::table($table)->where('id', $id)->update([
                    'kode' => $data['kode'],
                    'nama' => $data['nama'],
                    'sks' => $data['sks'] ?? null,
                    'semester' => $data['semester'],
                    'dosen_id' => $data['dosen_id'] ?? null,
                    'updated_at' => now(),
                ]);

                return;
            }

            $userData = [
                'name' => $data['nama'],
                'email' => strtolower(trim($data['email'])),
                'updated_at' => now(),
            ];
            if (!empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }
            if ($item->user_id) {
                DB::table('users')->where('id', $item->user_id)->update($userData);
            }

            unset($data['email'], $data['password']);
            DB::table($table)->where('id', $id)->update($data + ['updated_at' => now()]);
        });

        return redirect()->route('admin.data', $jenis)->with('success', 'Data berhasil diperbarui.');
    }

    public function deleteData($jenis, $id)
    {
        $map = $this->masterConfig();
        abort_unless(isset($map[$jenis]), 404);
        $table = $map[$jenis]['table'];

        $item = DB::table($table)->where('id', $id)->first();
        abort_unless($item, 404);

        if ($jenis !== 'matakuliah' && isset($item->user_id) && (int) $item->user_id === (int) auth()->id()) {
            return back()->withErrors(['delete' => 'Tidak dapat menghapus akun yang sedang digunakan.']);
        }

        DB::transaction(function () use ($jenis, $table, $id, $item) {
            DB::table($table)->where('id', $id)->delete();
            if ($jenis !== 'matakuliah' && !empty($item->user_id)) {
                DB::table('users')->where('id', $item->user_id)->delete();
            }
        });

        return back()->with('success', 'Data berhasil dihapus.');
    }

    public function guest(Request $request)
    {
        $query = $this->pengajuanQuery();
        $search = trim((string) $request->query('kode', $request->query('q', '')));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('pengajuan.kode_pengajuan', 'like', "%{$search}%")
                    ->orWhere('mahasiswa.nama', 'like', "%{$search}%")
                    ->orWhere('mahasiswa.nim', 'like', "%{$search}%")
                    ->orWhere('mata_kuliah.nama', 'like', "%{$search}%");
            });
        }

        $items = $query->latest('pengajuan.created_at')->get();
        $stats = [
            'total' => DB::table('pengajuan')->count(),
            'proses' => DB::table('pengajuan')->where('status', 'Proses')->count(),
            'selesai' => DB::table('pengajuan')->where('status', 'Selesai')->count(),
        ];

        return view('guest.dashboard', compact('items', 'stats', 'search'));
    }
}
