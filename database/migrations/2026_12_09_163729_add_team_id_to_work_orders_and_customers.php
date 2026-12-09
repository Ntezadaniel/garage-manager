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
        Schema::table('work_orders', function (Blueprint $table) {
            $table->foreignId('team_id')->nullable()->constrained()->nullOnDelete()->after('id');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->foreignId('team_id')->nullable()->constrained()->nullOnDelete()->after('id');
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->foreignId('team_id')->nullable()->constrained()->nullOnDelete()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            $table->dropForeignIdFor('team_id');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeignIdFor('team_id');
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropForeignIdFor('team_id');
        });
    }
};