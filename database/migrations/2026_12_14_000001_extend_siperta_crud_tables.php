<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan', function (Blueprint $t) {
            if (!Schema::hasColumn('pengajuan', 'kode_pengajuan')) {
                $t->string('kode_pengajuan', 30)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('pengajuan', 'jenis_pengajuan')) {
                $t->enum('jenis_pengajuan', ['Individu', 'Kelompok'])->default('Individu')->after('mahasiswa_id');
            }
            if (!Schema::hasColumn('pengajuan', 'tanggal_verifikasi')) {
                $t->date('tanggal_verifikasi')->nullable()->after('tanggal_pengajuan');
            }
        });

        // Ubah kolom jenis pada berkas_pengajuan menjadi string(50) agar mendukung 'Sertifikat fakultas' dan jenis sebelumnya
        DB::statement("ALTER TABLE berkas_pengajuan MODIFY COLUMN jenis VARCHAR(50) NOT NULL");

        // Backfill kode_pengajuan jika sudah ada data pengajuan
        $existing = DB::table('pengajuan')->whereNull('kode_pengajuan')->get(['id', 'tanggal_pengajuan']);
        foreach ($existing as $row) {
            $year = $row->tanggal_pengajuan ? substr($row->tanggal_pengajuan, 0, 4) : date('Y');
            DB::table('pengajuan')->where('id', $row->id)->update([
                'kode_pengajuan' => sprintf('SIP-%s-%04d', $year, $row->id),
            ]);
        }

        if (!Schema::hasTable('anggota_pengajuan')) {
            Schema::create('anggota_pengajuan', function (Blueprint $t) {
                $t->id();
                $t->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
                $t->string('nim', 30);
                $t->string('nama');
                $t->timestamps();
            });
        }

        if (!Schema::hasTable('verifikasi_pengajuan')) {
            Schema::create('verifikasi_pengajuan', function (Blueprint $t) {
                $t->id();
                $t->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
                $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $t->string('peran_verifikator', 20);
                $t->string('nama_verifikator');
                $t->string('status', 30);
                $t->text('keterangan')->nullable();
                $t->date('tanggal_verifikasi');
                $t->boolean('cek_jurnal')->default(false);
                $t->boolean('cek_sk')->default(false);
                $t->boolean('cek_foto')->default(false);
                $t->timestamps();
            });
        }

        if (!Schema::hasTable('konfirmasi_asisten')) {
            Schema::create('konfirmasi_asisten', function (Blueprint $t) {
                $t->id();
                $t->foreignId('mata_kuliah_id')->constrained('mata_kuliah')->cascadeOnDelete();
                $t->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
                $t->foreignId('dosen_id')->constrained('dosen')->cascadeOnDelete();
                $t->unsignedTinyInteger('semester');
                $t->string('tahun_akademik', 20);
                $t->enum('status_konfirmasi', ['Menunggu', 'Terkonfirmasi', 'Ditolak'])->default('Terkonfirmasi');
                $t->text('catatan')->nullable();
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('konfirmasi_asisten');
        Schema::dropIfExists('verifikasi_pengajuan');
        Schema::dropIfExists('anggota_pengajuan');

        Schema::table('pengajuan', function (Blueprint $t) {
            if (Schema::hasColumn('pengajuan', 'tanggal_verifikasi')) {
                $t->dropColumn('tanggal_verifikasi');
            }
            if (Schema::hasColumn('pengajuan', 'jenis_pengajuan')) {
                $t->dropColumn('jenis_pengajuan');
            }
            if (Schema::hasColumn('pengajuan', 'kode_pengajuan')) {
                $t->dropUnique(['kode_pengajuan']);
                $t->dropColumn('kode_pengajuan');
            }
        });
    }
};
