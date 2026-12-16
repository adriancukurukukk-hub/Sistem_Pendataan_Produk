<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('public_product_proposals', function (Blueprint $table): void {
            $table->foreignId('registered_product_id')->nullable()->after('status')->constrained('products')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('public_product_proposals', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('registered_product_id');
        });
    }
};
