<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('village_profiles', function (Blueprint $table) {

            if (!Schema::hasColumn('village_profiles', 'hero_image')) {
                $table->string('hero_image')->nullable()->after('logo');
            }

            if (!Schema::hasColumn('village_profiles', 'hero_title')) {
                $table->string('hero_title')->nullable()->after('hero_image');
            }

            if (!Schema::hasColumn('village_profiles', 'hero_subtitle')) {
                $table->string('hero_subtitle')->nullable()->after('hero_title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('village_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'hero_image',
                'hero_title',
                'hero_subtitle'
            ]);
        });
    }
};
