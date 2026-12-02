<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('exams') || ! Schema::hasTable('class_subjects')) {
            return;
        }

        if (! Schema::hasColumn('exams', 'class_subject_id')) {
            return;
        }

        DB::table('exams')
            ->whereNull('class_subject_id')
            ->orderBy('id')
            ->get(['id', 'created_by', 'class_id', 'subject_id'])
            ->each(function (object $exam): void {
                $teacherId = $exam->created_by;

                if ($teacherId === null) {
                    return;
                }

                $matches = DB::table('class_subjects')
                    ->where('teacher_id', $teacherId)
                    ->where('class_id', $exam->class_id)
                    ->where('subject_id', $exam->subject_id)
                    ->limit(2)
                    ->pluck('id');

                if ($matches->count() === 1) {
                    DB::table('exams')
                        ->where('id', $exam->id)
                        ->update(['class_subject_id' => $matches->first()]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Data backfill is intentionally not reversed.
    }
};
