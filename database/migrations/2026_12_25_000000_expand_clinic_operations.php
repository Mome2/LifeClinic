<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            $table->string('origin_type', 30)->default('clinic');
            $table->string('referring_doctor_name', 150)->nullable();
            $table->string('referring_doctor_phone', 30)->nullable();
        });

        Schema::table('branches', function (Blueprint $table): void {
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->unsignedInteger('attendance_radius_m')->default(200);
        });

        Schema::create('insurance_companies', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('patient_insurances', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('insurance_company_id')->constrained()->restrictOnDelete();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->string('member_number', 100);
            $table->string('policy_number', 100)->nullable();
            $table->string('authorization_number', 100)->nullable();
            $table->unsignedInteger('authorized_visits')->nullable();
            $table->unsignedInteger('visits_used')->default(0);
            $table->decimal('coverage_amount', 12, 2)->nullable();
            $table->string('claim_status', 30)->default('not_submitted');
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
            $table->index(['patient_id', 'is_active']);
        });

        Schema::create('patient_packages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->foreignId('service_package_id')->constrained()->restrictOnDelete();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->restrictOnDelete();
            $table->unsignedInteger('sessions_purchased');
            $table->unsignedInteger('sessions_used')->default(0);
            $table->decimal('price', 12, 2);
            $table->date('starts_at');
            $table->date('expires_at')->nullable();
            $table->string('status', 20)->default('active');
            $table->text('notes')->nullable();
            $table->timestampsTz();
            $table->index(['patient_id', 'status']);
            $table->index(['branch_id', 'status']);
        });

        Schema::create('service_package_services', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('service_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('sessions_included')->default(1);
            $table->timestampsTz();
            $table->unique(['service_package_id', 'service_id']);
        });

        Schema::table('patient_visits', function (Blueprint $table): void {
            $table->string('visit_type', 30)->default('legacy');
            $table->string('status', 30)->default('completed');
            $table->dateTimeTz('scheduled_at')->nullable();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('patient_package_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('patient_insurance_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTimeTz('checked_in_at')->nullable();
            $table->dateTimeTz('started_at')->nullable();
            $table->dateTimeTz('completed_at')->nullable();
            $table->string('room', 80)->nullable();
            $table->text('evaluation_findings')->nullable();
            $table->text('treatment_plan')->nullable();
            $table->index(['branch_id', 'scheduled_at', 'status']);
            $table->index(['patient_id', 'visit_type', 'status']);
        });

        Schema::create('patient_visit_services', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_visit_id')->constrained('patient_visits')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->text('notes')->nullable();
            $table->timestampsTz();
            $table->unique(['patient_visit_id', 'service_id']);
        });

        Schema::create('lab_orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->foreignId('patient_visit_id')->nullable()->constrained('patient_visits')->nullOnDelete();
            $table->foreignId('ordered_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('test_name', 180);
            $table->text('order_notes')->nullable();
            $table->string('status', 30)->default('pending');
            $table->text('result_notes')->nullable();
            $table->string('result_path')->nullable();
            $table->dateTimeTz('ordered_at');
            $table->dateTimeTz('results_received_at')->nullable();
            $table->dateTimeTz('reviewed_at')->nullable();
            $table->timestampsTz();
            $table->index(['patient_id', 'status']);
        });

        Schema::create('invoices', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('patient_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('patient_insurance_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->foreignId('issued_by')->constrained('users')->restrictOnDelete();
            $table->string('invoice_number', 40)->unique();
            $table->date('issued_at');
            $table->date('due_at')->nullable();
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->string('currency', 3)->default('EGP');
            $table->string('status', 20)->default('unpaid');
            $table->text('notes')->nullable();
            $table->timestampsTz();
            $table->index(['branch_id', 'issued_at', 'status']);
        });

        Schema::create('invoice_payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->foreignId('received_by')->constrained('users')->restrictOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('method', 30)->default('cash');
            $table->string('reference', 100)->nullable();
            $table->dateTimeTz('paid_at');
            $table->text('notes')->nullable();
            $table->timestampsTz();
        });

        Schema::create('inventory_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->string('name_ar', 150);
            $table->string('name_en', 150);
            $table->string('sku', 80)->nullable();
            $table->string('unit', 40);
            $table->decimal('quantity', 12, 3)->default(0);
            $table->decimal('min_quantity', 12, 3)->default(0);
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->unique(['branch_id', 'sku']);
            $table->index(['branch_id', 'is_active']);
        });

        Schema::create('purchases', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('supplier');
            $table->string('reference', 100)->nullable();
            $table->date('purchased_at');
            $table->decimal('total', 12, 2)->default(0);
            $table->string('status', 20)->default('pending');
            $table->text('notes')->nullable();
            $table->timestampsTz();
            $table->index(['branch_id', 'purchased_at', 'status']);
        });

        Schema::create('purchase_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('purchase_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->foreignId('inventory_item_id')->constrained()->restrictOnDelete();
            $table->decimal('quantity', 12, 3);
            $table->decimal('unit_cost', 12, 2);
            $table->decimal('line_total', 12, 2);
            $table->boolean('stock_applied')->default(false);
            $table->timestampsTz();
        });

        Schema::create('attendance_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->date('work_date');
            $table->dateTimeTz('check_in_at')->nullable();
            $table->dateTimeTz('check_out_at')->nullable();
            $table->decimal('check_in_latitude', 10, 7)->nullable();
            $table->decimal('check_in_longitude', 10, 7)->nullable();
            $table->unsignedInteger('check_in_accuracy_m')->nullable();
            $table->decimal('check_out_latitude', 10, 7)->nullable();
            $table->decimal('check_out_longitude', 10, 7)->nullable();
            $table->unsignedInteger('check_out_accuracy_m')->nullable();
            $table->string('method', 20)->default('gps');
            $table->foreignId('corrected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestampsTz();
            $table->unique(['user_id', 'work_date']);
            $table->index(['branch_id', 'work_date']);
        });

        Schema::create('payroll_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->string('month', 7);
            $table->decimal('base_salary', 12, 2)->default(0);
            $table->decimal('bonuses', 12, 2)->default(0);
            $table->decimal('deductions', 12, 2)->default(0);
            $table->decimal('net_salary', 12, 2)->default(0);
            $table->string('status', 20)->default('draft');
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTimeTz('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestampsTz();
            $table->unique(['user_id', 'month']);
            $table->index(['branch_id', 'month', 'status']);
        });

        Schema::create('activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event', 80);
            $table->string('subject_type', 120);
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('changed_fields')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestampsTz();
            $table->index(['subject_type', 'subject_id']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('payroll_records');
        Schema::dropIfExists('attendance_records');
        Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases');
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('invoice_payments');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('lab_orders');
        Schema::dropIfExists('patient_visit_services');
        Schema::table('patient_visits', function (Blueprint $table): void {
            $table->dropIndex(['branch_id', 'scheduled_at', 'status']);
            $table->dropIndex(['patient_id', 'visit_type', 'status']);
            $table->dropConstrainedForeignId('patient_package_id');
            $table->dropConstrainedForeignId('patient_insurance_id');
            $table->dropConstrainedForeignId('created_by');
            $table->dropConstrainedForeignId('branch_id');
            $table->dropColumn([
                'visit_type', 'status', 'scheduled_at', 'checked_in_at', 'started_at',
                'completed_at', 'room', 'evaluation_findings', 'treatment_plan',
            ]);
        });
        Schema::dropIfExists('service_package_services');
        Schema::dropIfExists('patient_packages');
        Schema::dropIfExists('patient_insurances');
        Schema::dropIfExists('insurance_companies');
        Schema::table('branches', function (Blueprint $table): void {
            $table->dropColumn(['latitude', 'longitude', 'attendance_radius_m']);
        });
        Schema::table('patients', function (Blueprint $table): void {
            $table->dropColumn(['origin_type', 'referring_doctor_name', 'referring_doctor_phone']);
        });
    }
};
