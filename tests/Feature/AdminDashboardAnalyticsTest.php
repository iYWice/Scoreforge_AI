<?php

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Smalot\PdfParser\Parser;

function createAnalyticsDepartment(string $code, string $name): int
{
    return DB::table('departments')->insertGetId([
        'code' => $code,
        'name' => $name,
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

function createAnalyticsExam(string $title, SchoolClass $class, Subject $subject, User $teacher, string $code): Exam
{
    return Exam::create([
        'title' => $title,
        'subject_id' => $subject->id,
        'class_id' => $class->id,
        'exam_code' => $code,
        'total_items' => 10,
        'created_by' => $teacher->id,
    ]);
}

it('combines department, class, subject, and date filters while comparing departments', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $teacher = User::factory()->create(['role' => 'teacher']);
    $scienceStudent = User::factory()->create([
        'role' => 'student',
        'fname' => 'Science',
        'lname' => 'Learner',
        'student_id' => 'STU-SCI-01',
    ]);
    $artsStudent = User::factory()->create([
        'role' => 'student',
        'fname' => 'Arts',
        'lname' => 'Learner',
        'student_id' => 'STU-ART-01',
    ]);

    $scienceDepartmentId = createAnalyticsDepartment('SCI', 'Science Department');
    $artsDepartmentId = createAnalyticsDepartment('ART', 'Arts Department');
    $scienceClass = SchoolClass::create(['name' => 'Science 10']);
    $artsClass = SchoolClass::create(['name' => 'Arts 10']);
    DB::table('classes')->where('id', $scienceClass->id)->update(['department_id' => $scienceDepartmentId]);
    DB::table('classes')->where('id', $artsClass->id)->update(['department_id' => $artsDepartmentId]);

    $subject = Subject::create(['name' => 'Integrated Studies']);
    $otherSubject = Subject::create(['name' => 'Literature']);
    $scienceExam = createAnalyticsExam('Science Assessment', $scienceClass, $subject, $teacher, 'SCI-ANA-01');
    $artsExam = createAnalyticsExam('Arts Assessment', $artsClass, $subject, $teacher, 'ART-ANA-01');
    $otherExam = createAnalyticsExam('Literature Assessment', $scienceClass, $otherSubject, $teacher, 'SCI-ANA-02');

    ExamAttempt::create([
        'exam_id' => $scienceExam->id,
        'student_id' => $scienceStudent->id,
        'score' => 9,
        'total_score' => 10,
        'status' => 'completed',
        'submitted_at' => Carbon::parse('2026-03-10 10:30:00'),
    ]);
    ExamAttempt::create([
        'exam_id' => $artsExam->id,
        'student_id' => $artsStudent->id,
        'score' => 4,
        'total_score' => 10,
        'status' => 'completed',
        'submitted_at' => Carbon::parse('2026-03-10 11:30:00'),
    ]);
    ExamAttempt::create([
        'exam_id' => $otherExam->id,
        'student_id' => $scienceStudent->id,
        'score' => 1,
        'total_score' => 10,
        'status' => 'completed',
        'submitted_at' => Carbon::parse('2026-03-10 12:30:00'),
    ]);

    $this->actingAs($admin)
        ->get(route('admin.analytics.index', [
            'department_id' => $scienceDepartmentId,
            'class_id' => $scienceClass->id,
            'subject_id' => $subject->id,
            'date_from' => '2026-03-10',
            'date_to' => '2026-03-10',
        ]))
        ->assertSuccessful()
        ->assertSee('Science Learner')
        ->assertSee('Science Department')
        ->assertSee('Arts Department')
        ->assertSee('90.0%')
        ->assertSee('id="adminDepartmentPerformanceChart"', false)
        ->assertSee('id="adminClassPerformanceChart"', false)
        ->assertSee('id="adminSubjectPerformanceChart"', false)
        ->assertSee('id="adminScoreDistributionChart"', false)
        ->assertSee('id="adminMonthlyTrendChart"', false)
        ->assertSee('name="department_id"', false)
        ->assertSee('name="class_id"', false)
        ->assertSee('name="subject_id"', false)
        ->assertSee('name="date_from"', false);
});

it('validates analytics filters and exports only matching student scores', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $teacher = User::factory()->create(['role' => 'teacher']);
    $includedStudent = User::factory()->create([
        'role' => 'student',
        'fname' => 'Included',
        'lname' => 'Student',
        'student_id' => 'STU-IN-01',
    ]);
    $excludedStudent = User::factory()->create([
        'role' => 'student',
        'fname' => 'Excluded',
        'lname' => 'Student',
        'student_id' => 'STU-OUT-01',
    ]);
    $departmentId = createAnalyticsDepartment('ENG', 'Engineering Department');
    $class = SchoolClass::create(['name' => 'Engineering 10']);
    DB::table('classes')->where('id', $class->id)->update(['department_id' => $departmentId]);
    $subject = Subject::create(['name' => 'Engineering']);
    $exam = createAnalyticsExam('Engineering Exam', $class, $subject, $teacher, 'ENG-ANA-01');

    foreach ([[$includedStudent, '2026-04-04 10:00:00'], [$excludedStudent, '2026-04-06 10:00:00']] as [$student, $submittedAt]) {
        ExamAttempt::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'score' => 8,
            'total_score' => 10,
            'status' => 'completed',
            'submitted_at' => Carbon::parse($submittedAt),
        ]);
    }

    $this->actingAs($admin)
        ->get(route('admin.analytics.index', ['date_from' => 'not-a-date']))
        ->assertSessionHasErrors('date_from');

    $response = $this->actingAs($admin)
        ->get(route('admin.dashboard.export', [
            'format' => 'csv',
            'department_id' => $departmentId,
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'date_from' => '2026-04-04',
            'date_to' => '2026-04-04',
        ]))
        ->assertSuccessful();

    expect($response->streamedContent())
        ->toContain('Included Student')
        ->toContain('80')
        ->not->toContain('Excluded Student');

    $pdfResponse = $this->actingAs($admin)
        ->get(route('admin.dashboard.export', [
            'format' => 'pdf',
            'department_id' => $departmentId,
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'date_from' => '2026-04-04',
            'date_to' => '2026-04-04',
        ]))
        ->assertSuccessful()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeader('content-disposition');

    expect($pdfResponse->headers->get('content-disposition'))
        ->toStartWith('inline; filename="admin-analytics-');

    expect($pdfResponse->getContent())
        ->toStartWith('%PDF-');

    $pdfText = (new Parser)->parseContent($pdfResponse->getContent())->getText();

    expect($pdfText)
        ->toContain('Average score by department')
        ->toContain('Engineering Department')
        ->toContain('Students and attempts by department')
        ->toContain('Engineering 10')
        ->toContain('Average score by class')
        ->toContain('Average score by subject')
        ->toContain('Below 50%')
        ->toContain('Monthly score trend');
});

it('keeps analytics separate from the admin overview and shows empty chart states', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertSuccessful()
        ->assertSee('Open analytics')
        ->assertSee(route('admin.analytics.index'))
        ->assertDontSee('Academic performance')
        ->assertDontSee('Customize your report')
        ->assertSee('Platform overview');

    $this->get(route('admin.analytics.index'))
        ->assertSuccessful()
        ->assertSee('Students with scores')
        ->assertSee('Completed attempts')
        ->assertSee('0.0%')
        ->assertSee('adminDepartmentPerformanceChartEmpty')
        ->assertSee('adminMonthlyTrendChartEmpty');
});

it('loads the admin dashboard when the users table has no legacy name column', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $teacher = User::factory()->create(['role' => 'teacher']);
    $student = User::factory()->create([
        'role' => 'student',
        'fname' => 'Legacy',
        'lname' => 'Schema Student',
        'student_id' => 'STU-LEGACY-01',
    ]);
    $class = SchoolClass::create(['name' => 'Legacy Class']);
    $subject = Subject::create(['name' => 'Legacy Subject']);
    $exam = createAnalyticsExam('Legacy Exam', $class, $subject, $teacher, 'LEGACY-01');

    ExamAttempt::create([
        'exam_id' => $exam->id,
        'student_id' => $student->id,
        'score' => 7,
        'total_score' => 10,
        'status' => 'completed',
        'submitted_at' => now(),
    ]);

    Schema::table('users', function ($table): void {
        $table->dropColumn('name');
    });

    $this->actingAs($admin)
        ->get(route('admin.analytics.index'))
        ->assertSuccessful()
        ->assertSee('Legacy Schema Student')
        ->assertSee('70.0%');
});

it('rejects unsupported analytics export formats', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get(route('admin.dashboard.export', ['format' => 'txt']))
        ->assertSessionHasErrors('format');
});

it('exports an unfiltered system analytics PDF for the admin report', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)
        ->get(route('admin.dashboard.export', ['format' => 'pdf']))
        ->assertSuccessful()
        ->assertHeader('content-type', 'application/pdf');

    expect($response->getContent())
        ->toStartWith('%PDF-')
        ->toBeString();
});

it('exports admin dashboard data as Excel', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)
        ->get(route('admin.dashboard.export', ['format' => 'xlsx']))
        ->assertSuccessful()
        ->assertJsonStructure(['filename', 'rows']);

    $rows = collect($response->json('rows'));
    expect($rows->flatten())->toContain('Average score by department')
        ->toContain('Average score by class')
        ->toContain('Average score by subject')
        ->toContain('Score distribution')
        ->toContain('Monthly score trend')
        ->toContain('Student Results');
});

it('renders the shared header in PDF report views', function () {
    $html = view('reports.dashboard', [
        'title' => 'Student Dashboard Report',
        'subtitle' => 'Student Name',
        'stats' => ['Completed Exams' => 3],
        'tableHeaders' => ['Exam', 'Score'],
        'tableRows' => [['Exam 1', '80']],
    ])->render();

    expect($html)
        ->toContain('pdf-header')
        ->toContain('pdf-header-brand-cell')
        ->toContain('pdf-header-logo')
        ->toContain('position: relative')
        ->toContain('display: table-row-group')
        ->not->toContain('position: fixed')
        ->toContain('AI-Q')
        ->toContain('Student Dashboard Report')
        ->toContain('Exported');
});
