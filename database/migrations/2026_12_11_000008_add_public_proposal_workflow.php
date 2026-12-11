<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('public_proposal_periods')) {
            Schema::create('public_proposal_periods', function (Blueprint $table): void {
                $table->id();
                $table->string('month', 7)->unique();
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('public_product_proposals', 'phone')) {
            Schema::table('public_product_proposals', function (Blueprint $table): void {
                $table->string('phone', 32)->nullable();
                $table->foreignId('public_proposal_period_id')->nullable()->constrained()->nullOnDelete();
                $table->unsignedTinyInteger('slot')->nullable();
                $table->boolean('approved_unit')->default(false);
                $table->string('approved_unit_by')->nullable();
                $table->timestamp('approved_unit_at')->nullable();
                $table->text('approved_unit_note')->nullable();
                $table->boolean('approved_finance')->default(false);
                $table->string('approved_finance_by')->nullable();
                $table->timestamp('approved_finance_at')->nullable();
                $table->text('approved_finance_note')->nullable();
                $table->boolean('approved_foundation')->default(false);
                $table->string('approved_foundation_by')->nullable();
                $table->timestamp('approved_foundation_at')->nullable();
                $table->text('approved_foundation_note')->nullable();
                $table->string('disbursement_status', 30)->default('tidak bisa dicairkan');
                $table->decimal('disbursed_amount', 14, 2)->nullable();
                $table->date('disbursed_at')->nullable();
                $table->string('result_attachment_path')->nullable();
                $table->string('result_attachment_name')->nullable();
                $table->string('email_status', 20)->default('not_sent');
                $table->timestamp('email_sent_at')->nullable();
                $table->text('email_error')->nullable();
                $table->index(['public_proposal_period_id', 'slot']);
            });
        }

        if (! Schema::hasTable('public_product_proposal_items')) {
            Schema::create('public_product_proposal_items', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('public_product_proposal_id')->constrained('public_product_proposals', indexName: 'ppi_proposal_fk')->cascadeOnDelete();
                $table->string('name');
                $table->decimal('requested_amount', 14, 2)->default(0);
                $table->text('description');
                $table->boolean('approved')->default(false);
                $table->decimal('approved_amount', 14, 2)->nullable();
                $table->timestamps();
                $table->index(['public_product_proposal_id', 'approved'], 'ppi_prop_approved_idx');
            });
        }
        if (! Schema::hasIndex('public_product_proposal_items', 'ppi_prop_approved_idx')) {
            Schema::table('public_product_proposal_items', function (Blueprint $table): void {
                $table->index(['public_product_proposal_id', 'approved'], 'ppi_prop_approved_idx');
            });
        }

        if (! Schema::hasTable('public_product_proposal_activities')) {
            Schema::create('public_product_proposal_activities', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('public_product_proposal_id');
                $table->foreignId('actor_id')->nullable();
                $table->string('actor_name');
                $table->string('event');
                $table->json('details')->nullable();
                $table->timestamps();
            });
        }
        if (! Schema::hasIndex('public_product_proposal_activities', 'ppa_proposal_fk')) {
            Schema::table('public_product_proposal_activities', function (Blueprint $table): void {
                $table->foreign('public_product_proposal_id', 'ppa_proposal_fk')->references('id')->on('public_product_proposals')->cascadeOnDelete();
            });
        }
        if (! Schema::hasIndex('public_product_proposal_activities', 'ppa_actor_fk')) {
            Schema::table('public_product_proposal_activities', function (Blueprint $table): void {
                $table->foreign('actor_id', 'ppa_actor_fk')->references('id')->on('users')->nullOnDelete();
            });
        }
        if (! Schema::hasIndex('public_product_proposal_activities', 'ppa_proposal_created_idx')) {
            Schema::table('public_product_proposal_activities', function (Blueprint $table): void {
                $table->index(['public_product_proposal_id', 'created_at'], 'ppa_proposal_created_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('public_product_proposal_activities');
        Schema::dropIfExists('public_product_proposal_items');
        if (Schema::hasColumn('public_product_proposals', 'phone')) {
            Schema::table('public_product_proposals', function (Blueprint $table): void {
                $table->dropForeign(['public_proposal_period_id']);
                $table->dropColumn([
                    'phone', 'public_proposal_period_id', 'slot', 'approved_unit', 'approved_unit_by',
                    'approved_unit_at', 'approved_unit_note', 'approved_finance', 'approved_finance_by',
                    'approved_finance_at', 'approved_finance_note', 'approved_foundation',
                    'approved_foundation_by', 'approved_foundation_at', 'approved_foundation_note',
                    'disbursement_status', 'disbursed_amount', 'disbursed_at', 'result_attachment_path',
                    'result_attachment_name', 'email_status', 'email_sent_at', 'email_error',
                ]);
            });
        }
        Schema::dropIfExists('public_proposal_periods');
    }
};
