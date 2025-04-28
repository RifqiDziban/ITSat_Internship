<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterFeeColumnToBigIntegerInPerencanaansTable extends Migration
{
    public function up()
    {
        // Mengubah kolom 'fee' menjadi bigInteger
        Schema::table('perencanaans', function (Blueprint $table) {
            $table->bigInteger('fee')->nullable()->change(); // Ubah menjadi bigInteger
        });
    }

    public function down()
    {
        // Kembalikan kolom 'fee' ke tipe semula jika rollback
        Schema::table('perencanaans', function (Blueprint $table) {
            $table->decimal('fee', 10, 2)->nullable()->change(); // Kembalikan menjadi decimal(10, 2)
        });
    }
}
