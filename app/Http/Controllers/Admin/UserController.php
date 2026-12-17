<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\PdfReportService;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', Rule::in(['admin', 'teacher', 'student'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $users = User::query()
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('fname', 'like', '%'.$search.'%')
                        ->orWhere('lname', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->where('created_at', '>=', Carbon::parse($date)->startOfMinute()))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->where('created_at', '<=', Carbon::parse($date)->endOfMinute()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = DB::table('departments')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        return view('admin.users.index', compact('users', 'departments'));
    }

    public function export(Request $request, PdfReportService $pdfReportService): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', Rule::in(['admin', 'teacher', 'student'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $users = User::query()
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('fname', 'like', '%'.$search.'%')
                        ->orWhere('lname', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->where('created_at', '>=', Carbon::parse($date)->startOfMinute()))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->where('created_at', '<=', Carbon::parse($date)->endOfMinute()))
            ->latest()
            ->get();

        $tableRows = $users->map(fn (User $user) => [
            trim($user->fname.' '.$user->lname),
            $user->role === 'teacher' ? ($user->teacher_id ?? '—') : ($user->role === 'student' ? ($user->student_id ?? '—') : '—'),
            $user->email,
            ucfirst($user->role),
            $user->department_id ? (string) $user->department_id : '—',
            $user->year_level ?? '—',
            $user->created_at?->format('M d, Y h:i A') ?? '—',
        ])->all();

        app(ActivityLogger::class)->log('report.users_exported', 'Administrator exported the user management report.');

        return $pdfReportService->renderTable(
            'User Management Report',
            'AI-Q accounts and role assignments',
            ['Name', 'Account ID', 'Email', 'Role', 'Department', 'Year Level', 'Registered'],
            $tableRows,
            'users-'.now()->format('Ymd-His')
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fname' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'teacher', 'student'])],
            'account_id' => ['nullable', 'string', 'max:50'],
            'department_id' => ['required_unless:role,admin', 'nullable', 'integer', 'exists:departments,id'],
            'year_level' => ['required_if:role,student', 'nullable', 'string', 'max:50'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if ($data['role'] === 'admin') {
            $data['student_id'] = null;
            $data['teacher_id'] = null;
            $data['department_id'] = null;
            $data['year_level'] = null;
            unset($data['account_id']);
        } else {
            if (! filled($data['account_id'] ?? null)) {
                return back()->withErrors([
                    'account_id' => 'An Account ID is required for teacher and student accounts.',
                ])->withInput();
            }

            $idColumn = $data['role'] === 'teacher' ? 'teacher_id' : 'student_id';

            $accountIdTaken = User::where($idColumn, $data['account_id'])->exists();

            if ($accountIdTaken) {
                return back()->withErrors([
                    'account_id' => 'This Account ID is already taken.',
                ])->withInput();
            }

            $data[$idColumn] = $data['account_id'];
            unset($data['account_id']);

            if ($data['role'] === 'student') {
                $data['teacher_id'] = null;
            } else {
                $data['student_id'] = null;
                $data['year_level'] = null;
            }
        }

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        if ($user->role === 'teacher') {
            DB::table('department_teacher')->updateOrInsert(
                ['department_id' => $user->department_id, 'teacher_id' => $user->id],
                []
            );
        }

        app(ActivityLogger::class)->log(
            'user.created',
            'Administrator created a user account.',
            $user,
            [
                'role' => $user->role,
                'account_id' => $user->role === 'admin'
                    ? null
                    : ($user->role === 'teacher' ? $user->teacher_id : $user->student_id),
            ]
        );

        return back()->with('success', 'User account created successfully.');
    }

    public function update(Request $request, User $user)
    {
        if ($user->role === 'admin') {
            return back()->withErrors([
                'user' => 'Administrator accounts cannot be edited here.',
            ]);
        }

        $data = $request->validate([
            'fname' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['teacher', 'student'])],
            'account_id' => ['required', 'string', 'max:50'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'year_level' => ['required_if:role,student', 'nullable', 'string', 'max:50'],
        ]);

        $idColumn = $data['role'] === 'teacher' ? 'teacher_id' : 'student_id';

        $accountIdTaken = User::where($idColumn, $data['account_id'])
            ->where('id', '!=', $user->id)
            ->exists();

        if ($accountIdTaken) {
            return back()->withErrors([
                'account_id' => 'This Account ID is already taken.',
            ])->withInput();
        }

        $data[$idColumn] = $data['account_id'];
        unset($data['account_id']);

        if ($data['role'] === 'teacher') {
            $data['student_id'] = null;
            $data['year_level'] = null;
        } else {
            $data['teacher_id'] = null;
        }

        $changedFields = array_keys(
            array_diff_assoc($data, $user->only(array_keys($data)))
        );

        $user->update($data);

        if ($user->role === 'teacher') {
            DB::table('department_teacher')->where('teacher_id', $user->id)->delete();
            DB::table('department_teacher')->updateOrInsert(
                ['department_id' => $user->department_id, 'teacher_id' => $user->id],
                []
            );
        } else {
            DB::table('department_teacher')->where('teacher_id', $user->id)->delete();
        }

        app(ActivityLogger::class)->log(
            'user.updated',
            'Administrator updated a user account.',
            $user,
            ['changed_fields' => $changedFields]
        );

        return back()->with('success', 'User account updated successfully.');
    }

    public function resetPassword(Request $request, User $user)
    {
        if ($user->role === 'admin') {
            return back()->withErrors([
                'user' => 'Administrator passwords cannot be reset here.',
            ]);
        }

        $data = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user->forceFill([
            'password' => Hash::make($data['password']),
            'remember_token' => null,
        ])->save();

        app(ActivityLogger::class)->log(
            'user.password_reset',
            'Administrator reset a user password.',
            $user
        );

        return back()->with('success', 'Password reset successfully.');
    }
}
