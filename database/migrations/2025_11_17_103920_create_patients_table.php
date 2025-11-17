<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            $table->string('nik', 20)->unique();
            $table->string('bpjs_number', 20)->nullable()->unique();
            $table->date('date_of_birth');
            $table->enum('bpjs_status', ['aktif', 'tidak_aktif', 'tidak_terdaftar'])->default('tidak_terdaftar');
            $table->string('bpjs_class', 2)->nullable();
            $table->string('faskes_rujukan')->nullable();
            $table->text('address');
            $table->timestamp('bpjs_verified_at')->nullable();
            $table->timestamps();

            $table->index('nik');
            $table->index('bpjs_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
