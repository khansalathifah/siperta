<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DosenController extends Controller
{
    private function dosenId()
    {
        return DB::table('dosen')->where('user_id', auth()->id())->value('id');
    }

    public function index()
    {
        $id = $this->dosenId();
        $matkul = DB::table('mata_kuliah')->where('dosen_id', $id)->count();
        $pending = DB::table('pengajuan')->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->where('mata_kuliah.dosen_id', $id)->whereIn('pengajuan.status', ['Belum diproses', 'Proses'])->count();
        $latest = DB::table('pengajuan')->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->join('mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')->where('mata_kuliah.dosen_id', $id)
            ->select('pengajuan.*', 'mahasiswa.nama as nama_mahasiswa', 'mata_kuliah.nama as nama_matkul')
            ->latest('pengajuan.created_at')->limit(5)->get();
        return view('dosen.dashboard', compact('matkul', 'pending', 'latest'));
    }

    public function mataKuliah()
    {
        $items = DB::table('mata_kuliah')->where('dosen_id', $this->dosenId())->orderBy('nama')->get();
        foreach ($items as $item) {
            $item->asisten = DB::table('pengajuan')->join('mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')
                ->where('pengajuan.mata_kuliah_id', $item->id)->where('pengajuan.status', 'Selesai')
                ->select('mahasiswa.nama', 'mahasiswa.nim')->get();
        }
        return view('dosen.matakuliah', compact('items'));
    }

    public function pengajuan()
    {
        $items = DB::table('pengajuan')->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->join('mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')->where('mata_kuliah.dosen_id', $this->dosenId())
            ->select('pengajuan.*', 'mahasiswa.nama as nama_mahasiswa', 'mahasiswa.nim', 'mata_kuliah.nama as nama_matkul')
            ->latest('pengajuan.created_at')->get();
        foreach ($items as $item) $item->berkas = DB::table('berkas_pengajuan')->where('pengajuan_id', $item->id)->get();
        return view('dosen.pengajuan', compact('items'));
    }

    public function verifikasi(Request $request, $id)
    {
        $data = $request->validate(['status'=>'required|in:Proses,Selesai,Dibatalkan', 'feedback'=>'nullable|string|max:2000']);
        if ($data['status'] === 'Selesai' && !($request->boolean('cek_jurnal') && $request->boolean('cek_sk') && $request->boolean('cek_foto'))) {
            return back()->withErrors(['status' => 'Centang seluruh berkas yang sudah sesuai sebelum menyelesaikan pengajuan.']);
        }
        $valid = DB::table('pengajuan')->join('mata_kuliah', 'mata_kuliah.id', '=', 'pengajuan.mata_kuliah_id')
            ->where('pengajuan.id', $id)->where('mata_kuliah.dosen_id', $this->dosenId())->exists();
        abort_unless($valid, 403);
        DB::table('pengajuan')->where('id', $id)->update([
            'status'=>$data['status'], 'feedback'=>$data['feedback'] ?? null,
            'cek_jurnal'=>$request->boolean('cek_jurnal'), 'cek_sk'=>$request->boolean('cek_sk'),
            'cek_foto'=>$request->boolean('cek_foto'), 'updated_at'=>now(),
        ]);
        return back()->with('success', 'Verifikasi berhasil disimpan.');
    }
}
