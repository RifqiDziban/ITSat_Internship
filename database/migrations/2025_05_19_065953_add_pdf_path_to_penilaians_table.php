<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

public function up()
{
    Schema::table('penilaians', function (Blueprint $table) {
        $table->string('pdf_path')->nullable()->after('total_nilai');
    });
}

public function down()
{
    Schema::table('penilaians', function (Blueprint $table) {
        $table->dropColumn('pdf_path');
    });
}
};
