<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePengumumanSekolahsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pengumuman_sekolahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained()->onDelete('cascade');
            $table->enum('status_lanjutan', ['Perguruan Tinggi', 'Bekerja', 'Wirausaha', 'Belum Diketahui']);
            $table->string('nama_institusi')->nullable();
            $table->string('keterangan')->nullable();
            $table->year('tahun_kelulusan')->nullable(); // Langsung tambahkan di sini
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pengumuman_sekolahs');
    }
}