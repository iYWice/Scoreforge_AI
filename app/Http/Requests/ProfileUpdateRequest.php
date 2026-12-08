<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'fname' => ['required_without:name', 'nullable', 'string', 'max:255'],
            'lname' => ['required_with:fname', 'nullable', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'department_id' => [
                'nullable',
                'integer',
                'exists:departments,id',
            ],
            'year_level' => [
                Rule::requiredIf($this->user()?->role === 'student'),
                'nullable',
                'string',
                'max:50',
            ],
        ];
    }
}
