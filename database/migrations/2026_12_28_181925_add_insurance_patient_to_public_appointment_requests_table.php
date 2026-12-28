<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('public_appointment_requests', function (Blueprint $table) {
            $table->boolean('is_insurance_patient')->default(false)->after('message');
        });
    }

    public function down(): void
    {
        Schema::table('public_appointment_requests', function (Blueprint $table) {
            $table->dropColumn('is_insurance_patient');
        });
    }
};
