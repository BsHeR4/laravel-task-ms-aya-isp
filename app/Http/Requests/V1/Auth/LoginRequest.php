<?php

namespace App\Http\Requests\V1\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{

    protected $stopOnFirstFailure = true;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'string',
                'max:255',
                'email:rfc,dns',
                'exists:users,email',
            ],
            'password' => 'required|max:128'
        ];
    }

    public function attributes()
    {
        return [
            'email' => 'E-mail',
            'password' => 'Password',
        ];
    }

    /**
     *  Get the error messages for the defined validation rules.
     *
     *  @return array<string, string>
     */

    public function messages(): array
    {
        return [
            'email.required'      => 'The Email is required please',
            'email.email'         => 'Please adhere to the email format (example@gmail.com)',
            'password.required'   => 'The password is required please',
        ];
    }
}
