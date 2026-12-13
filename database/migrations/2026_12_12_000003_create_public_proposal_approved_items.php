<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('public_product_proposal_approved_items')) {
            Schema::create('public_product_proposal_approved_items', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('public_product_proposal_id');
                $table->unsignedBigInteger('public_product_proposal_item_id')->nullable();
                $table->string('name');
                $table->unsignedInteger('quantity')->default(1);
                $table->decimal('unit_price', 14, 2);
                $table->decimal('total_amount', 16, 2);
                $table->text('description')->nullable();
                $table->timestamps();
                $table->index('public_product_proposal_id', 'pppai_proposal_idx');
                $table->index('public_product_proposal_item_id', 'pppai_item_idx');
                $table->index(['public_product_proposal_id', 'public_product_proposal_item_id'], 'pppai_proposal_item_idx');
            });
        }

        $foreignKeys = collect(Schema::getForeignKeys('public_product_proposal_approved_items'))->pluck('name');
        if (! $foreignKeys->contains('pppai_proposal_fk')) {
            Schema::table('public_product_proposal_approved_items', function (Blueprint $table): void {
                $table->foreign('public_product_proposal_id', 'pppai_proposal_fk')
                    ->references('id')->on('public_product_proposals')->cascadeOnDelete();
            });
        }
        if (! $foreignKeys->contains('pppai_item_fk')) {
            Schema::table('public_product_proposal_approved_items', function (Blueprint $table): void {
                $table->foreign('public_product_proposal_item_id', 'pppai_item_fk')
                    ->references('id')->on('public_product_proposal_items')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('public_product_proposal_approved_items');
    }
};
