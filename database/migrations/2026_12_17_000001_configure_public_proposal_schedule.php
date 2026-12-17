<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('public_proposal_periods', function (Blueprint $table): void {
            if (! Schema::hasColumn('public_proposal_periods', 'starts_at')) {
                $table->timestamp('starts_at')->nullable();
            }
            if (! Schema::hasColumn('public_proposal_periods', 'ends_at')) {
                $table->timestamp('ends_at')->nullable();
            }
            if (! Schema::hasColumn('public_proposal_periods', 'is_unlimited')) {
                $table->boolean('is_unlimited')->default(false);
            }
        });

        if (Schema::hasColumn('public_product_proposals', 'slot')) {
            Schema::table('public_product_proposals', function (Blueprint $table): void {
                $table->unsignedInteger('slot')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        Schema::table('public_proposal_periods', function (Blueprint $table): void {
            $table->dropColumn(['starts_at', 'ends_at', 'is_unlimited']);
        });

        // Keep the wider slot column so submissions beyond 255 remain intact.
    }
};
