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
        Schema::create('cash_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['income', 'expense']);
            $table->enum('category', [
                'parts_purchase',
                'service_revenue',
                'rent',
                'utilities',
                'salaries',
                'fuel',
                'tools_equipment',
                'insurance',
                'marketing',
                'other_income',
                'other_expense'
            ]);
            $table->string('description');
            $table->unsignedBigInteger('amount'); // UGX in smallest unit (no cents)
            $table->date('transaction_date');
            $table->foreignId('work_order_id')->nullable()->constrained()->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['team_id', 'transaction_date']);
            $table->index(['team_id', 'type']);
            $table->index(['team_id', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_transactions');
    }
};