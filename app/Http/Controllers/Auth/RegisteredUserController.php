<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        abort_if(
            SystemSetting::getValue('allow_registration', '1') !== '1',
            403,
            'Public registration is currently disabled.'
        );

        return view('auth.register', [
            'departments' => DB::table('departments')
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'code', 'name']),
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        abort_if(
            SystemSetting::getValue('allow_registration', '1') !== '1',
            403,
            'Public registration is currently disabled.'
        );

        $validated = $request->validate([
            'fname' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:teacher,student'],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::min(8)->letters()->numbers(),
            ],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'year_level' => ['required_if:role,student', 'nullable', 'string', 'max:50'],
        ]);

        $idColumn = $validated['role'] === 'teacher' ? 'teacher_id' : 'student_id';
        $accountId = $this->generateAccountId($validated['role'], $idColumn);

        DB::transaction(function () use ($validated, $accountId) {
            $user = User::create([
                'name' => trim($validated['fname'].' '.$validated['lname']),
                'fname' => $validated['fname'],
                'lname' => $validated['lname'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'student_id' => $validated['role'] === 'student' ? $accountId : null,
                'teacher_id' => $validated['role'] === 'teacher' ? $accountId : null,
                'department_id' => $validated['department_id'],
                'year_level' => $validated['role'] === 'student' ? $validated['year_level'] : null,
                'password' => Hash::make($validated['password']),
            ]);

            if ($validated['role'] === 'teacher') {
                DB::table('department_teacher')->updateOrInsert(
                    [
                        'department_id' => $validated['department_id'],
                        'teacher_id' => $user->id,
                    ],
                    [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            event(new Registered($user));
            Auth::login($user);

            app(ActivityLogger::class)->log(
                'auth.registered',
                'User registered a new account.',
                $user,
                [
                    'role' => $user->role,
                    'account_id' => $accountId,
                ]
            );
        });

        return redirect(route('dashboard', absolute: false))
            ->with('generated_account_id', $accountId);
    }

    private function generateAccountId(string $role, string $idColumn): string
    {
        $prefix = $role === 'student' ? '20' : '30';

        do {
            $accountId = $prefix.str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (User::where($idColumn, $accountId)->exists());

        return $accountId;
    }
}
