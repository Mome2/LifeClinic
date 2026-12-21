<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prebuilt_conditions', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar', 150)->index();
            $table->string('name_en', 150)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar', 150);
            $table->string('name_en', 150)->nullable();
            $table->string('phone', 20);
            $table->string('phone_2', 20)->nullable();
            $table->enum('gender', ['male', 'female']);
            $table->date('date_of_birth');
            $table->string('national_id', 14)->unique()->nullable();
            $table->string('address', 255)->nullable();
            $table->string('job_title', 50)->nullable();
            $table->foreignId('condition_id')->nullable()->constrained('prebuilt_conditions');
            $table->string('medical_condition', 255)->nullable();
            $table->json('medical_procedures')->nullable();
            $table->string('current_medications', 255)->nullable();
            $table->string('referral_source', 50)->nullable();
            $table->string('referral_details', 255)->nullable();
            $table->string('emergency_contact_name', 150)->nullable();
            $table->string('emergency_contact_phone', 20)->nullable();
            $table->boolean('is_active')->default(1);
            $table->timestampsTz();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->softDeletesTz();
            $table->foreignId('deleted_by')->nullable()->constrained('users');

            $table->index('name_ar');
            $table->index('name_en');
            $table->index('phone');
            $table->index('is_active');
            $table->index('created_at');
        });

        Schema::create('patient_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->restrictOnDelete();
            $table->date('visit_date');
            $table->text('diagnosis')->nullable();
            $table->text('treatment')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->timestampsTz();

            $table->index(['patient_id', 'visit_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prebuilt_conditions');
        Schema::dropIfExists('patient_visits');
        Schema::dropIfExists('patients');
    }
};
