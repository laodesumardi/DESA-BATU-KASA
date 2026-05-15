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
        // database/migrations/2024_01_01_000006_create_village_assets_table.php
        Schema::create('village_assets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // tanah, bangunan, kendaraan, inventaris
            $table->text('description')->nullable();
            $table->decimal('value', 15, 2);
            $table->string('location')->nullable();
            $table->string('status')->default('Aktif'); // Aktif, Rusak, Dihapus
            $table->string('ownership_proof')->nullable(); // bukti kepemilikan
            $table->date('acquisition_date'); // tanggal perolehan
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('village_assets');
    }
};
