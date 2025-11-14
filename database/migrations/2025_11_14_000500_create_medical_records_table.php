<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('animal_id')->constrained('animals')->cascadeOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('entry_type')->nullable();
            $table->string('diagnosis')->nullable();
            $table->json('treatment')->nullable();
            $table->json('medications')->nullable();
            $table->json('tests_ordered')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status',['critical','stable','recovering','ready_for_release','deceased'])->nullable();
            $table->json('vitals')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('medical_records');
    }
};