<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('finance_expenses', function (Blueprint $table): void {
            $table->foreignId('public_product_proposal_id')->nullable()->change();
            $table->foreignId('product_id')->nullable()->after('public_product_proposal_id')->constrained()->nullOnDelete();
            $table->string('product_name')->nullable();
            $table->string('activity_name')->nullable();
            $table->string('category', 100)->default('Operasional');
            $table->string('source', 30)->default('proposal');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
        });

        Schema::create('finance_incomes', function (Blueprint $table): void {
            $table->id();
            $table->string('transaction_number', 40)->unique();
            $table->date('income_date')->index();
            $table->string('period', 7)->index();
            $table->string('source_name');
            $table->string('category', 100);
            $table->decimal('amount', 16, 2);
            $table->text('description')->nullable();
            $table->string('receipt_path')->nullable();
            $table->string('receipt_name')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('finance_budget_allocations', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('type', 30)->default('product');
            $table->string('category', 100);
            $table->unsignedSmallInteger('year')->index();
            $table->unsignedTinyInteger('month')->nullable();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name')->nullable();
            $table->decimal('amount', 16, 2);
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('finance_cash_settings', function (Blueprint $table): void {
            $table->id();
            $table->decimal('opening_balance', 16, 2)->default(0);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_cash_settings');
        Schema::dropIfExists('finance_budget_allocations');
        Schema::dropIfExists('finance_incomes');
        Schema::table('finance_expenses', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropConstrainedForeignId('updated_by');
            $table->dropConstrainedForeignId('product_id');
            $table->dropColumn(['product_name', 'activity_name', 'category', 'source']);
        });
    }
};
