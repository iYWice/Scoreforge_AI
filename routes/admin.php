<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DepartmentDirectoryController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\SectionOfferingController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\SystemSettingController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [
            DashboardController::class,
            'index',
        ])->name('dashboard');

        Route::get('/analytics', [DashboardController::class, 'analytics'])
            ->name('analytics.index');

        Route::get('/dashboard/export', [DashboardController::class, 'export'])
            ->name('dashboard.export');

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::patch('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');

        Route::patch('/users/{user}/password', [UserController::class, 'resetPassword'])
            ->name('users.password');
        // Class monitoring and management
        Route::get('/classes', [ClassController::class, 'index'])
            ->name('classes.index');

        Route::get('/classes/export', [ClassController::class, 'exportAll'])
            ->name('classes.export');

        Route::post('/classes', [ClassController::class, 'store'])
            ->name('classes.store');

        Route::patch('/classes/{class}', [ClassController::class, 'update'])
            ->name('classes.update');

        Route::delete('/classes/{class}', [ClassController::class, 'destroy'])
            ->name('classes.destroy');

        Route::get('/classes/{class}/export', [ClassController::class, 'export'])
            ->whereNumber('class')
            ->name('classes.export.detail');

        Route::get('/classes/{class}', [ClassController::class, 'show'])
            ->whereNumber('class')
            ->name('classes.show');

        // Examination monitoring and management
        Route::get('/exams', [ExamController::class, 'index'])
            ->name('exams.index');

        Route::post('/exams', [ExamController::class, 'store'])
            ->name('exams.store');

        Route::patch('/exams/{exam}', [ExamController::class, 'update'])
            ->name('exams.update');

        Route::delete('/exams/{exam}', [ExamController::class, 'destroy'])
            ->name('exams.destroy');

        Route::get('/exams/export', [ExamController::class, 'export'])
            ->name('exams.export');

        Route::get('/exams/{exam}', [ExamController::class, 'show'])
            ->name('exams.show');
        // Activity Logs
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');

        // System Settings
        Route::get('/settings', [SystemSettingController::class, 'index'])
            ->name('settings.index');

        Route::patch('/settings', [SystemSettingController::class, 'update'])
            ->name('settings.update');
        Route::get(
            '/activity-logs/export',
            [ActivityLogController::class, 'export']
        )->name('activity-logs.export');

        // Subject monitoring and management
        Route::get('/subjects', [SubjectController::class, 'index'])
            ->name('subjects.index');
        Route::post('/subjects', [SubjectController::class, 'store'])
            ->name('subjects.store');
        Route::patch('/subjects/{subject}', [SubjectController::class, 'update'])
            ->name('subjects.update');
        Route::patch('/subjects/{subject}/teachers', [SubjectController::class, 'assignTeachers'])
            ->name('subjects.teachers.assign');
        Route::patch('/subjects/{subject}/classes', [SubjectController::class, 'assignClasses'])
            ->name('subjects.classes.assign');
        Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])
            ->name('subjects.destroy');
        Route::get('/department-directory', [
            DepartmentDirectoryController::class,
            'index',
        ])->name('department-directory.index');

        Route::patch('/department-directory/{departmentId}', [
            DepartmentDirectoryController::class,
            'update',
        ])->whereNumber('departmentId')->name('department-directory.update');

        Route::get('/department-directory/{departmentId}/export', [
            DepartmentDirectoryController::class,
            'export',
        ])->whereNumber('departmentId')->name('department-directory.export');

        Route::get('/department-directory/{departmentId}/teachers', [
            DepartmentDirectoryController::class,
            'teachers',
        ])->whereNumber('departmentId')
            ->name('department-directory.teachers');

        Route::post('/department-directory/{departmentId}/teachers', [
            DepartmentDirectoryController::class,
            'assignTeacher',
        ])->whereNumber('departmentId')
            ->name('department-directory.teachers.assign');
        Route::get('/department-directory/{departmentId}/sections', [
            DepartmentDirectoryController::class,
            'sections',
        ])->whereNumber('departmentId')
            ->name('department-directory.sections');

        Route::post('/department-directory/{departmentId}/sections', [
            DepartmentDirectoryController::class,
            'assignSection',
        ])->whereNumber('departmentId')
            ->name('department-directory.sections.assign');
        Route::get(
            '/department-directory/{departmentId}/sections/{sectionId}/offerings',
            [SectionOfferingController::class, 'index']
        )->whereNumber('departmentId')
            ->whereNumber('sectionId')
            ->name('department-directory.offerings');

        Route::post(
            '/department-directory/{departmentId}/sections/{sectionId}/offerings',
            [SectionOfferingController::class, 'store']
        )->whereNumber('departmentId')
            ->whereNumber('sectionId')
            ->name('department-directory.offerings.store');

        Route::get('/users/export', [UserController::class, 'export'])
            ->name('users.export');

        Route::get('/subjects/export', [SubjectController::class, 'export'])
            ->name('subjects.export');
    });
