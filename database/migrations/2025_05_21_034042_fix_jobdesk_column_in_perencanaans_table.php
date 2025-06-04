<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('perencanaans', function (Blueprint $table) {
            // First drop the existing column if it's ENUM
            $table->dropColumn('jobdesk');
        });

        Schema::table('perencanaans', function (Blueprint $table) {
            // Add as text column
            $table->text('jobdesk')->after('user_id');
        });
    }

    public function down()
    {
        Schema::table('perencanaans', function (Blueprint $table) {
            $table->dropColumn('jobdesk');
        });

        Schema::table('perencanaans', function (Blueprint $table) {
            $table->enum('jobdesk', [
                'IT Support', 'IT Operation', 'Full Stack Developer',
                'Web Developer', 'Mobile Developer', 'Data Science',
                'Data Analyst', 'System Analyst', 'UI/UX'
            ])->after('user_id');
        });
    }
};
