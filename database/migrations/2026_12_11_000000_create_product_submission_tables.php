<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('product_submissions')) {
            Schema::create('product_submissions', function (Blueprint $table): void {
                $table->id();
                $table->string('number')->unique()->nullable();
                $table->foreignId('user_id')->constrained()->restrictOnDelete();
                $table->foreignId('product_id')->nullable()->unique()->constrained()->nullOnDelete();
                $table->string('name');
                $table->string('technology_category');
                $table->string('product_form');
                $table->string('image_path')->nullable();
                $table->unsignedTinyInteger('image_position_x')->default(50);
                $table->unsignedTinyInteger('image_position_y')->default(50);
                $table->decimal('image_zoom', 3, 2)->default(1);
                $table->text('main_function');
                $table->text('description')->nullable();
                $table->text('how_it_works')->nullable();
                $table->string('lead_engineer')->nullable();
                $table->string('person_in_charge')->nullable();
                $table->string('affiliation')->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->string('development_status');
                $table->json('tech_stack')->nullable();
                $table->json('hardware_components')->nullable();
                $table->json('team_members')->nullable();
                $table->json('source_links')->nullable();
                $table->json('demo_links')->nullable();
                $table->string('haki_status');
                $table->string('haki_type')->nullable();
                $table->string('haki_number')->nullable();
                $table->string('funding_source')->nullable();
                $table->string('asset_ownership')->nullable();
                $table->string('manual_book_path')->nullable();
                $table->string('manual_book_name')->nullable();
                $table->unsignedInteger('manual_book_size')->nullable();
                $table->string('haki_file_path')->nullable();
                $table->string('haki_file_name')->nullable();
                $table->unsignedInteger('haki_file_size')->nullable();
                $table->string('status')->default('waiting_review')->index();
                $table->text('admin_note')->nullable();
                $table->text('completeness_evaluation')->nullable();
                $table->text('usefulness_evaluation')->nullable();
                $table->text('feasibility_evaluation')->nullable();
                $table->text('testing_result')->nullable();
                $table->text('testing_notes')->nullable();
                $table->text('problems')->nullable();
                $table->text('recommendations')->nullable();
                $table->foreignId('tested_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('tested_at')->nullable();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->foreignId('forwarded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('forwarded_at')->nullable();
                $table->timestamps();
                $table->index(['user_id', 'created_at']);
                $table->index(['status', 'created_at']);
            });
        }

        if (! Schema::hasTable('product_submission_activities')) {
            Schema::create('product_submission_activities', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('product_submission_id')->constrained()->cascadeOnDelete();
                $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('actor_name');
                $table->string('event');
                $table->text('note')->nullable();
                $table->json('details')->nullable();
                $table->timestamps();
                $table->index(['product_submission_id', 'created_at'], 'psa_submission_created_idx');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('product_submissions', 'payload')) {
            return;
        }

        Schema::dropIfExists('product_submission_activities');
        Schema::dropIfExists('product_submissions');
    }
};
