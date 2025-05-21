<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('perencanaans', function (Blueprint $table) {
            $table->enum('jobdesk', [
                'IT Support',
                'IT Operation',
                'Full Stack Developer',
                'Web Developer',
                'Mobile Developer',
                'Data Science',
                'Data Analyst',
                'System Analyst',
                'UI/UX'
            ])->change();
        });
    }

    public function down()
    {
        Schema::table('perencanaans', function (Blueprint $table) {
            $table->string('jobdesk')->change();
        });
    }
};
