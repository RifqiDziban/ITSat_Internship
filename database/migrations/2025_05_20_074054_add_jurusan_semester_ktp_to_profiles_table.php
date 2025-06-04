<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('jurusan')->nullable()->after('asal_kampus');
            $table->string('semester')->nullable()->after('jurusan');
            $table->string('ktp_path')->nullable()->after('semester');
        });
    }

    public function down()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['jurusan', 'semester', 'ktp_path']);
        });
    }
};
