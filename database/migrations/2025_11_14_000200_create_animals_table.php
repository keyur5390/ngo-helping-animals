<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            $table->string('animal_id')->unique()->nullable();
            $table->foreignId('source_call_id')->nullable()->constrained('calls')->nullOnDelete();
            $table->foreignId('owner_id')->nullable();
            $table->string('name')->nullable();
            $table->string('species')->nullable();
            $table->string('breed')->nullable();
            $table->string('color')->nullable();
            $table->string('gender')->nullable();
            $table->string('age_category')->nullable();
            $table->string('weight')->nullable();
            $table->string('arrival_condition')->nullable();
            $table->json('photos')->nullable();
            $table->foreignId('kennel_id')->nullable()->constrained('kennels')->nullOnDelete();
            $table->enum('status',['incoming','in_kennel','under_treatment','ready_for_release','released','deceased'])->default('incoming');
            $table->timestamp('arrival_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('animals');
    }
};