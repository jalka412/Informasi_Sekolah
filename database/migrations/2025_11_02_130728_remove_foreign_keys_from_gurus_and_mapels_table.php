<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveForeignKeysFromGurusAndMapelsTable extends Migration
{
    public function up()
    {
        Schema::table('gurus', function (Blueprint $table) {
            // 1. Hapus foreign key constraint
            // Nama constraint mungkin 'gurus_mapel_id_foreign', cek file migrasi asli
            $table->dropForeign(['mapel_id']); 
            
            // 2. Hapus kolomnya
            $table->dropColumn('mapel_id');
        });

        Schema::table('mapels', function (Blueprint $table) {
            // 1. Hapus foreign key constraint
            // Nama constraint mungkin 'mapels_jurusan_id_foreign'
            $table->dropForeign(['jurusan_id']);
            
            // 2. Hapus kolomnya
            $table->dropColumn('jurusan_id');
        });
    }

    public function down()
    {
        // Kode 'down' untuk mengembalikan (jika terjadi rollback)
        Schema::table('gurus', function (Blueprint $table) {
            $table->bigInteger('mapel_id')->unsigned()->after('nip');
            $table->foreign('mapel_id')->references('id')->on('mapels')->onDelete('cascade');
        });

        Schema::table('mapels', function (Blueprint $table) {
            $table->bigInteger('jurusan_id')->unsigned()->after('nama_mapel');
            $table->foreign('jurusan_id')->references('id')->on('jurusans')->onDelete('cascade');
        });
    }
}