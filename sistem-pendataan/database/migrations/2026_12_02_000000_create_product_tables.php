<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('technology_category')->index();
            $table->string('product_form')->index();
            $table->text('description')->nullable();
            $table->text('main_function')->nullable();
            $table->text('how_it_works')->nullable();
            $table->string('lead_engineer')->nullable();
            $table->string('person_in_charge')->nullable();
            $table->string('affiliation')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('development_status')->index();
            $table->json('tech_stack')->nullable();
            $table->json('hardware_components')->nullable();
            $table->string('haki_status')->index();
            $table->string('haki_type')->nullable();
            $table->string('haki_number')->nullable();
            $table->string('funding_source')->nullable();
            $table->string('asset_ownership')->nullable();
            $table->timestamps();
        });

        Schema::create('product_team_members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->index('product_id');
        });

        Schema::create('product_links', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('kind');
            $table->text('url');
            $table->index(['product_id', 'kind']);
        });

        Schema::create('product_documents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('kind');
            $table->string('path');
            $table->string('original_name');
            $table->unsignedInteger('size');
            $table->unique(['product_id', 'kind']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_documents');
        Schema::dropIfExists('product_links');
        Schema::dropIfExists('product_team_members');
        Schema::dropIfExists('products');
    }
};
