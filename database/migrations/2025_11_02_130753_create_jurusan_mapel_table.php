<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJurusanMapelTable extends Migration
{
    public function up()
    {
        // Tabel ini menentukan mapel apa saja yang ada di jurusan tertentu
        Schema::create('jurusan_mapel', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('jurusan_id')->unsigned();
            $table->bigInteger('mapel_id')->unsigned();
            $table->timestamps();

            $table->foreign('jurusan_id')->references('id')->on('jurusans')->onDelete('cascade');
            $table->foreign('mapel_id')->references('id')->on('mapels')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('jurusan_mapel');
    }
}