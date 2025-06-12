<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::dropIfExists('penilaians');
    }

    public function down()
    {
        // rollback
        Schema::create('penilaians', function ($table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('perencanaan_id')->constrained()->onDelete('cascade');
            $table->integer('kerjasama')->default(0);
            $table->integer('kreativitas')->default(0);
            $table->integer('disiplin')->default(0);
            $table->integer('sikap')->default(0);
            $table->integer('kualitas_kerja')->default(0);
            $table->integer('total_nilai')->default(0);
            $table->string('sertifikat_path')->nullable();
            $table->enum('status', ['pending', 'completed'])->default('pending');
            $table->timestamps();
        });
    }
};
