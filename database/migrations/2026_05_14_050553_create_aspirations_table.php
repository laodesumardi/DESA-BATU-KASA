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
        // database/migrations/2024_01_01_000011_create_aspirations_table.php
        Schema::create('aspirations', function (Blueprint $table) {
            $table->id();
            $table->string('submitter_name');
            $table->string('phone', 20)->nullable();
            $table->text('message');
            $table->enum('category', ['suggestion', 'criticism', 'complaint', 'proposal']);
            $table->enum('status', ['pending', 'processed', 'responded', 'closed'])->default('pending');
            $table->text('response')->nullable();
            $table->foreignId('responded_by')->nullable()->constrained('users');
            $table->date('response_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirations');
    }
};
