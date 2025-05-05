<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveProfileIdFromJurnalsTable extends Migration
{
    public function up()
    {
        Schema::table('jurnals', function (Blueprint $table) {
            $table->dropForeign(['profile_id']);
            $table->dropColumn('profile_id');
        });
    }

    /**
     * Rollback migrasi.
     */
    public function down()
    {
        Schema::table('jurnals', function (Blueprint $table) {
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->foreign('profile_id')->references('id')->on('profiles')->onDelete('cascade');
        });
    }
}
