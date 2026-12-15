<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $role = $this->deteksiRoleDariEmail(Auth::user()->email);
            if ($role) {
                return $this->redirectBerdasarkanRole($role);
            }
        }

        return view('auth.login');
    }

    public function prosesLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $email = strtolower(trim($credentials['email']));
        $role = $this->deteksiRoleDariEmail($email);

        if ($role === null) {
            return back()
                ->withErrors(['email' => 'Email harus menggunakan domain @student, @dosen, atau @admin.'])
                ->onlyInput('email');
        }

        $remember = $request->boolean('remember');
        $user = User::where('email', $email)->first();

        if ($user && !str_starts_with($user->password, '$2y$') && !str_starts_with($user->password, '$2a$')) {
            if ($user->password === $credentials['password']) {
                $user->password = Hash::make($credentials['password']);
                $user->save();
            } else {
                return back()
                    ->withErrors(['email' => 'Email atau password tidak sesuai.'])
                    ->onlyInput('email');
            }
        }

        if (Auth::attempt(['email' => $email, 'password' => $credentials['password']], $remember)) {
            $request->session()->regenerate();
            $request->session()->put('role', $role);

            return $this->redirectBerdasarkanRole($role);
        }

        return back()
            ->withErrors(['email' => 'Email atau password tidak sesuai.'])
            ->onlyInput('email');
    }

    public function deteksiRoleDariEmail(string $email): ?string
    {
        $parts = explode('@', strtolower($email));
        if (count($parts) !== 2) {
            return null;
        }

        $domain = $parts[1];

        if (str_starts_with($domain, 'student')) {
            return 'mahasiswa';
        }

        if (str_starts_with($domain, 'dosen')) {
            return 'dosen';
        }

        if (str_starts_with($domain, 'admin')) {
            return 'admin';
        }

        return null;
    }

    private function redirectBerdasarkanRole(string $role)
    {
        return match ($role) {
            'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
            'dosen' => redirect()->route('dosen.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => redirect()->route('login'),
        };
    }

    public function profil()
    {
        $role = session('role') ?? $this->deteksiRoleDariEmail(Auth::user()->email);
        $table = ['admin' => 'admin', 'dosen' => 'dosen', 'mahasiswa' => 'mahasiswa'][$role] ?? null;
        $profile = $table ? DB::table($table)->where('user_id', Auth::id())->first() : null;

        return view('shared.profil', compact('profile', 'role'));
    }

    public function updateProfil(Request $request)
    {
        $role = session('role') ?? $this->deteksiRoleDariEmail(Auth::user()->email);
        $rules = [
            'nama' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:4'],
        ];

        if ($role === 'dosen') {
            $rules['jabatan'] = ['nullable', 'string', 'max:100'];
            $rules['riwayat_pendidikan'] = ['nullable', 'string', 'max:255'];
        } elseif ($role === 'mahasiswa') {
            $rules['kelas'] = ['nullable', 'string', 'max:50'];
            $rules['alamat'] = ['nullable', 'string', 'max:255'];
        }

        $data = $request->validate($rules);

        DB::transaction(function () use ($role, $data) {
            $userUpdate = [
                'name' => $data['nama'],
                'updated_at' => now(),
            ];
            if (!empty($data['password'])) {
                $userUpdate['password'] = Hash::make($data['password']);
            }
            DB::table('users')->where('id', Auth::id())->update($userUpdate);

            $table = ['admin' => 'admin', 'dosen' => 'dosen', 'mahasiswa' => 'mahasiswa'][$role] ?? null;
            if ($table) {
                $profileUpdate = ['nama' => $data['nama'], 'updated_at' => now()];
                if ($role === 'dosen') {
                    $profileUpdate['jabatan'] = $data['jabatan'] ?? null;
                    $profileUpdate['riwayat_pendidikan'] = $data['riwayat_pendidikan'] ?? null;
                } elseif ($role === 'mahasiswa') {
                    $profileUpdate['kelas'] = $data['kelas'] ?? null;
                    $profileUpdate['alamat'] = $data['alamat'] ?? null;
                }
                DB::table($table)->where('user_id', Auth::id())->update($profileUpdate);
            }
        });

        return back()->with('success', 'Profil akun berhasil diperbarui.');
    }

    private function authorizePengajuanAccess(object $pengajuan): void
    {
        $role = session('role') ?? $this->deteksiRoleDariEmail(Auth::user()->email);

        if ($role === 'mahasiswa') {
            $mhsId = DB::table('mahasiswa')->where('user_id', Auth::id())->value('id');
            abort_unless((int) $pengajuan->mahasiswa_id === (int) $mhsId, 403);
        } elseif ($role === 'dosen') {
            $dosenId = DB::table('dosen')->where('user_id', Auth::id())->value('id');
            $matkulDosenId = DB::table('mata_kuliah')->where('id', $pengajuan->mata_kuliah_id)->value('dosen_id');
            abort_unless((int) $matkulDosenId === (int) $dosenId, 403);
        } elseif ($role !== 'admin') {
            abort(403);
        }
    }

    public function lihatBerkas($id)
    {
        $berkas = DB::table('berkas_pengajuan')->where('id', $id)->first();
        abort_unless($berkas, 404);

        $pengajuan = DB::table('pengajuan')->where('id', $berkas->pengajuan_id)->first();
        abort_unless($pengajuan, 404);

        $this->authorizePengajuanAccess($pengajuan);

        abort_unless(Storage::disk('public')->exists($berkas->file_path), 404, 'File berkas tidak ditemukan.');

        return Storage::disk('public')->response($berkas->file_path);
    }

    public function lihatSertifikat($id)
    {
        $pengajuan = DB::table('pengajuan')
            ->join('mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')
            ->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->leftJoin('dosen', 'dosen.id', '=', 'mata_kuliah.dosen_id')
            ->where('pengajuan.id', $id)
            ->select(
                'pengajuan.*',
                'mahasiswa.nama as nama_mahasiswa',
                'mahasiswa.nim',
                'mahasiswa.prodi',
                'mahasiswa.kelas',
                'mahasiswa.angkatan',
                'mata_kuliah.kode as kode_matkul',
                'mata_kuliah.nama as nama_matkul',
                'mata_kuliah.sks',
                'dosen.nama as nama_dosen',
                'dosen.nip as nip_dosen',
                'dosen.jabatan as jabatan_dosen'
            )
            ->first();

        abort_unless($pengajuan, 404);
        $this->authorizePengajuanAccess($pengajuan);

        if ($pengajuan->status !== 'Selesai') {
            $role = session('role') ?? $this->deteksiRoleDariEmail(Auth::user()->email);
            return $this->redirectBerdasarkanRole($role)
                ->withErrors(['sertifikat' => 'Sertifikat asprak hanya tersedia jika pengajuan sudah berstatus Selesai.']);
        }

        $anggota = DB::table('anggota_pengajuan')->where('pengajuan_id', $id)->orderBy('id')->get();

        return view('shared.sertifikat', compact('pengajuan', 'anggota'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
