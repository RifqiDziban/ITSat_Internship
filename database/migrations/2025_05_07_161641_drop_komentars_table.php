<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropKomentarsTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('komentars');
    }

    public function down()
    {
        // Jika ingin mengembalikan migrasi ini di masa depan, buat kembali tabel
        Schema::create('komentars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jurnal_id')->constrained('jurnals')->onDelete('cascade');
            $table->text('komentar');
            $table->timestamps();
        });
    }
}
