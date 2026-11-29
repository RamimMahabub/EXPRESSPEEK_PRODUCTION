<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShipmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('carrier_id')->constrained()->onDelete('cascade');
            $table->foreignId('rate_type_id')->nullable()->constrained()->onDelete('set null');
            $table->date('date');
            $table->string('description');
            $table->string('awb_number');
            $table->string('buyer')->nullable();
            $table->string('country');
            $table->decimal('weight', 8, 2);
            $table->decimal('base_amount', 10, 2); // USD
            $table->decimal('premium_charge', 10, 2)->default(0); // USD
            $table->decimal('fuel_charge', 10, 2)->default(0); // USD
            $table->decimal('duty_tax', 10, 2)->default(0); // USD
            $table->decimal('total_amount', 10, 2); // USD
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('shipments');
    }
}
