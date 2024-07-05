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
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->enum('request_status', ['approved', 'rejected', 'pending', 'cancelled', 'new'])->default('new');
            $table->string('requested_by');
            $table->string('purpose');
            $table->date('date_requested');
            $table->boolean('is_approved');
            $table->date('date_approved');
            $table->string('approved_by');
            $table->enum('document_type', ['certificate', 'clearance', 'permit', 'cedula']);

            //foreignKeys
            $table->foreignId('document_id')->nullable()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
