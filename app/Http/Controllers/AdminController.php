<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private function pengajuanQuery()
    {
        return DB::table('pengajuan')
            ->join('mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')
            ->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->leftJoin('dosen', 'dosen.id', '=', 'mata_kuliah.dosen_id')
            ->select('pengajuan.*', 'mahasiswa.nama as nama_mahasiswa', 'mahasiswa.nim',
                'mahasiswa.prodi', 'mata_kuliah.nama as nama_matkul', 'dosen.nama as nama_dosen');
    }

    public function index()
    {
        return view('admin.dashboard', [
            'total' => DB::table('pengajuan')->count(),
            'proses' => DB::table('pengajuan')->where('status', 'Proses')->count(),
            'selesai' => DB::table('pengajuan')->where('status', 'Selesai')->count(),
            'mahasiswa' => DB::table('mahasiswa')->count(),
            'latest' => $this->pengajuanQuery()->latest('pengajuan.created_at')->limit(6)->get(),
        ]);
    }

    public function pengajuan()
    {
        $items = $this->pengajuanQuery()->latest('pengajuan.created_at')->get();
        foreach ($items as $item) {
            $item->berkas = DB::table('berkas_pengajuan')->where('pengajuan_id', $item->id)->get();
        }
        return view('shared.pengajuan-admin', compact('items'));
    }

    public function updatePengajuan(Request $request, $id)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['Belum diproses', 'Proses', 'Selesai', 'Dibatalkan'])],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);
        if ($data['status'] === 'Selesai' && !($request->boolean('cek_jurnal') && $request->boolean('cek_sk') && $request->boolean('cek_foto'))) {
            return back()->withErrors(['status' => 'Semua berkas harus dicek sesuai sebelum status diubah menjadi Selesai.']);
        }
        DB::table('pengajuan')->where('id', $id)->update([
            'status' => $data['status'], 'feedback' => $data['feedback'] ?? null,
            'cek_jurnal' => $request->boolean('cek_jurnal'),
            'cek_sk' => $request->boolean('cek_sk'),
            'cek_foto' => $request->boolean('cek_foto'), 'updated_at' => now(),
        ]);
        return back()->with('success', 'Verifikasi pengajuan berhasil diperbarui.');
    }

    public function data($jenis)
    {
        $map = [
            'mahasiswa' => ['table' => 'mahasiswa', 'fields' => ['nim', 'nama', 'prodi', 'kelas', 'angkatan', 'alamat', 'aktif']],
            'dosen' => ['table' => 'dosen', 'fields' => ['nip', 'nama', 'jabatan', 'riwayat_pendidikan']],
            'admin' => ['table' => 'admin', 'fields' => ['nip', 'nama']],
            'matakuliah' => ['table' => 'mata_kuliah', 'fields' => ['kode', 'nama', 'dosen_id']],
        ];
        abort_unless(isset($map[$jenis]), 404);
        $cfg = $map[$jenis];
        if ($jenis === 'mahasiswa') {
            $items = DB::table($cfg['table'])
                ->leftJoin('users', $cfg['table'].'.user_id', '=', 'users.id')
                ->select($cfg['table'].'.*', 'users.email')
                ->get();
        } else {
            $items = DB::table($cfg['table'])
                ->select($cfg['table'].'.*', DB::raw('NULL as email'))
                ->get();
}        $dosen = DB::table('dosen')->orderBy('nama')->get();
        return view('admin.data', ['jenis' => $jenis, 'cfg' => $cfg, 'items' => $items, 'dosen' => $dosen]);
    }

    public function storeData(Request $request, $jenis)
    {
        $rules = [
            'mahasiswa' => ['nim'=>'required|string|max:30|unique:mahasiswa,nim', 'nama'=>'required|string|max:255', 'prodi'=>'nullable|string|max:255', 'kelas'=>'nullable|string|max:50', 'angkatan'=>'nullable|string|max:10', 'alamat'=>'nullable|string|max:255', 'email'=>'required|email|unique:users,email', 'password'=>'required|string|min:4'],
            'dosen' => ['nip'=>'required|string|max:30|unique:dosen,nip', 'nama'=>'required|string|max:255', 'jabatan'=>'nullable|string|max:100', 'riwayat_pendidikan'=>'nullable|string|max:255', 'email'=>'required|email|unique:users,email', 'password'=>'required|string|min:4'],
            'admin' => ['nip'=>'required|string|max:30|unique:admin,nip', 'nama'=>'required|string|max:255', 'email'=>'required|email|unique:users,email', 'password'=>'required|string|min:4'],
            'matakuliah' => ['kode'=>'required|string|max:20|unique:mata_kuliah,kode', 'nama'=>'required|string|max:255', 'dosen_id'=>'nullable|exists:dosen,id'],
        ];
        abort_unless(isset($rules[$jenis]), 404);
        $data = $request->validate($rules[$jenis]);
        DB::transaction(function () use ($jenis, $data) {
            if ($jenis === 'matakuliah') {
                DB::table('mata_kuliah')->insert($data + ['created_at'=>now(), 'updated_at'=>now()]);
                return;
            }
            $roleDomain = ['admin'=>'admin.siperta.id', 'dosen'=>'dosen.siperta.id', 'mahasiswa'=>'student.siperta.id'][$jenis];
            $email = strtolower($data['email']);
            $domain = substr(strrchr($email, '@'), 1);
            abort_unless(str_starts_with($domain, explode('.', $roleDomain)[0]), 422, 'Domain email tidak sesuai dengan role akun.');
            $user = User::create(['name'=>$data['nama'], 'email'=>$email, 'password'=>Hash::make($data['password'])]);
            $table = $jenis;
            unset($data['email'], $data['password']);
            $data['user_id'] = $user->id;
            if ($jenis === 'mahasiswa') $data['aktif'] = true;
            DB::table($table)->insert($data + ['created_at'=>now(), 'updated_at'=>now()]);
        });
        return back()->with('success', 'Data dan akun berhasil ditambahkan.');
    }

    public function editData($jenis, $id)
{
    $map = [
        'mahasiswa' => ['table' => 'mahasiswa', 'fields' => ['nim', 'nama', 'prodi', 'kelas', 'angkatan', 'alamat', 'aktif']],
        'dosen' => ['table' => 'dosen', 'fields' => ['nip', 'nama', 'jabatan', 'riwayat_pendidikan']],
        'admin' => ['table' => 'admin', 'fields' => ['nip', 'nama']],
        'matakuliah' => ['table' => 'mata_kuliah', 'fields' => ['kode', 'nama', 'dosen_id']],
    ];

    abort_unless(isset($map[$jenis]), 404);

    $cfg = $map[$jenis];

    $item = DB::table($cfg['table'])->where('id', $id)->first();

    abort_unless($item, 404);

    $user = null;

    if ($jenis !== 'matakuliah') {
        $user = DB::table('users')->where('id', $item->user_id)->first();
    }

    $dosen = DB::table('dosen')->orderBy('nama')->get();

    return view('admin.edit', compact('jenis', 'cfg', 'item', 'user', 'dosen'));
}

public function updateData(Request $request, $jenis, $id)
{
    $map = [
        'mahasiswa' => ['table' => 'mahasiswa'],
        'dosen' => ['table' => 'dosen'],
        'admin' => ['table' => 'admin'],
        'matakuliah' => ['table' => 'mata_kuliah'],
    ];

    abort_unless(isset($map[$jenis]), 404);

    $table = $map[$jenis]['table'];

    $item = DB::table($table)->where('id', $id)->first();

    abort_unless($item, 404);

    $rules = [
        'mahasiswa' => [
            'nim' => ['required', 'string', 'max:30', Rule::unique('mahasiswa', 'nim')->ignore($id)],
            'nama' => 'required|string|max:255',
            'prodi' => 'nullable|string|max:255',
            'kelas' => 'nullable|string|max:50',
            'angkatan' => 'nullable|string|max:10',
            'alamat' => 'nullable|string|max:255',
            'aktif' => 'required|boolean',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($item->user_id)],
            'password' => 'nullable|string|min:4',
        ],
        'dosen' => [
            'nip' => ['required', 'string', 'max:30', Rule::unique('dosen', 'nip')->ignore($id)],
            'nama' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:100',
            'riwayat_pendidikan' => 'nullable|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($item->user_id)],
            'password' => 'nullable|string|min:4',
        ],
        'admin' => [
            'nip' => ['required', 'string', 'max:30', Rule::unique('admin', 'nip')->ignore($id)],
            'nama' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($item->user_id)],
            'password' => 'nullable|string|min:4',
        ],
        'matakuliah' => [
            'kode' => ['required', 'string', 'max:20', Rule::unique('mata_kuliah', 'kode')->ignore($id)],
            'nama' => 'required|string|max:255',
            'dosen_id' => 'nullable|exists:dosen,id',
        ],
    ];

    $data = $request->validate($rules[$jenis]);

    DB::transaction(function () use ($jenis, $table, $id, $item, $data) {

        if ($jenis === 'matakuliah') {
            DB::table($table)->where('id', $id)->update([
                'kode' => $data['kode'],
                'nama' => $data['nama'],
                'dosen_id' => $data['dosen_id'] ?? null,
                'updated_at' => now(),
            ]);

            return;
        }

        $userData = [
            'name' => $data['nama'],
            'email' => strtolower($data['email']),
            'updated_at' => now(),
        ];

        if (!empty($data['password'])) {
            $userData['password'] = Hash::make($data['password']);
        }

        DB::table('users')->where('id', $item->user_id)->update($userData);

        unset($data['email'], $data['password']);

        DB::table($table)->where('id', $id)->update(
            $data + ['updated_at' => now()]
        );
    });

    return redirect()
        ->route('admin.data', $jenis)
        ->with('success', 'Data berhasil diperbarui.');
}

    public function deleteData($jenis, $id)
    {
        $tables = ['mahasiswa'=>'mahasiswa', 'dosen'=>'dosen', 'admin'=>'admin', 'matakuliah'=>'mata_kuliah'];
        abort_unless(isset($tables[$jenis]), 404);
        DB::table($tables[$jenis])->where('id', $id)->delete();
        return back()->with('success', 'Data berhasil dihapus.');
    }

    public function guest()
    {
        $items = $this->pengajuanQuery()->latest('pengajuan.created_at')->get();
        return view('guest.dashboard', compact('items'));
    }
}
