<?php

use App\Models\User;
use Database\Seeders\AdminAnalyticsDemoSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

it('seeds repeatable analytics demo data and displays it on the analytics page', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    Schema::table('users', function ($table): void {
        $table->dropColumn('name');
    });

    $seeder = new AdminAnalyticsDemoSeeder;
    $seeder->run();
    $seeder->run();

    expect(DB::table('departments')->whereIn('code', ['CCS', 'CBA', 'COE'])->count())->toBe(3)
        ->and(DB::table('classes')->where('name', 'like', 'Demo Analytics - %')->count())->toBe(6)
        ->and(DB::table('subjects')->where('name', 'like', 'Demo Analytics: %')->count())->toBe(3)
        ->and(DB::table('exams')->where('exam_code', 'like', 'DEMO-%')->count())->toBe(18)
        ->and(DB::table('users')->where('email', 'like', 'demo.analytics.student.%@example.test')->count())->toBe(36)
        ->and(DB::table('exam_attempts')->count())->toBe(108)
        ->and(DB::table('class_enrollments')->count())->toBe(36);

    $this->actingAs($admin)
        ->get(route('admin.analytics.index'))
        ->assertSuccessful()
        ->assertSee('Demo Analytics')
        ->assertSee('Average score by department')
        ->assertSee('adminScoreDistributionChart');
});
