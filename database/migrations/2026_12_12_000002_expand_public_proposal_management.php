<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('public_proposal_periods', function (Blueprint $table): void {
            if (! Schema::hasColumn('public_proposal_periods', 'quota')) {
                $table->unsignedSmallInteger('quota')->default(3);
            }
            if (! Schema::hasColumn('public_proposal_periods', 'is_open')) {
                $table->boolean('is_open')->default(true);
            }
        });

        Schema::table('public_product_proposals', function (Blueprint $table): void {
            if (! Schema::hasColumn('public_product_proposals', 'number')) {
                $table->string('number', 32)->nullable()->unique();
            }
            if (! Schema::hasColumn('public_product_proposals', 'archived_at')) {
                $table->timestamp('archived_at')->nullable()->index();
            }
            if (! Schema::hasColumn('public_product_proposals', 'archive_note')) {
                $table->string('archive_note', 500)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('public_product_proposals', function (Blueprint $table): void {
            $table->dropColumn(['number', 'archived_at', 'archive_note']);
        });
        Schema::table('public_proposal_periods', function (Blueprint $table): void {
            $table->dropColumn(['quota', 'is_open']);
        });
    }
};
