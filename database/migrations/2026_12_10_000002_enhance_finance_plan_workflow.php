<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('finance_submissions', function (Blueprint $table): void {
            $table->index('finance_period_id');
        });

        Schema::table('finance_submissions', function (Blueprint $table): void {
            $table->dropUnique(['finance_period_id', 'slot']);
        });

        Schema::table('finance_submissions', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->after('finance_period_id')->constrained()->nullOnDelete();
            $table->string('state')->default('submitted')->after('disbursement_status');
            $table->timestamp('submitted_at')->nullable()->after('state');
            $table->timestamp('returned_at')->nullable()->after('submitted_at');
            $table->text('return_note')->nullable()->after('returned_at');
            $table->string('approved_unit_by')->nullable()->after('approved_unit');
            $table->timestamp('approved_unit_at')->nullable()->after('approved_unit_by');
            $table->string('approved_finance_by')->nullable()->after('approved_finance');
            $table->timestamp('approved_finance_at')->nullable()->after('approved_finance_by');
            $table->string('approved_foundation_by')->nullable()->after('approved_foundation');
            $table->timestamp('approved_foundation_at')->nullable()->after('approved_foundation_by');
            $table->unique(['finance_period_id', 'user_id', 'slot']);
        });

        Schema::create('finance_activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('finance_submission_id')->constrained('finance_submissions')->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_name');
            $table->string('event');
            $table->json('details')->nullable();
            $table->timestamps();
            $table->index(['finance_submission_id', 'created_at']);
        });
    }

    public function down(): void
    {
    }
};
