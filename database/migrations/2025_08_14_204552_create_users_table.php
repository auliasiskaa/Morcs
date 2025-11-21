<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();

            // kolom baru untuk jenis fasilitas
            $table->string('facility_type')->nullable();   // rumah_sakit | klinik | puskesmas
            $table->string('hospital_type')->nullable();   // swasta | negeri | bumn | internasional (opsional)

            // kolom status lama (opsional, untuk kompatibilitas)
            $table->string('status')->nullable();

            $table->string('password');
            $table->enum('role', ['admin', 'user'])->default('admin');
            $table->string('profile_image')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
