<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sourcing_request_items', function (Blueprint $table) {
            if (! Schema::hasColumn('sourcing_request_items', 'quantity')) {
                $table->unsignedInteger('quantity')->default(1)->after('product_description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sourcing_request_items', function (Blueprint $table) {
            if (Schema::hasColumn('sourcing_request_items', 'quantity')) {
                $table->dropColumn('quantity');
            }
        });
    }
};
