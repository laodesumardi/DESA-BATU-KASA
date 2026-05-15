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
        // database/migrations/2024_01_01_000015_create_emergency_contacts_table.php
        Schema::create('emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('institution');
            $table->string('phone', 20);
            $table->string('address')->nullable();
            $table->enum('type', ['police', 'military', 'health', 'fire', 'disaster']);
            $table->integer('order_number')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emergency_contacts');
    }
};
