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
        Schema::table('usertb', function (Blueprint $table) {
            $table->unsignedBigInteger('role')->nullable()->change();
            $table->integer('status')->default(1)->change();  
            $table->string('username')->nullable()->change();       
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usertb', function (Blueprint $table) {
            $table->enum('status', ['active', 'inactive'])->default('active')->change(); 
            $table->enum('role', ['1', '2','3'])->nullable()->change();  
            $table->string('username')->nullable(false)->change();  
        });
    }
};
