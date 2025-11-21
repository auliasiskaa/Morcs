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
        Schema::create('tambahmasalah', function (Blueprint $table) {
            $table->id();
            $table->string('project');
            $table->string('tracker');
            $table->date('submission_date')->nullable();
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->longText('description')->nullable();
            $table->json('images')->nullable(); // Mengganti string('image')
            $table->timestamps();
            $table->string('status')->default('Belum selesai');
            $table->string('prioritas')->nullable();
            $table->foreignId('user_id')->constrained();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('tambahmasalah'); //
    }
};

