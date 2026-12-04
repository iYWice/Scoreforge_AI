<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminAnalyticsDemoSeeder extends Seeder
{
    /** @var array<int, string>|null */
    private ?array $userColumns = null;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            'CCS' => 'College of Computer Studies',
            'CBA' => 'College of Business & Accountancy',
            'COE' => 'College of Engineering',
        ];

        $departmentIds = [];

        foreach ($departments as $code => $name) {
            DB::table('departments')->updateOrInsert(
                ['code' => $code],
                [
                    'name' => $name,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $departmentIds[$code] = (int) DB::table('departments')
                ->where('code', $code)
                ->value('id');
        }

        $teacher = $this->demoUser(
            'demo.analytics.teacher@example.test',
            'Demo',
            'Teacher',
            'teacher'
        );

        $subjects = collect([
            ['name' => 'Demo Analytics: Mathematics', 'code' => 'MATH'],
            ['name' => 'Demo Analytics: Science', 'code' => 'SCI'],
            ['name' => 'Demo Analytics: Communication', 'code' => 'COMM'],
        ])->mapWithKeys(fn (array $subject): array => [
            $subject['code'] => Subject::firstOrCreate(
                ['name' => $subject['name']],
                ['description' => 'Seeded sample subject for the admin analytics charts.']
            ),
        ]);

        $subjectKeys = array_keys($subjects->all());
        $departmentIndex = 0;

        foreach ($departmentIds as $departmentCode => $departmentId) {
            foreach (['A', 'B'] as $sectionCode) {
                $className = 'Demo Analytics - '.$departmentCode.' Section '.$sectionCode;
                $schoolClass = SchoolClass::firstOrCreate(
                    ['name' => $className],
                    ['created_by' => $teacher->id]
                );

                DB::table((new SchoolClass)->getTable())
                    ->where('id', $schoolClass->id)
                    ->update(['department_id' => $departmentId]);

                $students = [];

                for ($studentIndex = 1; $studentIndex <= 6; $studentIndex++) {
                    $studentCode = $departmentCode.'-'.$sectionCode.'-'.str_pad((string) $studentIndex, 2, '0', STR_PAD_LEFT);
                    $student = $this->demoUser(
                        'demo.analytics.student.'.$studentCode.'@example.test',
                        'Demo Student',
                        $studentCode,
                        'student',
                        'DEMO-'.$studentCode
                    );

                    $students[] = $student;

                    DB::table('class_enrollments')->updateOrInsert(
                        [
                            'class_id' => $schoolClass->id,
                            'student_id' => $student->id,
                        ],
                        [
                            'joined_at' => now()->subMonths(6),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }

                foreach ($subjects as $subjectCode => $subject) {
                    $examCode = 'DEMO-'.$departmentCode.'-'.$sectionCode.'-'.$subjectCode;
                    $exam = Exam::firstOrCreate(
                        ['exam_code' => $examCode],
                        [
                            'title' => 'Demo '.$subjectCode.' Assessment - '.$departmentCode.' '.$sectionCode,
                            'subject_id' => $subject->id,
                            'class_id' => $schoolClass->id,
                            'created_by' => $teacher->id,
                            'total_items' => 10,
                            'duration' => 60,
                            'passing_score' => 75,
                            'status' => 'closed',
                        ]
                    );

                    foreach ($students as $studentOffset => $student) {
                        $score = 48 + (($studentOffset * 13 + array_search($subjectCode, $subjectKeys, true) * 17 + $departmentIndex * 7) % 53);
                        $submittedAt = now()
                            ->subMonths(5 - (array_search($subjectCode, $subjectKeys, true) * 2))
                            ->setDay(min($studentOffset + 1, 28))
                            ->setTime(9 + ($studentOffset % 8), 0);

                        ExamAttempt::firstOrCreate(
                            [
                                'exam_id' => $exam->id,
                                'student_id' => $student->id,
                            ],
                            [
                                'score' => $score,
                                'total_score' => 100,
                                'status' => 'completed',
                                'submitted_at' => $submittedAt,
                            ]
                        );
                    }
                }

                $departmentIndex++;
            }
        }
    }

    private function demoUser(
        string $email,
        string $firstName,
        string $lastName,
        string $role,
        ?string $studentId = null
    ): User {
        $user = User::firstOrNew(['email' => $email]);

        if ($user->exists) {
            return $user;
        }

        $attributes = [
            'fname' => $firstName,
            'lname' => $lastName,
            'role' => $role,
            'password' => Hash::make(Str::random(48)),
        ];

        if ($this->hasUserColumn('name')) {
            $attributes['name'] = trim($firstName.' '.$lastName);
        }

        if ($studentId !== null && $this->hasUserColumn('student_id')) {
            $attributes['student_id'] = $studentId;
        }

        $user->forceFill($attributes)->save();

        return $user;
    }

    private function hasUserColumn(string $column): bool
    {
        $this->userColumns ??= Schema::getColumnListing((new User)->getTable());

        return in_array($column, $this->userColumns, true);
    }
}
