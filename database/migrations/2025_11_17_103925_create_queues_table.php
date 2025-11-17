<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->string('ticket_number');
            $table->enum('status', ['waiting', 'in_service', 'completed', 'no_show', 'cancelled'])->default('waiting');
            $table->enum('visit_type', ['urgent', 'regular'])->default('regular');
            $table->integer('estimated_wait_time')->nullable();
            $table->string('current_serving_number')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index('patient_id');
            $table->index('department_id');
            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
