<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bpjs_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->nullable()->constrained()->onDelete('set null');
            $table->string('nik', 20);
            $table->string('request_type', 50);
            $table->enum('response_status', ['success', 'failed', 'not_found'])->default('failed');
            $table->json('response_data')->nullable();
            $table->timestamps();

            $table->index('nik');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bpjs_logs');
    }
};
