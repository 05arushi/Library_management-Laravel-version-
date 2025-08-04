<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('issuerequest', function (Blueprint $table) {
                      $table->integer('is_return')->after('status')->default(0);
                 });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
