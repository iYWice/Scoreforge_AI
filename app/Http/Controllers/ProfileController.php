<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $department = $user->department_id
            ? DB::table('departments')->where('id', $user->department_id)->first(['id', 'code', 'name', 'is_active'])
            : null;

        $departments = DB::table('departments')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        $profileStats = match ($user->role) {
            'student' => ['Classes' => $user->enrolledClasses()->count(), 'Attempts' => $user->attempts()->count()],
            'teacher' => ['Classes' => $user->createdClasses()->count(), 'Subjects' => $user->teachingSubjects()->count()],
            default => ['Role' => 'Administrator', 'Account Type' => 'System'],
        };

        return view('profile.edit', compact('user', 'department', 'departments', 'profileStats'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if (! empty($data['name']) && empty($data['fname'])) {
            $legacyParts = preg_split('/\s+/', trim($data['name']), 2) ?: [];
            $data['fname'] = $legacyParts[0] ?? '';
            $data['lname'] = $legacyParts[1] ?? '';
        }

        $data['name'] = trim(($data['fname'] ?? '').' '.($data['lname'] ?? ''));

        if ($user->role !== 'student') {
            $data['year_level'] = null;
        }

        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
            $user->email_verification_code_hash = null;
            $user->email_verification_expires_at = null;
        }

        $user->save();

        if ($user->role === 'teacher') {
            DB::table('department_teacher')->where('teacher_id', $user->id)->delete();
            DB::table('department_teacher')->updateOrInsert(
                ['department_id' => $user->department_id, 'teacher_id' => $user->id],
                []
            );
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
