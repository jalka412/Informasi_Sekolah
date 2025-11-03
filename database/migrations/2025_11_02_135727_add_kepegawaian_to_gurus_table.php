<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKepegawaianToGurusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('gurus', function (Blueprint $table) {
            // Kita tambahkan kolom baru berdasarkan file Excel Anda
            $table->string('jenis_kelamin')->nullable()->after('nama');
            $table->string('tempat_lahir')->nullable()->after('jenis_kelamin');
            $table->date('tgl_lahir')->nullable()->after('tempat_lahir');
            $table->string('agama')->nullable()->after('tgl_lahir');
            
            // NIK, NUPTK, NPWP sebaiknya unik jika diisi
            $table->string('nik')->nullable()->unique()->after('nip');
            $table->string('nuptk')->nullable()->unique()->after('nik');
            $table->string('npwp')->nullable()->unique()->after('nuptk');

            $table->string('status_kepegawaian')->nullable()->after('npwp'); // (ASN / NON ASN)
            $table->string('jabatan')->nullable()->after('status_kepegawaian');
            $table->string('golongan')->nullable()->after('jabatan');
            $table->string('tugas_tambahan')->nullable()->after('golongan');
            $table->string('pendidikan_terakhir')->nullable()->after('tugas_tambahan');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('gurus', function (Blueprint $table) {
            $table->dropColumn([
                'jenis_kelamin', 'tempat_lahir', 'tgl_lahir', 'agama', 
                'nik', 'nuptk', 'npwp', 'status_kepegawaian', 
                'jabatan', 'golongan', 'tugas_tambahan', 'pendidikan_terakhir'
            ]);
        });
    }
}