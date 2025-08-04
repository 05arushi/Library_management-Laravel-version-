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
            //$table->string('position')->default('Admin')->after('phone_no');
            //DB::statement("ALTER TABLE userdata MODIFY role ENUM('1', '2', '3', '4') DEFAULT '3'");
           });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //DB::statement("ALTER TABLE userdata MODIFY role ENUM('1', '2', '3') DEFAULT '3'");
    }
};
