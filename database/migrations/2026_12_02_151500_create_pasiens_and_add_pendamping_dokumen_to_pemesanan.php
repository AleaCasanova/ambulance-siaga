<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pasiens')) {
            Schema::create('pasiens', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('nik', 20)->nullable()->unique();
                $table->string('nama_pasien', 120);
                $table->string('usia_pasien', 50)->nullable();
                $table->string('no_hp_kontak', 30)->nullable();
                $table->text('alamat')->nullable();
                $table->string('riwayat_diagnosa', 255)->nullable();
                $table->string('foto_ktp')->nullable();
                $table->string('foto_kk')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('pemesanan', function (Blueprint $table) {
            if (! Schema::hasColumn('pemesanan', 'pasien_id')) {
                $table->foreignId('pasien_id')->nullable()->after('user_id')->constrained('pasiens')->nullOnDelete();
            }
            if (! Schema::hasColumn('pemesanan', 'tipe_pasien')) {
                $table->string('tipe_pasien', 20)->default('baru')->after('pasien_id');
            }
            if (! Schema::hasColumn('pemesanan', 'nama_pendamping')) {
                $table->string('nama_pendamping', 120)->nullable()->after('jumlah_pendamping');
            }
            if (! Schema::hasColumn('pemesanan', 'hubungan_pendamping')) {
                $table->string('hubungan_pendamping', 60)->nullable()->after('nama_pendamping');
            }
            if (! Schema::hasColumn('pemesanan', 'no_hp_pendamping')) {
                $table->string('no_hp_pendamping', 30)->nullable()->after('hubungan_pendamping');
            }
            if (! Schema::hasColumn('pemesanan', 'foto_ktp')) {
                $table->string('foto_ktp')->nullable()->after('photo_accuracy');
            }
            if (! Schema::hasColumn('pemesanan', 'foto_kk')) {
                $table->string('foto_kk')->nullable()->after('foto_ktp');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            foreach (['pasien_id', 'tipe_pasien', 'nama_pendamping', 'hubungan_pendamping', 'no_hp_pendamping', 'foto_ktp', 'foto_kk'] as $col) {
                if (Schema::hasColumn('pemesanan', $col)) {
                    if ($col === 'pasien_id') {
                        $table->dropConstrainedForeignId('pasien_id');
                    } else {
                        $table->dropColumn($col);
                    }
                }
            }
        });

        Schema::dropIfExists('pasiens');
    }
};
