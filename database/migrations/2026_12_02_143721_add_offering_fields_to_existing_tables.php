<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('classes') && ! Schema::hasColumn('classes', 'department_id')) {
            Schema::table('classes', function (Blueprint $table) {
                $table->foreignId('department_id')->nullable()->after('name')
                    ->constrained('departments')->nullOnDelete();
            });
        }

        if (Schema::hasTable('class_subjects')) {
            Schema::table('class_subjects', function (Blueprint $table) {
                if (! Schema::hasColumn('class_subjects', 'academic_term')) {
                    $table->string('academic_term', 80)->nullable();
                }
                if (! Schema::hasColumn('class_subjects', 'units')) {
                    $table->decimal('units', 4, 1)->nullable();
                }
            });
        }

        if (Schema::hasTable('exams') && ! Schema::hasColumn('exams', 'class_subject_id')) {
            Schema::table('exams', function (Blueprint $table) {
                $table->foreignId('class_subject_id')->nullable()->after('class_id')
                    ->constrained('class_subjects')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('exams') && Schema::hasColumn('exams', 'class_subject_id')) {
            Schema::table('exams', function (Blueprint $table) {
                $table->dropConstrainedForeignId('class_subject_id');
            });
        }

        if (Schema::hasTable('class_subjects')) {
            Schema::table('class_subjects', function (Blueprint $table) {
                $columns = array_values(array_filter([
                    Schema::hasColumn('class_subjects', 'academic_term') ? 'academic_term' : null,
                    Schema::hasColumn('class_subjects', 'units') ? 'units' : null,
                ]));
                if ($columns !== []) {
                    $table->dropColumn($columns);
                }
            });
        }

        if (Schema::hasTable('classes') && Schema::hasColumn('classes', 'department_id')) {
            Schema::table('classes', function (Blueprint $table) {
                $table->dropConstrainedForeignId('department_id');
            });
        }
    }
};
