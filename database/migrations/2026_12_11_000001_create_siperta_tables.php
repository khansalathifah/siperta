<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin', function (Blueprint $t) {
            $t->foreignId('user_id')->nullable()->unique()->constrained('users')->cascadeOnDelete();
            $t->string('nip', 30)->nullable();
            $t->string('nama')->nullable();
        });

        Schema::table('dosen', function (Blueprint $t) {
            $t->foreignId('user_id')->nullable()->unique()->constrained('users')->cascadeOnDelete();
            $t->string('nip', 30)->nullable();
            $t->string('nama')->nullable();
            $t->string('jabatan')->nullable();
            $t->string('riwayat_pendidikan')->nullable();
        });

        Schema::table('mahasiswa', function (Blueprint $t) {
            $t->foreignId('user_id')->nullable()->unique()->constrained('users')->cascadeOnDelete();
            $t->string('nim', 30)->nullable();
            $t->string('nama')->nullable();
            $t->string('prodi')->nullable();
            $t->string('kelas')->nullable();
            $t->string('angkatan', 10)->nullable();
            $t->string('alamat')->nullable();
            $t->boolean('aktif')->default(true);
        });

        Schema::create('mata_kuliah', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 20)->unique();
            $t->string('nama');
            $t->foreignId('dosen_id')->nullable()->constrained('dosen')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('pengajuan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $t->foreignId('mata_kuliah_id')->constrained('mata_kuliah')->cascadeOnDelete();
            $t->unsignedTinyInteger('semester');
            $t->string('tahun_akademik', 20);
            $t->date('tanggal_pengajuan');
            $t->enum('status', ['Belum diproses', 'Proses', 'Selesai', 'Dibatalkan'])->default('Belum diproses');
            $t->text('feedback')->nullable();
            $t->boolean('cek_jurnal')->default(false);
            $t->boolean('cek_sk')->default(false);
            $t->boolean('cek_foto')->default(false);
            $t->timestamps();
        });

        Schema::create('berkas_pengajuan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
            $t->enum('jenis', ['Jurnal harian', 'SK', 'Foto bukti']);
            $t->string('file_path');
            $t->text('catatan')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas_pengajuan');
        Schema::dropIfExists('pengajuan');
        Schema::dropIfExists('mata_kuliah');

        Schema::table('mahasiswa', fn (Blueprint $t) => $t->dropConstrainedForeignId('user_id'));
        Schema::table('dosen', fn (Blueprint $t) => $t->dropConstrainedForeignId('user_id'));
        Schema::table('admin', fn (Blueprint $t) => $t->dropConstrainedForeignId('user_id'));
    }
};