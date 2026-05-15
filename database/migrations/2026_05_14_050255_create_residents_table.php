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
        // database/migrations/2024_01_01_000003_create_residents_table.php
        Schema::create('residents', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->unique();
            $table->string('nkk', 16)->index();
            $table->string('full_name');
            $table->string('place_of_birth');
            $table->date('date_of_birth');
            $table->enum('gender', ['L', 'P']);
            $table->string('blood_type', 2)->nullable();
            $table->string('address');
            $table->string('rt_rw')->nullable();
            $table->string('hamlet')->nullable(); // dusun
            $table->enum('marital_status', ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati']);
            $table->string('occupation')->nullable();
            $table->string('education')->nullable();
            $table->string('citizenship')->default('WNI');
            $table->string('phone', 20)->nullable();
            $table->enum('family_status', ['Kepala Keluarga', 'Istri', 'Anak', 'Lainnya']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['nik', 'nkk']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
