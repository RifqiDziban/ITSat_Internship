<?php

// database/migrations/YYYY_MM_DD_create_perencanaans_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerencanaansTable extends Migration
{
    public function up()
    {
        Schema::create('perencanaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('jobdesk');
            $table->date('tanggal_mulai');
            $table->date('tanggal_akhir');
            $table->decimal('fee', 10, 2)->nullable();  // Fee bisa kosong
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('perencanaans');
    }
}
