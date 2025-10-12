<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToSiswasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('siswas', function (Blueprint $table) {
            // Menambahkan kolom status setelah kolom 'foto'
            $table->enum('status', ['Aktif', 'Lulus', 'Keluar'])->default('Aktif')->after('foto');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('siswas', function (Blueprint $table) {
            // Hapus kolom status jika migration di rollback
            $table->dropColumn('status');
        });
    }
}