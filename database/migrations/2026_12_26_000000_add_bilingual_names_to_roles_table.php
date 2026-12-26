<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table): void {
            $table->string('name_ar')->nullable();
            $table->string('name_en')->nullable();
        });

        DB::table('roles')->whereNull('name_en')->update([
            'name_en' => DB::raw('name'),
        ]);
        DB::table('roles')->whereNull('name_ar')->update([
            'name_ar' => DB::raw('name'),
        ]);
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table): void {
            $table->dropColumn(['name_ar', 'name_en']);
        });
    }
};
