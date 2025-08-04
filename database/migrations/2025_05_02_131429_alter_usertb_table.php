<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('usertb', function (Blueprint $table) {
            $table->char('gender', 1)->after('last_name');
            $table->string('phone_no')->after('gender');
            $table->string('position')->default('Admin')->after('phone_no');           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usertb', function (Blueprint $table) {
            $table->dropColumn(['gender', 'phone_no', 'position']);
        });
    }
};
