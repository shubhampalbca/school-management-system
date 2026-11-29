<?php

namespace App\Http\Requests;

use App\Models\Guardian;
use Illuminate\Foundation\Http\FormRequest;

class GuardianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        /** @var Guardian|null $guardian */
        $guardian = $this->route('guardian');

        $rules = [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
        ];

        if ($guardian === null) {
            $rules += [
                'create_login' => ['nullable', 'boolean'],
                'login_email' => ['required_if:create_login,1', 'nullable', 'email', 'max:255', 'unique:users,email'],
                'login_password' => ['required_if:create_login,1', 'nullable', 'string', 'min:8'],
            ];
        }

        return $rules;
    }
}
