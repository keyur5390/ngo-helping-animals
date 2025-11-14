<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('calls', function (Blueprint $table) {
            $table->id();
            $table->string('caller_name')->nullable();
            $table->string('caller_phone')->nullable();
            $table->decimal('location_lat', 10, 7)->nullable();
            $table->decimal('location_lng', 10, 7)->nullable();
            $table->string('animal_type')->nullable();
            $table->text('description')->nullable();
            $table->enum('urgency',['low','medium','high','critical'])->default('low');
            $table->json('media')->nullable();
            $table->enum('status',['new','pending_verification','verified','dispatched','resolved','false_alarm'])->default('new');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('calls');
    }
};