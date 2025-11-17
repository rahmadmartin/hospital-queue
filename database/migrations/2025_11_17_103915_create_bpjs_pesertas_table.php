<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bpjs_pesertas', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 20)->unique();
            $table->string('no_kartu', 20)->unique();
            $table->string('nama');
            $table->date('tgl_lahir');
            $table->enum('status_kepesertaan', ['aktif', 'tidak_aktif'])->default('aktif');
            $table->string('kelas', 2);
            $table->string('faskes_rujukan');
            $table->timestamps();

            $table->index('nik');
            $table->index('no_kartu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bpjs_pesertas');
    }
};
