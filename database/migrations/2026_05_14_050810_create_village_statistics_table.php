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
        // database/migrations/2024_01_01_000017_create_village_statistics_table.php
        Schema::create('village_statistics', function (Blueprint $table) {
            $table->id();
            $table->string('category'); // pendidikan, pekerjaan, agama, dll
            $table->string('subcategory');
            $table->integer('count');
            $table->year('year');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('village_statistics');
    }
};
