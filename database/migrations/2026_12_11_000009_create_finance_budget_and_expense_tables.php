<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finance_annual_budgets', function (Blueprint $table): void {
            $table->id();
            $table->unsignedSmallInteger('year')->unique();
            $table->decimal('total_amount', 16, 2)->default(0);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('finance_monthly_budgets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('finance_annual_budget_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('month');
            $table->decimal('amount', 16, 2)->default(0);
            $table->timestamps();
            $table->unique(['finance_annual_budget_id', 'month']);
        });

        Schema::create('finance_expenses', function (Blueprint $table): void {
            $table->id();
            $table->string('transaction_number', 40)->unique();
            $table->foreignId('public_product_proposal_id')->constrained()->restrictOnDelete();
            $table->string('item_name');
            $table->text('description');
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 14, 2);
            $table->decimal('total_amount', 16, 2);
            $table->date('expense_date')->index();
            $table->string('period', 7)->index();
            $table->string('receipt_path')->nullable();
            $table->string('receipt_name')->nullable();
            $table->string('status', 20)->default('recorded');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['public_product_proposal_id', 'expense_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_expenses');
        Schema::dropIfExists('finance_monthly_budgets');
        Schema::dropIfExists('finance_annual_budgets');
    }
};
