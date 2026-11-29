<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Drop existing unique index on country_code if it exists
        try {
            if (method_exists(Schema::class, 'getIndexes')) {
                $indexes = Schema::getIndexes('country_zones');
                foreach ($indexes as $index) {
                    $name = $index['name'] ?? '';
                    $cols = $index['columns'] ?? [];
                    $isUnique = $index['unique'] ?? false;
                    if ($name === 'country_zones_country_code_unique' || ($cols === ['country_code'] && $isUnique)) {
                        Schema::table('country_zones', function (Blueprint $table) use ($name) {
                            $table->dropUnique($name);
                        });
                    }
                }
            } else {
                Schema::table('country_zones', function (Blueprint $table) {
                    $table->dropUnique(['country_code']);
                });
            }
        } catch (\Throwable $e) {
            // In case of MySQL named index fallback
            try {
                DB::statement('ALTER TABLE `country_zones` DROP INDEX `country_zones_country_code_unique`');
            } catch (\Throwable $ignored) {}
            try {
                DB::statement('ALTER TABLE `country_zones` DROP INDEX `country_code`');
            } catch (\Throwable $ignored) {}
        }

        // 2. Add composite unique on [carrier_id, country_code] if not already present
        try {
            Schema::table('country_zones', function (Blueprint $table) {
                $table->unique(['carrier_id', 'country_code'], 'country_zones_carrier_country_unique');
            });
        } catch (\Throwable $e) {
            // Composite index may already exist
        }
    }

    public function down(): void
    {
        try {
            Schema::table('country_zones', function (Blueprint $table) {
                $table->dropUnique('country_zones_carrier_country_unique');
            });
        } catch (\Throwable $ignored) {}
    }
};
