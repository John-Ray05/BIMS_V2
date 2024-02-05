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
        Schema::rename('occupation_resident', 'residents_occupations');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('residents_occupations', 'occupation_resident');
    }
};
