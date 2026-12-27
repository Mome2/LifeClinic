<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('public_appointment_requests', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name', 120);
            $table->string('phone', 25);
            $table->string('whatsapp', 25)->nullable();
            $table->string('service', 80);
            $table->date('date');
            $table->time('time');
            $table->foreignId('branch_id')->constrained('branches');
            $table->text('message')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_appointment_requests');
    }
};
