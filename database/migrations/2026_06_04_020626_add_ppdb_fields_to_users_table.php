<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('asal_sekolah')->nullable();
            $table->string('nama_ortu')->nullable();
            $table->text('alamat')->nullable();
            $table->string('file_kk')->nullable();
            $table->string('file_akta')->nullable();
            $table->string('file_ijazah')->nullable();
            $table->string('file_foto')->nullable();
            $table->string('file_pembayaran')->nullable();
            $table->string('status_pendaftaran')->default('Belum Diverifikasi');
            $table->string('status_pembayaran')->default('Belum Dibayar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'asal_sekolah',
                'nama_ortu',
                'alamat',
                'file_kk',
                'file_akta',
                'file_ijazah',
                'file_foto',
                'file_pembayaran',
                'status_pendaftaran',
                'status_pembayaran'
            ]);
        });
    }
};
