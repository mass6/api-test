<?php

namespace App\JsonApi\V1\Users;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;

class UserRequest extends ResourceRequest
{
    /**
     * Get the validation rules for the resource.
     */
    public function rules(): array
    {
        $user = $this->model();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                $user ? Rule::unique('users')->ignore($user->id) : Rule::unique('users'),
            ],
            'password' => $user
                ? ['sometimes', 'string', Password::defaults()]
                : ['required', 'string', Password::defaults()],
            'hireDate' => ['required', 'date'],
            'onboarded' => ['required', 'boolean'],
            'department' => ['sometimes', 'string', 'max:255'],
            'score' => ['sometimes', 'integer', 'min:0', 'max:100'],
        ];
    }
}
