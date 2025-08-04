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
        Schema::create('issuerequest', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id');
            $table->integer('book_id');
            $table->integer('status')->default(0); 
            $table->integer('days');
            $table->date('issue_date');
            $table->date('return_date')->nullable();
            $table->integer('fine')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issuerequest');
    }
};
