<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('jurnals', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('task');
            $table->text('reviewer_comment')->nullable()->after('status');
        });
    }

    public function down()
    {
        Schema::table('jurnals', function (Blueprint $table) {
            $table->dropColumn(['status', 'reviewer_comment']);
        });
    }
};
