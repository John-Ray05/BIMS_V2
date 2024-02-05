<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('medical_profiles', function (Blueprint $table) {
            $table->id();
            // foreignKeys
            $table->foreignId('resident_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('medical_condition_id')->nullable()->constrained()->cascadeOnDelete();

            $table->string('doctor');
            $table->string('hospital');
            $table->enum('status', ['under medication', 'healed', 'diagnosed']);
            $table->year('year_diagnosed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_profiles');
    }
};
