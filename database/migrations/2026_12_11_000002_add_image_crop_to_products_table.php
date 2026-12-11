<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            if (! Schema::hasColumn('products', 'image_position_x')) {
                $table->unsignedTinyInteger('image_position_x')->default(50);
            }
            if (! Schema::hasColumn('products', 'image_position_y')) {
                $table->unsignedTinyInteger('image_position_y')->default(50);
            }
            if (! Schema::hasColumn('products', 'image_zoom')) {
                $table->decimal('image_zoom', 3, 2)->default(1);
            }
        });
    }

    public function down(): void {}
};
