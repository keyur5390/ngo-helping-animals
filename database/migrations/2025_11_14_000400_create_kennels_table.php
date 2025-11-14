<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('kennels', function (Blueprint $table) {
            $table->id();
            $table->string('kennel_code')->unique();
            $table->string('species_type')->nullable();
            $table->integer('capacity')->default(1);
            $table->integer('current_occupancy')->default(0);
            $table->string('location')->nullable();
            $table->string('size')->nullable();
            $table->json('features')->nullable();
            $table->enum('status',['available','occupied','maintenance','quarantine'])->default('available');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kennels');
    }
};