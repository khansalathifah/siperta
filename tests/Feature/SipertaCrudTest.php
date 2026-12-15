<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SipertaCrudTest extends TestCase
{
    use DatabaseTransactions;

    private function createRoleUser(string $role, array $extra = []): array
    {
        $suffix = uniqid();
        $domain = ['admin' => 'admin.siperta.id', 'dosen' => 'dosen.siperta.id', 'mahasiswa' => 'student.siperta.id'][$role];
        $user = User::create([
            'name' => $extra['nama'] ?? ucfirst($role) . ' Test ' . $suffix,
            'email' => $extra['email'] ?? "{$role}_{$suffix}@{$domain}",
            'password' => Hash::make('secret123'),
        ]);

        if ($role === 'admin') {
            $id = DB::table('admin')->insertGetId([
                'user_id' => $user->id,
                'nip' => $extra['nip'] ?? 'ADM-' . $suffix,
                'nama' => $user->name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } elseif ($role === 'dosen') {
            $id = DB::table('dosen')->insertGetId([
                'user_id' => $user->id,
                'nip' => $extra['nip'] ?? 'DSN-' . $suffix,
                'nama' => $user->name,
                'jabatan' => 'Lektor',
                'riwayat_pendidikan' => 'S2 Ilmu Komputer',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $id = DB::table('mahasiswa')->insertGetId([
                'user_id' => $user->id,
                'nim' => $extra['nim'] ?? '25' . substr($suffix, -6),
                'nama' => $user->name,
                'prodi' => 'Ilmu Komputer',
                'kelas' => '3C',
                'angkatan' => '2025',
                'alamat' => 'Bandung',
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return ['user' => $user, 'id' => $id];
    }

    public function test_admin_master_data_crud_for_all_four_types(): void
    {
        $admin = $this->createRoleUser('admin');
        $this->actingAs($admin['user'])->withSession(['role' => 'admin']);

        // 1. Mahasiswa CRUD
        $this->post(route('admin.data.store', 'mahasiswa'), [
            'nim' => '2509991',
            'nama' => 'Budi Mahasiswa',
            'prodi' => 'Ilmu Komputer',
            'kelas' => '3A',
            'angkatan' => '2025',
            'alamat' => 'Bandung',
            'email' => 'budi9991@student.siperta.id',
            'password' => 'pass1234',
        ])->assertRedirect();

        $mhs = DB::table('mahasiswa')->where('nim', '2509991')->first();
        $this->assertNotNull($mhs);

        $this->get(route('admin.data', 'mahasiswa'))->assertOk()->assertSee('budi9991@student.siperta.id');
        $this->get(route('admin.data.edit', ['mahasiswa', $mhs->id]))->assertOk();

        $this->put(route('admin.data.update', ['mahasiswa', $mhs->id]), [
            'nim' => '2509991',
            'nama' => 'Budi Mahasiswa Update',
            'prodi' => 'Ilmu Komputer',
            'kelas' => '3B',
            'angkatan' => '2025',
            'alamat' => 'Jakarta',
            'aktif' => 1,
            'email' => 'budi9991@student.siperta.id',
        ])->assertRedirect(route('admin.data', 'mahasiswa'));
        $this->assertDatabaseHas('mahasiswa', ['id' => $mhs->id, 'nama' => 'Budi Mahasiswa Update']);

        // 2. Dosen CRUD
        $this->post(route('admin.data.store', 'dosen'), [
            'nip' => '1988001122',
            'nama' => 'Dosen Pengampu Test',
            'jabatan' => 'Lektor',
            'riwayat_pendidikan' => 'S3',
            'email' => 'dosen991@dosen.siperta.id',
            'password' => 'pass1234',
        ])->assertRedirect();
        $dosen = DB::table('dosen')->where('nip', '1988001122')->first();
        $this->assertNotNull($dosen);
        $this->get(route('admin.data', 'dosen'))->assertOk()->assertSee('dosen991@dosen.siperta.id');
        $this->put(route('admin.data.update', ['dosen', $dosen->id]), [
            'nip' => '1988001122',
            'nama' => 'Dosen Pengampu Updated',
            'jabatan' => 'Guru Besar',
            'riwayat_pendidikan' => 'S3',
            'email' => 'dosen991@dosen.siperta.id',
        ])->assertRedirect(route('admin.data', 'dosen'));
        $this->assertDatabaseHas('dosen', ['id' => $dosen->id, 'nama' => 'Dosen Pengampu Updated']);

        // 3. Admin CRUD
        $this->post(route('admin.data.store', 'admin'), [
            'nip' => 'ADM9988',
            'nama' => 'Admin Baru',
            'email' => 'admin9988@admin.siperta.id',
            'password' => 'pass1234',
        ])->assertRedirect();
        $adm = DB::table('admin')->where('nip', 'ADM9988')->first();
        $this->assertNotNull($adm);
        $this->get(route('admin.data', 'admin'))->assertOk()->assertSee('admin9988@admin.siperta.id');
        $this->put(route('admin.data.update', ['admin', $adm->id]), [
            'nip' => 'ADM9988',
            'nama' => 'Admin Baru Updated',
            'email' => 'admin9988@admin.siperta.id',
        ])->assertRedirect(route('admin.data', 'admin'));
        $this->delete(route('admin.data.delete', ['admin', $adm->id]))->assertRedirect();
        $this->assertDatabaseMissing('admin', ['id' => $adm->id]);
        $this->assertDatabaseMissing('users', ['email' => 'admin9988@admin.siperta.id']);

        // 4. Mata Kuliah CRUD
        $this->post(route('admin.data.store', 'matakuliah'), [
            'kode' => 'IK999',
            'nama' => 'Pemrograman Internet Test',
            'sks' => 3,
            'semester' => 5,
            'dosen_id' => $dosen->id,
        ])->assertRedirect();
        $mk = DB::table('mata_kuliah')->where('kode', 'IK999')->first();
        $this->assertNotNull($mk);
        $this->get(route('admin.data', 'matakuliah'))->assertOk()->assertSee('Pemrograman Internet Test');
        $this->put(route('admin.data.update', ['matakuliah', $mk->id]), [
            'kode' => 'IK999',
            'nama' => 'Pemrograman Internet Lanjut',
            'sks' => 4,
            'semester' => 6,
            'dosen_id' => $dosen->id,
        ])->assertRedirect(route('admin.data', 'matakuliah'));
        $this->assertDatabaseHas('mata_kuliah', ['id' => $mk->id, 'nama' => 'Pemrograman Internet Lanjut']);

        // Delete remaining master records
        $this->delete(route('admin.data.delete', ['matakuliah', $mk->id]))->assertRedirect();
        $this->delete(route('admin.data.delete', ['mahasiswa', $mhs->id]))->assertRedirect();
        $this->delete(route('admin.data.delete', ['dosen', $dosen->id]))->assertRedirect();
        $this->assertDatabaseMissing('mata_kuliah', ['id' => $mk->id]);
        $this->assertDatabaseMissing('mahasiswa', ['id' => $mhs->id]);
        $this->assertDatabaseMissing('dosen', ['id' => $dosen->id]);
    }

    public function test_mahasiswa_dosen_admin_and_guest_workflows(): void
    {
        Storage::fake('public');

        $admin = $this->createRoleUser('admin');
        $dosen = $this->createRoleUser('dosen');
        $mhs = $this->createRoleUser('mahasiswa');

        $matkulId = DB::table('mata_kuliah')->insertGetId([
            'kode' => 'MK-' . uniqid(),
            'nama' => 'Struktur Data',
            'sks' => 3,
            'semester' => 3,
            'dosen_id' => $dosen['id'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Mahasiswa: Create Pengajuan (Kelompok + Anggota + 3 Berkas)
        $this->actingAs($mhs['user'])->withSession(['role' => 'mahasiswa']);
        $this->post(route('mahasiswa.pengajuan.store'), [
            'mata_kuliah_id' => $matkulId,
            'jenis_pengajuan' => 'Kelompok',
            'semester' => 5,
            'tahun_akademik' => '2026/2027',
            'anggota_nim' => ['2501111'],
            'anggota_nama' => ['Rekan Asprak'],
            'jurnal' => UploadedFile::fake()->create('jurnal.pdf', 100, 'application/pdf'),
            'sk' => UploadedFile::fake()->create('sk.pdf', 100, 'application/pdf'),
            'foto' => UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'),
            'catatan' => 'Catatan awal',
        ])->assertRedirect(route('mahasiswa.dashboard'));

        $pengajuan = DB::table('pengajuan')->where('mahasiswa_id', $mhs['id'])->latest('id')->first();
        $this->assertNotNull($pengajuan);
        $this->assertNotEmpty($pengajuan->kode_pengajuan);
        $this->assertDatabaseHas('anggota_pengajuan', ['pengajuan_id' => $pengajuan->id, 'nim' => '2501111']);

        // Mahasiswa: Read dashboard, Edit & Update Pengajuan, Anggota CRUD, Berkas CRUD
        $this->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee($pengajuan->kode_pengajuan)
            ->assertSee('style="width: 15%;"', false)
            ->assertSee('bg-amber-500', false);
        $this->get(route('mahasiswa.pengajuan.edit', $pengajuan->id))->assertOk();
        $this->put(route('mahasiswa.pengajuan.update', $pengajuan->id), [
            'mata_kuliah_id' => $matkulId,
            'jenis_pengajuan' => 'Kelompok',
            'semester' => 6,
            'tahun_akademik' => '2026/2027',
        ])->assertRedirect(route('mahasiswa.pengajuan.edit', $pengajuan->id));

        $this->post(route('mahasiswa.anggota.store', $pengajuan->id), [
            'nim' => '2502222',
            'nama' => 'Anggota Dua',
        ])->assertRedirect();
        $anggota2 = DB::table('anggota_pengajuan')->where('nim', '2502222')->first();
        $this->put(route('mahasiswa.anggota.update', $anggota2->id), [
            'nim' => '2502222',
            'nama' => 'Anggota Dua Edit',
        ])->assertRedirect();
        $this->delete(route('mahasiswa.anggota.delete', $anggota2->id))->assertRedirect();

        $this->get(route('mahasiswa.berkas', $pengajuan->id))->assertOk();
        $this->post(route('mahasiswa.berkas.store', $pengajuan->id), [
            'jenis' => 'Foto bukti',
            'file' => UploadedFile::fake()->create('foto.jpg', 50, 'image/jpeg'),
            'catatan' => 'Foto kegiatan',
        ])->assertRedirect();
        $berkasBaru = DB::table('berkas_pengajuan')->where('pengajuan_id', $pengajuan->id)->where('jenis', 'Foto bukti')->first();
        $this->assertNotNull($berkasBaru);
        $this->put(route('mahasiswa.berkas.update', $berkasBaru->id), [
            'jenis' => 'Foto bukti',
            'catatan' => 'Foto diperbarui',
        ])->assertRedirect();
        $this->delete(route('mahasiswa.berkas.delete', $berkasBaru->id))->assertRedirect();

        // Dosen: Konfirmasi Asisten CRUD & Verifikasi CRUD
        $this->actingAs($dosen['user'])->withSession(['role' => 'dosen']);
        $this->get(route('dosen.dashboard'))->assertOk();
        $this->get(route('dosen.matakuliah'))->assertOk();
        $this->post(route('dosen.asisten.store'), [
            'mata_kuliah_id' => $matkulId,
            'mahasiswa_id' => $mhs['id'],
            'semester' => 6,
            'tahun_akademik' => '2026/2027',
            'status_konfirmasi' => 'Terkonfirmasi',
            'catatan' => 'Aktif mengajar',
        ])->assertRedirect();
        $konf = DB::table('konfirmasi_asisten')->where('mata_kuliah_id', $matkulId)->first();
        $this->assertNotNull($konf);
        $this->patch(route('dosen.asisten.update', $konf->id), [
            'status_konfirmasi' => 'Terkonfirmasi',
            'catatan' => 'Sangat baik',
        ])->assertRedirect();

        $this->get(route('dosen.pengajuan'))->assertOk();
        $this->patch(route('dosen.pengajuan.verifikasi', $pengajuan->id), [
            'status' => 'Proses',
            'cek_jurnal' => 1,
            'cek_sk' => 1,
            'cek_foto' => 1,
            'feedback' => 'Sedang diperiksa dosen',
        ])->assertRedirect();
        $verif = DB::table('verifikasi_pengajuan')->where('pengajuan_id', $pengajuan->id)->first();
        $this->assertNotNull($verif);
        // Before status is Selesai, sertifikat page redirects with error
        $this->actingAs($mhs['user'])->withSession(['role' => 'mahasiswa']);
        $this->get(route('sertifikat.show', $pengajuan->id))->assertRedirect()->assertSessionHasErrors('sertifikat');

        // Dosen approves to Selesai
        $this->actingAs($dosen['user'])->withSession(['role' => 'dosen']);
        $this->put(route('dosen.verifikasi.update', $verif->id), [
            'status' => 'Selesai',
            'cek_jurnal' => 1,
            'cek_sk' => 1,
            'cek_foto' => 1,
            'keterangan' => 'Disetujui dosen',
        ])->assertRedirect();
        $this->assertDatabaseHas('pengajuan', ['id' => $pengajuan->id, 'status' => 'Selesai']);

        // Sertifikat page accessible when Selesai by Mahasiswa owner, Dosen, and Admin
        $this->actingAs($mhs['user'])->withSession(['role' => 'mahasiswa']);
        $this->get(route('mahasiswa.dashboard'))->assertOk()->assertSee('Lihat Sertifikat');
        $this->get(route('sertifikat.show', $pengajuan->id))
            ->assertOk()
            ->assertSee('ASISTEN PRAKTIKUM')
            ->assertSee($pengajuan->kode_pengajuan)
            ->assertSee($mhs['user']->name);

        // Unauthorized mahasiswa cannot view someone else's certificate
        $otherMhs = $this->createRoleUser('mahasiswa');
        $this->actingAs($otherMhs['user'])->withSession(['role' => 'mahasiswa']);
        $this->get(route('sertifikat.show', $pengajuan->id))->assertForbidden();

        // Admin: Pengajuan, Riwayat, Sertifikat, Verifikasi update/delete
        $this->actingAs($admin['user'])->withSession(['role' => 'admin']);
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.pengajuan'))->assertOk();
        $this->get(route('admin.riwayat'))
            ->assertOk()
            ->assertSee($pengajuan->kode_pengajuan)
            ->assertSee('Lihat Sertifikat')
            ->assertSee('style="width: 100%;"', false)
            ->assertSee('bg-emerald-600', false);
        $this->get(route('sertifikat.show', $pengajuan->id))->assertOk()->assertSee('ASISTEN PRAKTIKUM');
        $this->delete(route('admin.verifikasi.delete', $verif->id))->assertRedirect();

        // Guest: Read-only monitoring by kode
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->get(route('guest.dashboard', ['kode' => $pengajuan->kode_pengajuan]))
            ->assertOk()
            ->assertSee($pengajuan->kode_pengajuan)
            ->assertSee('style="width: 15%;"', false)
            ->assertSee('bg-amber-500', false);

        // Cleanup via Admin deletePengajuan
        $this->actingAs($admin['user'])->withSession(['role' => 'admin']);
        $this->delete(route('admin.pengajuan.delete', $pengajuan->id))->assertRedirect();
        $this->assertDatabaseMissing('pengajuan', ['id' => $pengajuan->id]);
    }

    public function test_remaining_crud_and_authorization_guards(): void
    {
        Storage::fake('public');

        $admin = $this->createRoleUser('admin');
        $dosen = $this->createRoleUser('dosen');
        $otherDosen = $this->createRoleUser('dosen');
        $mhs = $this->createRoleUser('mahasiswa');

        $matkulId = DB::table('mata_kuliah')->insertGetId([
            'kode' => 'MKA-' . substr(uniqid(), -6),
            'nama' => 'Basis Data',
            'sks' => 3,
            'semester' => 4,
            'dosen_id' => $dosen['id'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Admin storePengajuan + Dosen deleteAsisten
        $this->actingAs($admin['user'])->withSession(['role' => 'admin']);
        $this->post(route('admin.pengajuan.store'), [
            'mahasiswa_id' => $mhs['id'],
            'mata_kuliah_id' => $matkulId,
            'jenis_pengajuan' => 'Individu',
            'semester' => 4,
            'tahun_akademik' => '2026/2027',
        ])->assertRedirect();

        $p = DB::table('pengajuan')->where('mahasiswa_id', $mhs['id'])->latest('id')->first();
        $this->assertNotNull($p);

        // Admin profil update
        $this->get(route('akun.profil'))->assertOk();
        $this->put(route('akun.profil.update'), ['nama' => 'Admin Updated'])->assertRedirect();
        $this->assertDatabaseHas('admin', ['id' => $admin['id'], 'nama' => 'Admin Updated']);

        // Dosen asisten delete
        $this->actingAs($dosen['user'])->withSession(['role' => 'dosen']);
        $this->post(route('dosen.asisten.store'), [
            'mata_kuliah_id' => $matkulId,
            'mahasiswa_id' => $mhs['id'],
            'semester' => 4,
            'tahun_akademik' => '2026/2027',
            'status_konfirmasi' => 'Menunggu',
        ])->assertRedirect();
        $konf = DB::table('konfirmasi_asisten')->where('mata_kuliah_id', $matkulId)->first();
        $this->delete(route('dosen.asisten.delete', $konf->id))->assertRedirect();
        $this->assertDatabaseMissing('konfirmasi_asisten', ['id' => $konf->id]);

        // Mahasiswa berkas upload, authorization check, profil update, and delete pengajuan
        $this->actingAs($mhs['user'])->withSession(['role' => 'mahasiswa']);
        $this->post(route('mahasiswa.berkas.store', $p->id), [
            'jenis' => 'Jurnal harian',
            'file' => UploadedFile::fake()->create('jurnal.pdf', 50, 'application/pdf'),
        ])->assertRedirect();
        $berkas = DB::table('berkas_pengajuan')->where('pengajuan_id', $p->id)->first();
        $this->get(route('berkas.lihat', $berkas->id))->assertOk();

        // Other dosen cannot view berkas from course they don't teach
        $this->actingAs($otherDosen['user'])->withSession(['role' => 'dosen']);
        $this->get(route('berkas.lihat', $berkas->id))->assertForbidden();

        // Mahasiswa profil update & delete pengajuan
        $this->actingAs($mhs['user'])->withSession(['role' => 'mahasiswa']);
        $this->get(route('mahasiswa.profil'))->assertOk();
        $this->put(route('mahasiswa.profil.update'), [
            'nama' => 'Mhs Updated',
            'kelas' => '3A',
            'alamat' => 'Cimahi',
        ])->assertRedirect();
        $this->assertDatabaseHas('mahasiswa', ['id' => $mhs['id'], 'kelas' => '3A', 'alamat' => 'Cimahi']);

        $this->delete(route('mahasiswa.pengajuan.delete', $p->id))->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertDatabaseMissing('pengajuan', ['id' => $p->id]);
    }

    public function test_dosen_without_initial_profile_can_confirm_asisten_without_403(): void
    {
        $suffix = uniqid();
        $dosenUser = User::create([
            'name' => 'Dosen Tanpa Profil ' . $suffix,
            'email' => "dosen_noprof_{$suffix}@dosen.siperta.id",
            'password' => Hash::make('secret123'),
        ]);
        $mhs = $this->createRoleUser('mahasiswa');

        // Unassigned course must not show up or cause null-match
        $unassignedId = DB::table('mata_kuliah')->insertGetId([
            'kode' => 'MKU-' . substr($suffix, -6),
            'nama' => 'Matkul Belum Ditautkan',
            'sks' => 2,
            'semester' => 1,
            'dosen_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($dosenUser)->withSession(['role' => 'dosen']);
        $this->get(route('dosen.matakuliah'))
            ->assertOk()
            ->assertDontSee('Matkul Belum Ditautkan');

        $dosenId = DB::table('dosen')->where('user_id', $dosenUser->id)->value('id');
        $this->assertNotNull($dosenId);

        DB::table('mata_kuliah')->where('id', $unassignedId)->update(['dosen_id' => $dosenId]);

        $this->post(route('dosen.asisten.store'), [
            'mata_kuliah_id' => $unassignedId,
            'mahasiswa_id' => $mhs['id'],
            'semester' => 3,
            'tahun_akademik' => '2026/2027',
            'status_konfirmasi' => 'Terkonfirmasi',
            'catatan' => 'Terverifikasi',
        ])->assertRedirect();

        $this->assertDatabaseHas('konfirmasi_asisten', [
            'mata_kuliah_id' => $unassignedId,
            'mahasiswa_id' => $mhs['id'],
            'dosen_id' => $dosenId,
        ]);
    }
}
