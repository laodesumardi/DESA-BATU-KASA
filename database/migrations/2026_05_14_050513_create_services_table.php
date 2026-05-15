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
        // database/migrations/2024_01_01_000009_create_services_table.php
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // jenis layanan
            $table->text('requirements')->nullable(); // persyaratan
            $table->text('procedure')->nullable(); // prosedur
            $table->decimal('fee', 10, 2)->default(0); // biaya
            $table->integer('processing_days')->default(3); // hari proses
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
