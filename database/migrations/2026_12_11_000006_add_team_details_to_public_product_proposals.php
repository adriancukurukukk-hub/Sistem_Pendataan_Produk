<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('public_product_proposals', function (Blueprint $table): void {
            if (! Schema::hasColumn('public_product_proposals', 'team_leader')) {
                $table->string('team_leader')->nullable();
            }
            if (! Schema::hasColumn('public_product_proposals', 'team_members')) {
                $table->text('team_members')->nullable();
            }
            if (! Schema::hasColumn('public_product_proposals', 'study_program')) {
                $table->string('study_program')->nullable();
            }
            if (! Schema::hasColumn('public_product_proposals', 'semester')) {
                $table->unsignedTinyInteger('semester')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('public_product_proposals', function (Blueprint $table): void {
            foreach (['team_leader', 'team_members', 'study_program', 'semester'] as $column) {
                if (Schema::hasColumn('public_product_proposals', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
