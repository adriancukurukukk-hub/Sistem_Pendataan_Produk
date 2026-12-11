<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('public_product_proposals', function (Blueprint $table): void {
            if (! Schema::hasColumn('public_product_proposals', 'review_notes')) {
                $table->text('review_notes')->nullable();
            }
            if (! Schema::hasColumn('public_product_proposals', 'approved_budget')) {
                $table->decimal('approved_budget', 14, 2)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('public_product_proposals', function (Blueprint $table): void {
            foreach (['review_notes', 'approved_budget'] as $column) {
                if (Schema::hasColumn('public_product_proposals', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
