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
        // database/migrations/2024_01_01_000005_create_village_budgets_table.php
        Schema::create('village_budgets', function (Blueprint $table) {
            $table->id();
            $table->year('year');
            $table->enum('type', ['income', 'expenditure']); // pendapatan/pengeluaran
            $table->string('category'); // kategori
            $table->string('description');
            $table->decimal('amount', 15, 2);
            $table->decimal('realization', 15, 2)->default(0);
            $table->string('source')->nullable(); // sumber dana
            $table->date('date')->nullable();
            $table->string('document_file')->nullable(); // bukti dokumen
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('village_budgets');
    }
};
