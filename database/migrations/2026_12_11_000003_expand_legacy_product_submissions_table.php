<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('product_submissions')) {
            return;
        }

        Schema::table('product_submissions', function (Blueprint $table): void {
            if (! Schema::hasColumn('product_submissions', 'number')) {
                $table->string('number')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'name')) {
                $table->string('name')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'technology_category')) {
                $table->string('technology_category')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'product_form')) {
                $table->string('product_form')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'image_path')) {
                $table->string('image_path')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'image_position_x')) {
                $table->unsignedTinyInteger('image_position_x')->default(50);
            }
            if (! Schema::hasColumn('product_submissions', 'image_position_y')) {
                $table->unsignedTinyInteger('image_position_y')->default(50);
            }
            if (! Schema::hasColumn('product_submissions', 'image_zoom')) {
                $table->decimal('image_zoom', 3, 2)->default(1);
            }
            if (! Schema::hasColumn('product_submissions', 'main_function')) {
                $table->text('main_function')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'how_it_works')) {
                $table->text('how_it_works')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'lead_engineer')) {
                $table->string('lead_engineer')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'person_in_charge')) {
                $table->string('person_in_charge')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'affiliation')) {
                $table->string('affiliation')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'start_date')) {
                $table->date('start_date')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'end_date')) {
                $table->date('end_date')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'development_status')) {
                $table->string('development_status')->nullable();
            }
            foreach (['tech_stack', 'hardware_components', 'team_members', 'source_links', 'demo_links'] as $column) {
                if (! Schema::hasColumn('product_submissions', $column)) {
                    $table->json($column)->nullable();
                }
            }
            if (! Schema::hasColumn('product_submissions', 'haki_status')) {
                $table->string('haki_status')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'haki_type')) {
                $table->string('haki_type')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'haki_number')) {
                $table->string('haki_number')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'funding_source')) {
                $table->string('funding_source')->nullable();
            }
            if (! Schema::hasColumn('product_submissions', 'asset_ownership')) {
                $table->string('asset_ownership')->nullable();
            }
            foreach (['manual_book_path', 'manual_book_name', 'haki_file_path', 'haki_file_name'] as $column) {
                if (! Schema::hasColumn('product_submissions', $column)) {
                    $table->string($column)->nullable();
                }
            }
            foreach (['manual_book_size', 'haki_file_size'] as $column) {
                if (! Schema::hasColumn('product_submissions', $column)) {
                    $table->unsignedInteger($column)->nullable();
                }
            }
            foreach ([
                'admin_note', 'completeness_evaluation', 'usefulness_evaluation', 'feasibility_evaluation',
                'testing_result', 'testing_notes', 'problems', 'recommendations',
            ] as $column) {
                if (! Schema::hasColumn('product_submissions', $column)) {
                    $table->text($column)->nullable();
                }
            }
            foreach (['tested_by', 'reviewed_by', 'forwarded_by'] as $column) {
                if (! Schema::hasColumn('product_submissions', $column)) {
                    $table->foreignId($column)->nullable()->constrained('users')->nullOnDelete();
                }
            }
            foreach (['tested_at', 'reviewed_at', 'forwarded_at'] as $column) {
                if (! Schema::hasColumn('product_submissions', $column)) {
                    $table->timestamp($column)->nullable();
                }
            }
        });

        $this->backfillLegacyPayload();
        $this->backfillSubmissionNumbers();

        if (! Schema::hasIndex('product_submissions', 'product_submissions_number_unique', 'unique')) {
            Schema::table('product_submissions', function (Blueprint $table): void {
                $table->unique('number', 'product_submissions_number_unique');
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

        if (! Schema::hasIndex('product_submission_activities', 'psa_submission_created_idx')) {
            Schema::table('product_submission_activities', function (Blueprint $table): void {
                $table->index(['product_submission_id', 'created_at'], 'psa_submission_created_idx');
            });
        }
    }

    public function down(): void {}

    private function backfillLegacyPayload(): void
    {
        if (! Schema::hasColumn('product_submissions', 'payload')) {
            return;
        }

        $columnMap = [
            'name' => ['name'],
            'technology_category' => ['technology_category', 'category'],
            'product_form' => ['product_form', 'form'],
            'image_path' => ['image_path'],
            'main_function' => ['main_function'],
            'description' => ['description'],
            'how_it_works' => ['how_it_works'],
            'lead_engineer' => ['lead_engineer'],
            'person_in_charge' => ['person_in_charge'],
            'affiliation' => ['affiliation'],
            'start_date' => ['start_date'],
            'end_date' => ['end_date'],
            'development_status' => ['development_status'],
            'tech_stack' => ['tech_stack'],
            'hardware_components' => ['hardware_components'],
            'team_members' => ['team_members'],
            'source_links' => ['source_links'],
            'demo_links' => ['demo_links'],
            'haki_status' => ['haki_status'],
            'haki_type' => ['haki_type'],
            'haki_number' => ['haki_number'],
            'funding_source' => ['funding_source'],
            'asset_ownership' => ['asset_ownership'],
            'manual_book_path' => ['manual_book_path'],
            'manual_book_name' => ['manual_book_name'],
            'manual_book_size' => ['manual_book_size'],
            'haki_file_path' => ['haki_file_path'],
            'haki_file_name' => ['haki_file_name'],
            'haki_file_size' => ['haki_file_size'],
            'admin_note' => ['admin_note', 'latest_reason'],
            'completeness_evaluation' => ['completeness_evaluation'],
            'usefulness_evaluation' => ['usefulness_evaluation'],
            'feasibility_evaluation' => ['feasibility_evaluation'],
            'testing_result' => ['testing_result'],
            'testing_notes' => ['testing_notes'],
            'problems' => ['problems'],
            'recommendations' => ['recommendations'],
        ];

        DB::table('product_submissions')
            ->select(['id', 'payload'])
            ->whereNotNull('payload')
            ->orderBy('id')
            ->chunkById(100, function ($submissions) use ($columnMap): void {
                foreach ($submissions as $submission) {
                    $payload = json_decode((string) $submission->payload, true);
                    if (! is_array($payload)) {
                        continue;
                    }

                    $fields = $payload['product'] ?? $payload['data'] ?? $payload;
                    if (! is_array($fields)) {
                        continue;
                    }

                    $current = (array) DB::table('product_submissions')->where('id', $submission->id)->first();
                    $updates = [];
                    foreach ($columnMap as $column => $aliases) {
                        if (($current[$column] ?? null) !== null) {
                            continue;
                        }

                        foreach ($aliases as $alias) {
                            if (! array_key_exists($alias, $fields) || $fields[$alias] === null) {
                                continue;
                            }

                            $value = $fields[$alias];
                            $updates[$column] = is_array($value) ? json_encode($value, JSON_THROW_ON_ERROR) : $value;
                            break;
                        }
                    }

                    if ($updates !== []) {
                        DB::table('product_submissions')->where('id', $submission->id)->update($updates);
                    }
                }
            });
    }

    private function backfillSubmissionNumbers(): void
    {
        DB::table('product_submissions')
            ->whereNull('number')
            ->orderBy('id')
            ->chunkById(100, function ($submissions): void {
                foreach ($submissions as $submission) {
                    DB::table('product_submissions')->where('id', $submission->id)->update([
                        'number' => sprintf('PRD-LEGACY-%06d', $submission->id),
                    ]);
                }
            });
    }
};
