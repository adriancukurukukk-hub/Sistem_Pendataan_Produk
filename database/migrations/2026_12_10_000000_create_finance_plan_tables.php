<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finance_periods', function (Blueprint $table): void {
            $table->id();
            $table->string('month', 7)->unique();
            $table->timestamps();
        });

        Schema::create('finance_submissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('finance_period_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('slot');
            $table->decimal('amount', 16, 2)->default(0);
            $table->boolean('approved_unit')->default(false);
            $table->boolean('approved_finance')->default(false);
            $table->boolean('approved_foundation')->default(false);
            $table->string('disbursement_status')->default('tidak bisa dicairkan');
            $table->timestamps();
            $table->unique(['finance_period_id', 'slot']);
        });

        Schema::create('finance_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('finance_submission_id')->constrained('finance_submissions')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('price', 14, 2);
            $table->text('description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_items');
        Schema::dropIfExists('finance_submissions');
        Schema::dropIfExists('finance_periods');
    }
};
