<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTaskNullableInJurnalsTable extends Migration
{
    public function up()
    {
        Schema::table('jurnals', function (Blueprint $table) {
            // Ubah kolom task menjadi nullable
            $table->text('task')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('jurnals', function (Blueprint $table) {
            // Jika rollback, kembalikan ke tidak nullable
            $table->text('task')->nullable(false)->change();
        });
    }
}
