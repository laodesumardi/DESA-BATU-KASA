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
        // database/migrations/2024_01_01_000004_create_government_structures_table.php
        Schema::create('government_structures', function (Blueprint $table) {
            $table->id();
            $table->string('position'); // jabatan
            $table->string('name');
            $table->string('nip')->nullable();
            $table->string('photo')->nullable();
            $table->text('duties')->nullable(); // tugas pokok
            $table->integer('order_number')->default(0);
            $table->enum('type', ['desa', 'bpd', 'lembaga', 'rt_rw']);
            $table->foreignId('parent_id')->nullable()->constrained('government_structures');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('government_structures');
    }
};
