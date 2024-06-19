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
        Schema::create('residents', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('extension_name')->nullable();
            $table->string('nickname')->nullable();
            $table->date('birthdate')->nullable();
            $table->string('address', 500)->nullable();
            $table->tinyInteger('sector_number')->default(1);
            $table->string('birthplace', 100)->nullable();
            $table->enum('sex', ['Male', 'Female']);
            $table->boolean('is_voter')->default(true);
            $table->string('religion', 200)->nullable();
            $table->enum('civil_status', ['married', 'single', 'divorced', 'separated', 'widowed']);
            $table->string('contact_num', 30)->nullable();
            $table->enum('educational_attainment', ['no_schooling', 'primary', 'secondary', 'high_school', 'vocational', 'associate', 'bachelor', 'master', 'doctorate']);
            $table->string('health_status', 200)->nullable();
            $table->string('avatar', 500)->nullable();
            $table->boolean('is_labor_force')->default(false);
            $table->boolean('is_unemployed')->default(false);
            $table->boolean('is_out_of_school_youth')->default(false);
            $table->boolean('is_out_of_school_children')->default(false);
            $table->boolean('is_person_with_disability')->default(false);
            $table->boolean('is_overseas_filipino_worker')->default(false);
            $table->boolean('is_solo_parent')->default(false);
            $table->boolean('is_indigenous_people')->default(false);
            //foreignKeys
            $table->foreignId('household_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('family_member_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('family_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('occupation_id')->nullable()->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->timestamp('archived_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
