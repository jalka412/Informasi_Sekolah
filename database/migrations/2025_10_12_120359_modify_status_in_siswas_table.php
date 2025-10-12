<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('siswas', function (Blueprint $table) {
        // Mengubah kolom enum untuk menambahkan 'Murid Baru'
        // dan mengubah default menjadi 'Murid Baru' untuk data baru
        $table->enum('status', ['Murid Baru', 'Aktif', 'Lulus', 'Keluar'])
              ->default('Murid Baru')->change();
    });
}
};
