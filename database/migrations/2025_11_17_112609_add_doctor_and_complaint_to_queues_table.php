<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('queues', function (Blueprint $table) {
            $table->foreignId('doctor_id')->nullable()->constrained()->onDelete('set null')->after('department_id');
            $table->text('complaint')->nullable()->after('visit_type');
        });
    }

    public function down(): void
    {
        Schema::table('queues', function (Blueprint $table) {
            $table->dropForeignKeyIfExists('queues_doctor_id_foreign');
            $table->dropColumn('doctor_id');
            $table->dropColumn('complaint');
        });
    }
};
