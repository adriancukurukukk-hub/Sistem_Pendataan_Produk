<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('product_submissions', 'payload')) {
            return;
        }

        $payloadColumn = collect(Schema::getColumns('product_submissions'))
            ->firstWhere('name', 'payload');

        if ($payloadColumn !== null && ! $payloadColumn['nullable']) {
            Schema::table('product_submissions', function (Blueprint $table): void {
                $table->json('payload')->nullable()->change();
            });
        }
    }

    public function down(): void {}
};
