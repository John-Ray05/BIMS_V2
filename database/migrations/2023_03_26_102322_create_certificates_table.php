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
        Schema::create('certificates', function (Blueprint $table) {
            $table->bigIncrements('id');

            //foreignKeys
            $table->foreignId('request_id')->nullable()->constrained()->cascadeOnDelete();

            $table->string('certificate_type', 30)->default('Barangay Certificate');
            $table->string('purpose', 250)->nullable()->default(null);
            $table->string('requestor_name', 50)->nullable()->default(null);
            $table->string('file_location', 500)->nullable()->default(null);
            $table->bigInteger('resident_id')->nullable()->default(null);
            $table->date('requested_at')->nullable()->default(null);
            $table->bigInteger('requested_by')->nullable()->default(null);
            $table->boolean('is_approved')->default(false);
            $table->date('approved_at')->nullable()->default(null);
            $table->bigInteger('approved_by')->nullable()->default(null);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
