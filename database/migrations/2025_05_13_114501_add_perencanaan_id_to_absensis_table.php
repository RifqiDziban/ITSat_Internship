<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPerencanaanIdToAbsensisTable extends Migration
{
    public function up()
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->foreignId('perencanaan_id')
                  ->after('user_id')
                  ->nullable()
                  ->constrained('perencanaans')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropForeign(['perencanaan_id']);
            $table->dropColumn('perencanaan_id');
        });
    }
}
