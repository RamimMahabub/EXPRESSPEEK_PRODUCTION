<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sourcing_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('sourcing_requests', 'weight')) {
                $table->decimal('weight', 10, 2)->nullable()->after('carrier_name');
            }
            if (! Schema::hasColumn('sourcing_requests', 'total_packages')) {
                $table->unsignedInteger('total_packages')->default(1)->after('weight');
            }
            if (! Schema::hasColumn('sourcing_requests', 'dimensions')) {
                $table->string('dimensions', 100)->nullable()->after('total_packages');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sourcing_requests', function (Blueprint $table) {
            $cols = array_values(array_filter(
                ['weight', 'total_packages', 'dimensions'],
                fn (string $col) => Schema::hasColumn('sourcing_requests', $col)
            ));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
