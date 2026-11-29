<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixRatesTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('rates');
        
        Schema::create('rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rate_type_id')->constrained()->onDelete('cascade');
            $table->string('zone_name');
            $table->decimal('weight', 8, 2);
            $table->decimal('price', 8, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        // Revert to old
        Schema::dropIfExists('rates');
        Schema::create('rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rate_type_id')->constrained()->onDelete('cascade');
            $table->foreignId('zone_id')->constrained()->onDelete('cascade');
            $table->string('type')->default('document');
            $table->decimal('weight_up_to', 8, 2);
            $table->decimal('price', 8, 2);
            $table->timestamps();
        });
    }
}
