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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('title');

            // Foreign key for complainant
            $table->string('complainant');
            $table->string('complainant_address');

            // Foreign key for assailant
            $table->string('assailant');
            $table->string('assailant_address');

            $table->string('type_of_complaint');
            $table->string('incident_location');
            $table->text('report_description');
            $table->text('action_taken');
            $table->string('complaint_photo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
