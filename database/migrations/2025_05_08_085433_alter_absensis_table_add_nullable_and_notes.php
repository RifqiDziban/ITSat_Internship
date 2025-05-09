<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAbsensisTableAddNullableAndNotes extends Migration
{
    public function up()
    {
        Schema::table('absensis', function (Blueprint $table) {
            // Ubah kolom jam_masuk dan jam_keluar menjadi nullable
            $table->time('jam_masuk')->nullable()->change();
            $table->time('jam_keluar')->nullable()->change();

            // Tambahkan kolom catatan
            $table->text('catatan')->nullable();
        });
    }

    public function down()
    {
        Schema::table('absensis', function (Blueprint $table) {
            // Kembalikan ke tidak nullable (harus berhati-hati dengan data existing)
            $table->time('jam_masuk')->nullable(false)->change();
            $table->time('jam_keluar')->nullable(false)->change();

            // Hapus kolom catatan
            $table->dropColumn('catatan');
        });
    }
}
