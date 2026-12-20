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
        Schema::create('clinics', function (Blueprint $table) {
            $table->id();

            $table->string('name_ar');
            $table->string('name_en');

            $table->string('email')->nullable();

            // Reserved for future use. Public phone numbers currently come from branches.
            $table->json('phones')->nullable();

            // Main clinic working hours.
            $table->text('hours_ar')->nullable();
            $table->text('hours_en')->nullable();

            $table->timestampsTz();
            $table->softDeletesTz();
            $table->foreignId('deleted_by')->nullable()->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinics');
    }
};
